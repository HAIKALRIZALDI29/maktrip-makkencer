<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Cancellation;
use App\Models\StaffLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CancellationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $query = Cancellation::with(['booking.items.item', 'booking.user', 'processor'])
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->latest('id');

        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        }

        $cancellations = $query->paginate(12)->withQueryString();

        $counts = [
            'all' => Cancellation::count(),
            'pending' => Cancellation::where('status', 'pending')->count(),
            'approved' => Cancellation::where('status', 'approved')->count(),
            'rejected' => Cancellation::where('status', 'rejected')->count(),
        ];

        $refundSuggestions = [];
        foreach ($cancellations as $cancellation) {
            if ($cancellation->booking) {
                $refundSuggestions[$cancellation->id] = $this->calculateRefundSuggestion($cancellation->booking);
            }
        }

        return view('panel.cancellations.index', compact(
            'cancellations',
            'status',
            'counts',
            'refundSuggestions'
        ));
    }

    public function approve(Request $request, Cancellation $cancellation)
    {
        $maxRefund = (int) ($cancellation->booking?->total_harga ?? 0);

        $validated = $request->validate([
            'nominal_refund' => ['required', 'integer', 'min:0', "max:{$maxRefund}"],
            'catatan_admin'  => 'nullable|string|max:1000',
        ], [
            'nominal_refund.required' => 'Nominal refund wajib diisi.',
            'nominal_refund.integer'  => 'Nominal refund harus berupa angka bulat.',
            'nominal_refund.min'      => 'Nominal refund tidak boleh kurang dari 0.',
            'nominal_refund.max'      => 'Nominal refund tidak boleh melebihi total booking (Rp '.number_format($maxRefund, 0, ',', '.').').',
        ]);

        $processed = DB::transaction(function () use ($cancellation, $validated) {
            $locked = Cancellation::with('booking')->lockForUpdate()->findOrFail($cancellation->id);

            if ($locked->status !== 'pending' || $locked->booking?->status !== 'confirmed') {
                return false;
            }

            $nominalRefund = (int) $validated['nominal_refund'];
            $catatan = $validated['catatan_admin'] ?? null;

            $locked->update([
                'status' => 'approved',
                'nominal_refund' => $nominalRefund,
                'catatan_admin' => $catatan,
                'diproses_oleh' => Auth::id(),
            ]);

            if ($locked->booking) {
                $locked->booking->update([
                    'status' => 'cancelled',
                ]);
            }

            $kodeBooking = $locked->booking?->kode_booking ?? "#{$locked->booking_id}";
            $formattedRefund = number_format($nominalRefund, 0, ',', '.');

            StaffLog::record(
                'approve_pembatalan',
                "Menyetujui pembatalan booking {$kodeBooking} dengan nominal refund Rp {$formattedRefund}."
                    . ($catatan ? " Catatan: {$catatan}" : '')
            );

            return true;
        });

        if (! $processed) {
            return redirect()->route('panel.cancellations.index')
                ->with('error', 'Pengajuan sudah diproses atau booking sudah tidak berstatus confirmed.');
        }

        return redirect()->route('panel.cancellations.index')
            ->with('success', 'Pengajuan pembatalan disetujui dan status booking diubah menjadi cancelled.');
    }

    public function reject(Request $request, Cancellation $cancellation)
    {
        $validated = $request->validate([
            'catatan_admin' => 'nullable|string|max:1000',
        ]);

        $processed = DB::transaction(function () use ($cancellation, $validated) {
            $locked = Cancellation::with('booking')->lockForUpdate()->findOrFail($cancellation->id);

            if ($locked->status !== 'pending' || $locked->booking?->status !== 'confirmed') {
                return false;
            }

            $catatan = $validated['catatan_admin'] ?? null;

            $locked->update([
                'status' => 'rejected',
                'nominal_refund' => 0,
                'catatan_admin' => $catatan,
                'diproses_oleh' => Auth::id(),
            ]);

            $kodeBooking = $locked->booking?->kode_booking ?? "#{$locked->booking_id}";

            StaffLog::record(
                'reject_pembatalan',
                "Menolak pengajuan pembatalan booking {$kodeBooking}."
                    . ($catatan ? " Catatan: {$catatan}" : '')
            );

            return true;
        });

        if (! $processed) {
            return redirect()->route('panel.cancellations.index')
                ->with('error', 'Pengajuan sudah diproses atau booking sudah tidak berstatus confirmed.');
        }

        return redirect()->route('panel.cancellations.index')
            ->with('success', 'Pengajuan pembatalan ditolak.');
    }

    /**
     * Hitung saran nominal refund berdasarkan aturan Asuransi Glamping.
     */
    private function calculateRefundSuggestion(Booking $booking): array
    {
        $dasarRefund = max(0, (int) $booking->total_harga - (int) $booking->biaya_asuransi);
        $today = Carbon::today();
        $tanggalMulai = Carbon::parse($booking->tanggal_mulai)->startOfDay();
        $selisihHari = (int) $today->diffInDays($tanggalMulai, false);

        if (! $booking->pakai_asuransi) {
            return [
                'pakai_asuransi' => false,
                'dasar_refund' => $dasarRefund,
                'selisih_hari' => $selisihHari,
                'persentase' => 0,
                'nominal' => 0,
                'aturan' => 'Tanpa Asuransi Glamping — saran refund default Rp 0 (dapat disesuaikan manual).',
            ];
        }

        if ($selisihHari > 3) {
            return [
                'pakai_asuransi' => true,
                'dasar_refund' => $dasarRefund,
                'selisih_hari' => $selisihHari,
                'persentase' => 100,
                'nominal' => $dasarRefund,
                'aturan' => "Asuransi Aktif & H-{$selisihHari} (> 3 hari sebelum mulai) — refund 100% dari total bersih sewa.",
            ];
        }

        $nominal = (int) round($dasarRefund * 0.5);
        $hariLabel = $selisihHari >= 0 ? "H-{$selisihHari}" : 'lewat ' . abs($selisihHari) . ' hari';

        return [
            'pakai_asuransi' => true,
            'dasar_refund' => $dasarRefund,
            'selisih_hari' => $selisihHari,
            'persentase' => 50,
            'nominal' => $nominal,
            'aturan' => "Asuransi Aktif & {$hariLabel} (<= 3 hari sebelum mulai) — refund 50% dari total bersih sewa.",
        ];
    }
}
