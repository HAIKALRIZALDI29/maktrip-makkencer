<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Cancellation;
use App\Models\Item;

class DashboardController extends Controller
{
    public function index()
    {
        // KPI: Sewa Hari Ini
        $sewaHariIni = Booking::whereDate('tanggal_mulai', today())
            ->orWhereDate('created_at', today())
            ->count();

        // KPI: Pembatalan Menunggu
        $pembatalanMenunggu = Cancellation::where('status', 'pending')->count();

        // KPI: Pendapatan (sum total_harga dari booking confirmed/completed)
        $pendapatan = Booking::whereIn('status', ['confirmed', 'completed'])
            ->sum('total_harga');

        // KPI: Total Unit Inventaris
        $totalInventaris = Item::sum('stok_total');

        // Tabel Booking Terbaru
        $bookings = Booking::with('items.item')
            ->latest()
            ->take(15)
            ->get();

        return view('panel.dashboard', compact(
            'sewaHariIni',
            'pembatalanMenunggu',
            'pendapatan',
            'totalInventaris',
            'bookings'
        ));
    }
}
