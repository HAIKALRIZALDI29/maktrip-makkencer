<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Item;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    /** Biaya asuransi per unit glamping (Rp). */
    public const BIAYA_ASURANSI_PER_UNIT = 35000;

    /** Kunci session: [item_id => jumlah_unit]. */
    private const CART_KEY = 'booking_cart';

    /** Kunci session: kode booking terakhir untuk halaman konfirmasi. */
    private const LAST_KODE_KEY = 'last_booking_kode';

    public function index()
    {
        $cart = $this->cart();

        $items = Item::whereIn('id', array_keys($cart))->get()->keyBy('id');

        // Buang item yang sudah tidak ada di katalog dari session cart.
        $stale = array_diff(array_keys($cart), $items->keys()->all());
        if ($stale) {
            foreach ($stale as $id) {
                unset($cart[$id]);
            }
            session([self::CART_KEY => $cart]);
        }

        $rows = collect($cart)->map(fn (int $jumlah, int $id) => [
            'item'   => $items[$id],
            'jumlah' => $jumlah,
        ])->values();

        $punyaGlamping = $rows->contains(fn (array $row) => $row['item']->jenis === 'glamping');

        $katalog = Item::orderBy('jenis')->orderBy('nama')->get();

        return view('front.booking.index', [
            'rows'          => $rows,
            'katalog'       => $katalog,
            'punyaGlamping' => $punyaGlamping,
            'biayaAsuransi' => self::BIAYA_ASURANSI_PER_UNIT,
            'user'          => Auth::user(),
        ]);
    }

    public function addToCart(Request $request)
    {
        $data = $request->validate([
            'item_id'     => ['required', 'integer', 'exists:items,id'],
            'jumlah_unit' => ['required', 'integer', 'min:1', 'max:100'],
        ], [], [
            'item_id'     => 'item',
            'jumlah_unit' => 'jumlah unit',
        ]);

        $item = Item::findOrFail($data['item_id']);
        $cart = $this->cart();

        $jumlahBaru = ($cart[$item->id] ?? 0) + $data['jumlah_unit'];

        if ($jumlahBaru > $item->stok_total) {
            return back()->withErrors([
                'jumlah_unit' => "Jumlah {$item->nama} di keranjang tidak boleh melebihi stok total ({$item->stok_total} unit).",
            ]);
        }

        $cart[$item->id] = $jumlahBaru;
        session([self::CART_KEY => $cart]);

        return redirect()->route('booking.index')->with('success', "{$item->nama} ditambahkan ke keranjang.");
    }

    public function removeFromCart(int $itemId)
    {
        $cart = $this->cart();
        unset($cart[$itemId]);
        session([self::CART_KEY => $cart]);

        return redirect()->route('booking.index');
    }

    public function store(Request $request)
    {
        $cart = $this->cart();

        if (empty($cart)) {
            return redirect()->route('booking.index')
                ->withErrors(['cart' => 'Keranjang masih kosong. Tambahkan minimal satu item terlebih dahulu.']);
        }

        $validated = $request->validate([
            'tanggal_mulai'     => ['required', 'date', 'after_or_equal:today'],
            'tanggal_selesai'   => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'items'             => ['required', 'array'],
            'items.*'           => ['required', 'integer', 'min:1', 'max:100'],
            'nama_pemesan'      => ['required', 'string', 'max:255'],
            'email_pemesan'     => ['required', 'email', 'max:255'],
            'telepon_pemesan'   => ['required', 'string', 'max:20'],
            'metode_pembayaran' => ['required', Rule::in(['sandbox_va', 'sandbox_ewallet'])],
            'pakai_asuransi'    => ['nullable', 'boolean'],
        ], [], [
            'tanggal_mulai'     => 'tanggal mulai',
            'tanggal_selesai'   => 'tanggal selesai',
            'items.*'           => 'jumlah unit',
            'nama_pemesan'      => 'nama pemesan',
            'email_pemesan'     => 'email pemesan',
            'telepon_pemesan'   => 'telepon pemesan',
            'metode_pembayaran' => 'metode pembayaran',
        ]);

        // Jumlah unit per item: item yang diproses hanya yang ada di session cart.
        $jumlahPerItem = [];
        foreach ($cart as $itemId => $jumlahCart) {
            $jumlahPerItem[$itemId] = (int) ($validated['items'][$itemId] ?? $jumlahCart);
        }

        $mulai   = Carbon::parse($validated['tanggal_mulai'])->startOfDay();
        $selesai = Carbon::parse($validated['tanggal_selesai'])->startOfDay();

        // Rentang inklusif (hari mulai & hari selesai sama-sama dihitung), sejalan dengan Item::stokTersedia().
        $durasi = (int) $mulai->diffInDays($selesai) + 1;

        $booking = DB::transaction(function () use ($jumlahPerItem, $validated, $request, $mulai, $selesai, $durasi) {
            // Kunci baris item agar dua checkout bersamaan tidak sama-sama lolos cek stok.
            $items = Item::whereIn('id', array_keys($jumlahPerItem))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $errors = [];
            foreach ($jumlahPerItem as $itemId => $jumlah) {
                $item = $items->get($itemId);

                if (! $item) {
                    $errors["items.$itemId"] = 'Item sudah tidak tersedia di katalog.';
                    continue;
                }

                $tersedia = $item->stokTersedia($mulai->toDateString(), $selesai->toDateString());

                if ($jumlah > $tersedia) {
                    $errors["items.$itemId"] = "Stok {$item->nama} pada tanggal tersebut hanya tersisa {$tersedia} unit (diminta {$jumlah}).";
                }
            }

            if ($errors) {
                throw ValidationException::withMessages($errors);
            }

            // Asuransi hanya berlaku jika ada item glamping di keranjang.
            $unitGlamping = 0;
            $totalSewa    = 0;
            foreach ($jumlahPerItem as $itemId => $jumlah) {
                $item = $items[$itemId];
                $totalSewa += $item->tarif_harian * $jumlah * $durasi;
                if ($item->jenis === 'glamping') {
                    $unitGlamping += $jumlah;
                }
            }

            $pakaiAsuransi = $unitGlamping > 0 && $request->boolean('pakai_asuransi');
            $biayaAsuransi = $pakaiAsuransi ? $unitGlamping * self::BIAYA_ASURANSI_PER_UNIT : 0;

            $booking = Booking::create([
                'kode_booking'      => $this->generateKode(),
                'user_id'           => Auth::id(),
                'nama_pemesan'      => $validated['nama_pemesan'],
                'email_pemesan'     => $validated['email_pemesan'],
                'telepon_pemesan'   => $validated['telepon_pemesan'],
                'tanggal_mulai'     => $mulai->toDateString(),
                'tanggal_selesai'   => $selesai->toDateString(),
                'durasi_hari'       => $durasi,
                'pakai_asuransi'    => $pakaiAsuransi,
                'biaya_asuransi'    => $biayaAsuransi,
                'total_harga'       => $totalSewa + $biayaAsuransi,
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'status'            => 'confirmed',
            ]);

            foreach ($jumlahPerItem as $itemId => $jumlah) {
                $item = $items[$itemId];

                BookingItem::create([
                    'booking_id'   => $booking->id,
                    'item_id'      => $item->id,
                    'jumlah_unit'  => $jumlah,
                    'harga_satuan' => $item->tarif_harian,
                    'subtotal'     => $item->tarif_harian * $jumlah * $durasi,
                ]);
            }

            return $booking;
        });

        session()->forget(self::CART_KEY);
        session([self::LAST_KODE_KEY => $booking->kode_booking]);

        return redirect()->route('booking.success');
    }

    public function success()
    {
        $kode = session(self::LAST_KODE_KEY);

        $booking = $kode
            ? Booking::with('items.item')->where('kode_booking', $kode)->first()
            : null;

        if (! $booking) {
            return redirect()->route('booking.index');
        }

        return view('front.booking.success', compact('booking'));
    }

    /** @return array<int, int> */
    private function cart(): array
    {
        return array_map('intval', session(self::CART_KEY, []));
    }

    private function generateKode(): string
    {
        do {
            $kode = 'MMK-'.now()->format('Ymd').'-'.Str::upper(Str::random(4));
        } while (Booking::where('kode_booking', $kode)->exists());

        return $kode;
    }
}
