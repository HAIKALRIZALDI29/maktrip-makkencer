<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Cancellation;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CancellationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validateWithBag('cancellation', [
            'booking_id' => ['required', 'integer'],
            'alasan'     => ['required', 'string', 'min:10', 'max:1000'],
        ], [], [
            'booking_id' => 'reservasi',
            'alasan'     => 'alasan pembatalan',
        ]);

        $booking = Booking::where('id', $validated['booking_id'])
            ->where('user_id', Auth::id())
            ->first();

        if (! $booking || $booking->status !== 'confirmed') {
            return back()->withInput()->withErrors(
                ['booking_id' => 'Reservasi tidak ditemukan atau tidak dapat diajukan pembatalan.'],
                'cancellation'
            );
        }
        
        if ($booking->tanggal_mulai->lt(today())) {
            return back()->withInput()->withErrors(
                ['booking_id' => 'Pembatalan hanya dapat diajukan sebelum masa sewa dimulai.'],
                'cancellation'
            );
        }

        if ($booking->cancellation()->exists()) {
            return back()->withInput()->withErrors(
                ['booking_id' => 'Pembatalan untuk reservasi ini sudah pernah diajukan.'],
                'cancellation'
            );
        }

        try {
            Cancellation::create([
                'booking_id' => $booking->id,
                'alasan'     => $validated['alasan'],
                'status'     => 'pending',
            ]);
        } catch (UniqueConstraintViolationException) {
            return back()->withInput()->withErrors(
                ['booking_id' => 'Pembatalan untuk reservasi ini sudah pernah diajukan.'],
                'cancellation'
            );
        }

        return redirect()->to(route('profile.index').'#manifest')
            ->with('success', "Pengajuan pembatalan {$booking->kode_booking} berhasil dikirim dan menunggu tinjauan staf.");
    }
}
