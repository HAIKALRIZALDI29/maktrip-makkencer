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
    /** Kunci session: [item_id => jumlah_unit]. */
    private const CART_KEY = 'booking_cart';

    /** Kunci session: kode booking terakhir untuk halaman konfirmasi. */
    private const LAST_KODE_KEY = 'last_booking_kode';

    public function index()
    {
        $cart = $this->cart();

        $items = Item::where('jenis', 'alat')
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        // Buang item yang sudah tidak ada di katalog alat dari session cart.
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

        $katalog = Item::where('jenis', 'alat')->orderBy('nama')->get();

        return view('front.booking.index', [
            'rows'    => $rows,
            'katalog' => $katalog,
            'user'    => Auth::user(),
        ]);
    }

    public function addToCart(Request $request)
    {
        $data = $request->validate([
            'item_id'     => ['required', 'integer', 'exists:items,id'],
            'jumlah_unit' => ['nullable', 'integer', 'min:1', 'max:100'],
        ], [], [
            'item_id'     => 'item',
            'jumlah_unit' => 'jumlah unit',
        ]);

        $item = Item::where('jenis', 'alat')->findOrFail($data['item_id']);
        $cart = $this->cart();

        $tambah = (int) ($data['jumlah_unit'] ?? 1);
        $jumlahBaru = ($cart[$item->id] ?? 0) + $tambah;

        if ($jumlahBaru > $item->stok_total) {
            return redirect()->route('booking.index')->withErrors([
                'jumlah_unit' => "Jumlah {$item->nama} di keranjang tidak boleh melebihi stok total ({$item->stok_total} unit).",
            ]);
        }

        $cart[$item->id] = $jumlahBaru;
        session([self::CART_KEY => $cart]);

        return redirect()->route('booking.index')->with('success', "{$item->nama} ditambahkan ke keranjang.");
    }

    public function pesan(Item $item)
    {
        if ($item->jenis !== 'alat') {
            abort(404);
        }

        if ($item->stok_total < 1) {
            return redirect()->route('booking.index')->withErrors([
                'cart' => "Stok {$item->nama} saat ini habis.",
            ]);
        }

        $cart = $this->cart();
        $jumlahBaru = ($cart[$item->id] ?? 0) + 1;

        if ($jumlahBaru > $item->stok_total) {
            return redirect()->route('booking.index')->withErrors([
                'jumlah_unit' => "Jumlah {$item->nama} di keranjang tidak boleh melebihi stok total ({$item->stok_total} unit).",
            ]);
        }

        $cart[$item->id] = $jumlahBaru;
        session([self::CART_KEY => $cart]);

        return redirect()->route('booking.index')->with('success', "{$item->nama} ditambahkan ke keranjang.");
    }

    public function updateCart(Request $request, int $itemId)
    {
        $cart = $this->cart();
        if (! array_key_exists($itemId, $cart)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Item tidak ada di keranjang.'], 404);
            }

            return redirect()->route('booking.index')->withErrors([
                'cart' => 'Item tidak ditemukan di keranjang.',
            ]);
        }

        $data = $request->validate([
            'jumlah_unit' => ['required', 'integer', 'min:1', 'max:100'],
        ], [], [
            'jumlah_unit' => 'jumlah unit',
        ]);

        $item = Item::where('jenis', 'alat')->findOrFail($itemId);
        $jumlah = (int) $data['jumlah_unit'];

        if ($jumlah > $item->stok_total) {
            $msg = "Jumlah {$item->nama} tidak boleh melebihi stok total ({$item->stok_total} unit).";
            if ($request->expectsJson()) {
                return response()->json(['message' => $msg], 422);
            }

            return redirect()->route('booking.index')->withErrors(["items.{$itemId}" => $msg]);
        }

        $cart[$itemId] = $jumlah;
        session([self::CART_KEY => $cart]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'jumlah_unit' => $jumlah]);
        }

        return redirect()->route('booking.index')->with('success', "Jumlah {$item->nama} diperbarui menjadi {$jumlah} unit.");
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
                ->withErrors(['cart' => 'Keranjang masih kosong. Tambahkan minimal satu alat terlebih dahulu.']);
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

        $booking = DB::transaction(function () use ($jumlahPerItem, $validated, $mulai, $selesai, $durasi) {
            // Kunci baris item agar dua checkout bersamaan tidak sama-sama lolos cek stok.
            $items = Item::where('jenis', 'alat')
                ->whereIn('id', array_keys($jumlahPerItem))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $errors = [];
            foreach ($jumlahPerItem as $itemId => $jumlah) {
                $item = $items->get($itemId);

                if (! $item) {
                    $errors["items.$itemId"] = 'Alat sudah tidak tersedia di katalog.';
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

            $totalSewa = 0;
            foreach ($jumlahPerItem as $itemId => $jumlah) {
                $item = $items[$itemId];
                $totalSewa += $item->tarif_harian * $jumlah * $durasi;
            }

            $booking = Booking::create([
                'kode_booking'      => $this->generateKode(),
                'user_id'           => Auth::id(),
                'nama_pemesan'      => $validated['nama_pemesan'],
                'email_pemesan'     => $validated['email_pemesan'],
                'telepon_pemesan'   => $validated['telepon_pemesan'],
                'tanggal_mulai'     => $mulai->toDateString(),
                'tanggal_selesai'   => $selesai->toDateString(),
                'durasi_hari'       => $durasi,
                'pakai_asuransi'    => false,
                'biaya_asuransi'    => 0,
                'total_harga'       => $totalSewa,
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
