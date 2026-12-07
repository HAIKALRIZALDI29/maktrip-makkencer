@extends('layouts.panel')

@section('title', 'Dashboard')
@section('page-label', 'Ringkasan Dashboard')

@section('content')

{{-- Page Header --}}
<div style="margin-bottom:28px; padding-bottom:20px; border-bottom:1px solid #D6D5CE;">
    <div style="font-family:'Plus Jakarta Sans',sans-serif; font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#6D7F63; margin-bottom:6px;">
        <span style="display:inline-block; width:6px; height:6px; background:#4B6043; margin-right:8px; vertical-align:middle;"></span>
        Operasional Harian
    </div>
    <h1 class="font-editorial" style="font-size:28px; font-weight:500; color:#263322; line-height:1.2; margin:0;">
        Ringkasan Dashboard
    </h1>
</div>

{{-- KPI Blocks --}}
<div class="kpi-grid" style="display:grid; grid-template-columns:repeat(4,1fr); border:1px solid #D6D5CE; background:#FFFFFF; margin-bottom:28px;">
    {{-- KPI 1: Sewa Hari Ini --}}
    <div style="padding:24px; border-right:1px solid #D6D5CE;">
        <div style="font-family:'Plus Jakarta Sans',sans-serif; font-size:11px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#6D7F63; margin-bottom:10px;">
            Sewa Hari Ini
        </div>
        <div class="kpi-number">{{ $sewaHariIni }}</div>
        <div style="font-size:11px; color:#5A6356; margin-top:6px;">booking aktif hari ini</div>
    </div>

    {{-- KPI 2: Pembatalan Menunggu --}}
    <div style="padding:24px; border-right:1px solid #D6D5CE;">
        <div style="font-family:'Plus Jakarta Sans',sans-serif; font-size:11px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#6D7F63; margin-bottom:10px;">
            Pembatalan Menunggu
        </div>
        <div class="kpi-number" style="{{ $pembatalanMenunggu > 0 ? 'color:#ba1a1a;' : '' }}">{{ $pembatalanMenunggu }}</div>
        <div style="font-size:11px; color:#5A6356; margin-top:6px;">permintaan pending</div>
    </div>

    {{-- KPI 3: Pendapatan --}}
    <div style="padding:24px; border-right:1px solid #D6D5CE;">
        <div style="font-family:'Plus Jakarta Sans',sans-serif; font-size:11px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#6D7F63; margin-bottom:10px;">
            Pendapatan Total
        </div>
        <div class="kpi-number" style="font-size:24px;">
            Rp {{ number_format($pendapatan, 0, ',', '.') }}
        </div>
        <div style="font-size:11px; color:#5A6356; margin-top:6px;">confirmed &amp; completed</div>
    </div>

    {{-- KPI 4: Total Unit --}}
    <div style="padding:24px;">
        <div style="font-family:'Plus Jakarta Sans',sans-serif; font-size:11px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#6D7F63; margin-bottom:10px;">
            Total Unit Inventaris
        </div>
        <div class="kpi-number">{{ $totalInventaris }}</div>
        <div style="font-size:11px; color:#5A6356; margin-top:6px;">unit tersedia di gudang</div>
    </div>
</div>

{{-- Responsive KPI stack on mobile --}}
<style>
@media (max-width: 768px) {
    .kpi-grid { grid-template-columns: 1fr 1fr !important; }
    .kpi-grid > div { border-right: 1px solid #D6D5CE !important; border-bottom: 1px solid #D6D5CE !important; }
    .kpi-grid > div:nth-child(even) { border-right: none !important; }
}
@media (max-width: 480px) {
    .kpi-grid { grid-template-columns: 1fr !important; }
    .kpi-grid > div { border-right: none !important; }
}
</style>

{{-- Latest Bookings Table --}}
<div style="background:#FFFFFF; border:1px solid #D6D5CE;">
    <div style="padding:18px 24px; border-bottom:1px solid #D6D5CE; display:flex; align-items:center; justify-content:space-between;">
        <h2 class="font-editorial" style="font-size:18px; font-weight:500; color:#263322; margin:0;">
            Transaksi Booking Terbaru
        </h2>
        <div style="display:flex; align-items:center; gap:16px;">
            <span style="font-family:'Plus Jakarta Sans',sans-serif; font-size:11px; letter-spacing:0.08em; text-transform:uppercase; color:#6D7F63;">
                {{ $bookings->count() }} Terakhir
            </span>
            <a href="{{ route('panel.bookings.index') }}" style="font-family:'Plus Jakarta Sans',sans-serif; font-size:11px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#4B6043; text-decoration:none; border-bottom:1px solid #4B6043; padding-bottom:2px;">
                Kelola Transaksi &rarr;
            </a>
        </div>
    </div>

    <div style="overflow-x:auto;">
        <table class="panel-table">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Nama Pemesan</th>
                    <th>Item Disewa</th>
                    <th>Periode Sewa</th>
                    <th style="text-align:right;">Total Harga</th>
                    <th style="text-align:center;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr>
                    <td>
                        <a href="{{ route('panel.bookings.show', $booking) }}" style="font-family:'Plus Jakarta Sans',sans-serif; font-weight:700; font-size:12px; color:#263322; letter-spacing:0.04em; text-decoration:none; border-bottom:1px solid #4B6043;">
                            {{ $booking->kode_booking }}
                        </a>
                    </td>
                    <td>
                        <div style="font-weight:600; color:#263322; font-size:13px;">{{ $booking->nama_pemesan }}</div>
                        <div style="font-size:11px; color:#6D7F63;">{{ $booking->email_pemesan }}</div>
                    </td>
                    <td>
                        @forelse($booking->items as $bi)
                            <div style="font-size:12px; color:#5A6356; line-height:1.6;">
                                {{ $bi->jumlah_unit }}× {{ $bi->item?->nama ?? '—' }}
                            </div>
                        @empty
                            <span style="color:#D6D5CE; font-size:12px;">—</span>
                        @endforelse
                    </td>
                    <td style="white-space:nowrap; font-size:12px;">
                        {{ \Carbon\Carbon::parse($booking->tanggal_mulai)->format('d M Y') }}
                        <span style="color:#D6D5CE; margin:0 4px;">—</span>
                        {{ \Carbon\Carbon::parse($booking->tanggal_selesai)->format('d M Y') }}
                    </td>
                    <td style="text-align:right; font-weight:600; color:#263322; font-size:13px; white-space:nowrap;">
                        Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                    </td>
                    <td style="text-align:center;">
                        <span class="badge badge-{{ $booking->status }}">{{ $booking->status }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding:40px; color:#6D7F63; font-size:13px;">
                        Belum ada data booking.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
