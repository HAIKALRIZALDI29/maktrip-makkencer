<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Item;

class HomeController extends Controller
{
    public function index()
    {
        $latestItems = Item::where('jenis', 'alat')->latest()->take(4)->get();

        return view('front.home', [
            'latestItems' => $latestItems,
            'charts'      => $this->chartData(),
        ]);
    }

    /**
     * Data 3 grafik publik beranda.
     */
    private function chartData(): array
    {
        $namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        // a) Tren: reservasi (selain yang dibatalkan) per bulan, 6 bulan terakhir termasuk bulan ini.
        $awal = now()->startOfMonth()->subMonths(5);

        $perBulan = Booking::where('status', '!=', 'cancelled')
            ->where('created_at', '>=', $awal)
            ->get(['created_at'])
            ->groupBy(fn ($booking) => $booking->created_at->format('Y-m'))
            ->map->count();

        $trenLabel = [];
        $trenData  = [];
        for ($i = 0; $i < 6; $i++) {
            $bulan       = $awal->copy()->addMonths($i);
            $trenLabel[] = $namaBulan[$bulan->month - 1].' '.$bulan->format('y');
            $trenData[]  = (int) ($perBulan[$bulan->format('Y-m')] ?? 0);
        }

        // b) Status transaksi: confirmed / completed / cancelled.
        $perStatus = Booking::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusData = [
            (int) ($perStatus['confirmed'] ?? 0),
            (int) ($perStatus['completed'] ?? 0),
            (int) ($perStatus['cancelled'] ?? 0),
        ];

        // c) Pemakaian stok hari ini per kategori: unit terpakai (booking confirmed aktif hari ini) / stok_total.
        $hariIni = now()->toDateString();

        $perKategori = Item::where('jenis', 'alat')->get()->groupBy('kategori')->map(function ($items) use ($hariIni) {
            $total    = (int) $items->sum('stok_total');
            $terpakai = (int) $items->sum(
                fn (Item $item) => $item->stok_total - $item->stokTersedia($hariIni, $hariIni)
            );

            return [
                'total'    => $total,
                'terpakai' => $terpakai,
                'persen'   => $total > 0 ? round($terpakai / $total * 100, 1) : 0,
            ];
        });

        return [
            'tren' => [
                'labels' => $trenLabel,
                'data'   => $trenData,
                'total'  => array_sum($trenData),
            ],
            'status' => [
                'labels' => ['Terkonfirmasi', 'Selesai', 'Dibatalkan'],
                'data'   => $statusData,
                'total'  => array_sum($statusData),
            ],
            'stok' => [
                'labels'   => $perKategori->keys()->values()->all(),
                'persen'   => $perKategori->pluck('persen')->values()->all(),
                'terpakai' => $perKategori->pluck('terpakai')->values()->all(),
                'total'    => $perKategori->pluck('total')->values()->all(),
                'terpakaiSemua' => (int) $perKategori->sum('terpakai'),
                'totalSemua'    => (int) $perKategori->sum('total'),
            ],
        ];
    }
}
