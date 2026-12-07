<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class CheckinController extends Controller
{
    public function index()
    {
        return view('front.checkin.index', [
            'searched' => false,
            'booking'  => null,
        ]);
    }

    public function search(Request $request)
    {
        $data = $request->validate([
            'kode_booking' => ['required', 'string', 'max:50'],
            'kontak'       => ['required', 'string', 'max:255'],
        ], [], [
            'kode_booking' => 'kode booking',
            'kontak'       => 'email atau nomor telepon',
        ]);

        $kode   = strtoupper(trim($data['kode_booking']));
        $kontak = trim($data['kontak']);

        // kode_booking DAN (email_pemesan ATAU telepon_pemesan)
        $booking = Booking::with('items.item')
            ->where('kode_booking', $kode)
            ->where(function ($query) use ($kontak) {
                $query->whereRaw('LOWER(email_pemesan) = ?', [mb_strtolower($kontak)])
                    ->orWhere('telepon_pemesan', $kontak);
            })
            ->first();

        return view('front.checkin.index', [
            'searched' => true,
            'booking'  => $booking,
        ]);
    }
}
