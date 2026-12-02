@extends('layouts.panel')

@section('title', 'Transaksi & Kondisi Alat')
@section('page-label', 'Transaksi & Kondisi Alat')

@section('content')

{{-- Page Header --}}
<div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:24px; gap:16px; flex-wrap:wrap; padding-bottom:20px; border-bottom:1px solid #D6D5CE;">
    <div>
        <div style="font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#6D7F63; margin-bottom:4px;">
            <span style="display:inline-block; width:6px; height:6px; background:#4B6043; margin-right:8px; vertical-align:middle;"></span>
            Transaksi Sewa &amp; Inspeksi
        </div>
        <h1 class="font-editorial" style="font-size:28px; font-weight:500; color:#263322; margin:0;">
            Transaksi &amp; Kondisi Pengembalian Alat
        </h1>
    </div>

    <div class="filter-tabs">
        <a href="{{ route('panel.bookings.index', array_filter(['search' => $search])) }}" class="filter-tab {{ !$status ? 'active' : '' }}">
            Semua ({{ $counts['all'] }})
        </a>
        <a href="{{ route('panel.bookings.index', array_filter(['status' => 'confirmed', 'search' => $search])) }}" class="filter-tab {{ $status === 'confirmed' ? 'active' : '' }}">
            Confirmed ({{ $counts['confirmed'] }})
        </a>
        <a href="{{ route('panel.bookings.index', array_filter(['status' => 'completed', 'search' => $search])) }}" class="filter-tab {{ $status === 'completed' ? 'active' : '' }}">
            Completed ({{ $counts['completed'] }})
        </a>
        <a href="{{ route('panel.bookings.index', array_filter(['status' => 'cancelled', 'search' => $search])) }}" class="filter-tab {{ $status === 'cancelled' ? 'active' : '' }}">
            Cancelled ({{ $counts['cancelled'] }})
        </a>
    </div>
</div>

{{-- Search Bar --}}
<div style="background:#FFFFFF; border:1px solid #D6D5CE; padding:16px 20px; margin-bottom:20px;">
    <form method="GET" action="{{ route('panel.bookings.index') }}" style="display:flex; gap:12px; align-items:flex-end; flex-wrap:wrap;">
        @if($status)
            <input type="hidden" name="status" value="{{ $status }}">
        @endif
        <div style="flex:1; min-width:220px;">
            <label class="form-label" for="search">Cari Kode Booking</label>
            <input type="text" id="search" name="search" class="form-input" value="{{ $search }}" placeholder="Masukkan kode booking, mis. MMK-2026-...">
        </div>
        <button type="submit" class="btn-primary" style="height:41px;">
            <span class="material-symbols-outlined" style="font-size:16px;">search</span>
            Cari
        </button>
        @if($search || $status)
            <a href="{{ route('panel.bookings.index') }}" class="btn-secondary" style="height:41px;">
                Reset
            </a>
        @endif
    </form>
</div>

{{-- Bookings Table --}}
<div style="background:#FFFFFF; border:1px solid #D6D5CE;">
    <div style="padding:14px 20px; border-bottom:1px solid #D6D5CE; display:flex; align-items:center; justify-content:space-between;">
        <span style="font-size:12px; color:#6D7F63;">{{ $bookings->total() }} transaksi ditemukan</span>
    </div>

    <div style="overflow-x:auto;">
        <table class="panel-table">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Pemesan</th>
                    <th>Item &amp; Inspeksi</th>
                    <th>Periode Sewa</th>
                    <th style="text-align:right;">Total &amp; Denda</th>
                    <th style="text-align:center;">Status</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                @php
                    $totalItems = $booking->items->count();
                    $checkedItems = $booking->items->where('kondisi_kembali', '!=', 'belum_dicek')->count();
                    $totalDenda = $booking->items->sum('biaya_penggantian');
                @endphp
                <tr>
                    <td>
                        <a href="{{ route('panel.bookings.show', $booking) }}"
                           style="font-weight:700; font-size:12px; color:#263322; letter-spacing:0.04em; text-decoration:none; border-bottom:1px solid #4B6043;">
                            {{ $booking->kode_booking }}
                        </a>
                        @if($booking->cancellation)
                            <div style="margin-top:4px;">
                                <span class="badge badge-{{ $booking->cancellation->status }}">
                                    Cancel: {{ $booking->cancellation->status }}
                                </span>
                            </div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight:600; color:#263322; font-size:13px;">{{ $booking->nama_pemesan }}</div>
                        <div style="font-size:11px; color:#6D7F63;">{{ $booking->telepon_pemesan }}</div>
                    </td>
                    <td>
                        @foreach($booking->items as $bi)
                            <div style="font-size:12px; color:#5A6356; line-height:1.6;">
                                {{ $bi->jumlah_unit }}&times; {{ $bi->item?->nama ?? 'Item #' . $bi->item_id }}
                                <span class="badge badge-{{ $bi->kondisi_kembali }}" style="margin-left:4px; font-size:9px;">
                                    {{ str_replace('_', ' ', $bi->kondisi_kembali) }}
                                </span>
                            </div>
                        @endforeach
                        <div style="font-size:10px; font-weight:600; letter-spacing:0.06em; text-transform:uppercase; color:#6D7F63; margin-top:4px;">
                            Inspeksi: {{ $checkedItems }}/{{ $totalItems }} item
                        </div>
                    </td>
                    <td style="white-space:nowrap; font-size:12px;">
                        <div>{{ \Carbon\Carbon::parse($booking->tanggal_mulai)->format('d M Y') }}</div>
                        <div style="color:#6D7F63;">s/d {{ \Carbon\Carbon::parse($booking->tanggal_selesai)->format('d M Y') }} ({{ $booking->durasi_hari }}h)</div>
                    </td>
                    <td style="text-align:right; white-space:nowrap;">
                        <div style="font-weight:600; color:#263322; font-size:13px;">
                            Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                        </div>
                        @if($totalDenda > 0)
                            <div style="font-size:11px; color:#ba1a1a; font-weight:600; margin-top:2px;">
                                + Denda Rp {{ number_format($totalDenda, 0, ',', '.') }}
                            </div>
                        @endif
                    </td>
                    <td style="text-align:center;">
                        <span class="badge badge-{{ $booking->status }}">{{ $booking->status }}</span>
                    </td>
                    <td style="text-align:center; white-space:nowrap;">
                        <a href="{{ route('panel.bookings.show', $booking) }}" class="btn-secondary" style="padding:6px 14px; font-size:10px;">
                            <span class="material-symbols-outlined" style="font-size:14px;">fact_check</span>
                            Detail &amp; Periksa
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center; padding:48px; color:#6D7F63;">
                        Tidak ada transaksi booking yang cocok.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($bookings->hasPages())
    <div style="padding:16px 20px; border-top:1px solid #D6D5CE;">
        {{ $bookings->links() }}
    </div>
    @endif
</div>

@endsection
