<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\StaffLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('search', ''));

        $query = Booking::with(['items.item', 'cancellation', 'user'])->latest('id');

        if (in_array($status, ['confirmed', 'completed', 'cancelled'], true)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where('kode_booking', 'like', "%{$search}%");
        }

        $bookings = $query->paginate(15)->withQueryString();

        $counts = [
            'all' => Booking::count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'completed' => Booking::where('status', 'completed')->count(),
            'cancelled' => Booking::where('status', 'cancelled')->count(),
        ];

        return view('panel.bookings.index', compact('bookings', 'status', 'search', 'counts'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['items.item', 'user', 'cancellation.processor']);

        $totalPenggantian = (int) $booking->items->sum('biaya_penggantian');
        $belumDicekCount = $booking->items->where('kondisi_kembali', 'belum_dicek')->count();
        $sudahDicekCount = $booking->items->count() - $belumDicekCount;
        $allChecked = $booking->items->isNotEmpty() && $belumDicekCount === 0;

        return view('panel.bookings.show', compact(
            'booking',
            'totalPenggantian',
            'belumDicekCount',
            'sudahDicekCount',
            'allChecked'
        ));
    }

    public function updateItemCondition(Request $request, Booking $booking, BookingItem $bookingItem)
    {
        if ($bookingItem->booking_id !== $booking->id) {
            abort(404);
        }

        if ($booking->status === 'cancelled') {
            return redirect()->route('panel.bookings.show', $booking)
                ->with('error', 'Booking yang dibatalkan tidak dapat diperbarui kondisi pengembalian alatnya.');
        }

        $kondisiInput = $request->input('kondisi_kembali');
        $isDamagedOrLost = in_array($kondisiInput, ['rusak', 'hilang'], true);

        $validated = $request->validate([
            'kondisi_kembali' => ['required', Rule::in(['baik', 'rusak', 'hilang'])],
            'biaya_penggantian' => $isDamagedOrLost
                ? ['required', 'integer', 'min:1']
                : ['nullable', 'integer', 'min:0'],
            'catatan_kondisi' => ['nullable', 'string', 'max:1000'],
        ], [
            'kondisi_kembali.required' => 'Kondisi kembali wajib dipilih.',
            'kondisi_kembali.in' => 'Pilihan kondisi kembali tidak valid.',
            'biaya_penggantian.required' => 'Biaya penggantian wajib diisi jika alat berstatus rusak atau hilang.',
            'biaya_penggantian.integer' => 'Biaya penggantian harus berupa angka bulat.',
            'biaya_penggantian.min' => $isDamagedOrLost
                ? 'Biaya penggantian wajib lebih dari Rp 0 untuk alat rusak atau hilang.'
                : 'Biaya penggantian tidak boleh negatif.',
        ]);

        $biayaPenggantian = $isDamagedOrLost ? (int) $validated['biaya_penggantian'] : 0;
        $catatan = $validated['catatan_kondisi'] ?? null;

        $bookingItem->update([
            'kondisi_kembali' => $validated['kondisi_kembali'],
            'biaya_penggantian' => $biayaPenggantian,
            'catatan_kondisi' => $catatan,
        ]);

        $itemName = $bookingItem->item?->nama ?? "Item #{$bookingItem->item_id}";
        $dendaInfo = $biayaPenggantian > 0
            ? ' (Biaya penggantian: Rp ' . number_format($biayaPenggantian, 0, ',', '.') . ')'
            : '';

        StaffLog::record(
            'update_kondisi_alat',
            "Memperbarui kondisi alat \"{$itemName}\" pada booking {$booking->kode_booking} menjadi {$validated['kondisi_kembali']}{$dendaInfo}."
                . ($catatan ? " Catatan: {$catatan}" : '')
        );

        return redirect()->route('panel.bookings.show', $booking)
            ->with('success', "Kondisi alat \"{$itemName}\" berhasil diperbarui menjadi " . strtoupper($validated['kondisi_kembali']) . '.');
    }

    public function complete(Booking $booking)
    {
        if ($booking->status !== 'confirmed') {
            return redirect()->route('panel.bookings.show', $booking)
                ->with('error', 'Hanya transaksi berstatus confirmed yang dapat ditandai selesai.');
        }

        if ($booking->cancellation()->where('status', 'pending')->exists()) {
            return redirect()->route('panel.bookings.show', $booking)
                ->with('error', 'Booking ini masih punya pengajuan pembatalan yang menunggu keputusan. Proses pembatalannya dulu.');
        }

        $belumDicek = $booking->items()->where('kondisi_kembali', 'belum_dicek')->count();

        if ($belumDicek > 0) {
            return redirect()->route('panel.bookings.show', $booking)
                ->with('error', "Masih ada {$belumDicek} item yang belum diperiksa kondisinya. Periksa seluruh alat terlebih dahulu.");
        }

        $booking->update([
            'status' => 'completed',
        ]);

        StaffLog::record(
            'selesaikan_booking',
            "Menandai transaksi booking {$booking->kode_booking} sebagai completed."
        );

        return redirect()->route('panel.bookings.show', $booking)
            ->with('success', "Transaksi {$booking->kode_booking} berhasil ditandai selesai (completed).");
    }
}
