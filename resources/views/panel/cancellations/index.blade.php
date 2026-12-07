@extends('layouts.panel')

@section('title', 'Pengajuan Pembatalan')
@section('page-label', 'Pengajuan Pembatalan & Refund')

@section('content')

{{-- Page Header --}}
<div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:24px; gap:16px; flex-wrap:wrap; padding-bottom:20px; border-bottom:1px solid #D6D5CE;">
    <div>
        <div style="font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#6D7F63; margin-bottom:4px;">
            <span style="display:inline-block; width:6px; height:6px; background:#4B6043; margin-right:8px; vertical-align:middle;"></span>
            Operasional &amp; Refund
        </div>
        <h1 class="font-editorial" style="font-size:28px; font-weight:500; color:#263322; margin:0;">
            Pengajuan Pembatalan &amp; Refund
        </h1>
    </div>

    <div class="filter-tabs">
        <a href="{{ route('panel.cancellations.index') }}" class="filter-tab {{ !$status ? 'active' : '' }}">
            Semua ({{ $counts['all'] }})
        </a>
        <a href="{{ route('panel.cancellations.index', ['status' => 'pending']) }}" class="filter-tab {{ $status === 'pending' ? 'active' : '' }}">
            Menunggu ({{ $counts['pending'] }})
        </a>
        <a href="{{ route('panel.cancellations.index', ['status' => 'approved']) }}" class="filter-tab {{ $status === 'approved' ? 'active' : '' }}">
            Disetujui ({{ $counts['approved'] }})
        </a>
        <a href="{{ route('panel.cancellations.index', ['status' => 'rejected']) }}" class="filter-tab {{ $status === 'rejected' ? 'active' : '' }}">
            Ditolak ({{ $counts['rejected'] }})
        </a>
    </div>
</div>

@if($errors->any())
<div style="background:#ffdad6; border:1px solid #ba1a1a; padding:14px 18px; margin-bottom:20px; color:#93000a; font-size:13px;">
    <strong style="display:block; margin-bottom:4px; text-transform:uppercase; font-size:11px; letter-spacing:0.08em;">Validasi Gagal</strong>
    <ul style="margin:0; padding-left:18px;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

{{-- Cancellations List --}}
@forelse($cancellations as $cancellation)
    @php
        $booking = $cancellation->booking;
        $suggestion = $refundSuggestions[$cancellation->id] ?? null;
    @endphp
    <div style="background:#FFFFFF; border:1px solid #D6D5CE; margin-bottom:20px;">

        {{-- Card Header Strip --}}
        <div style="background:#EFECE4; border-bottom:1px solid #D6D5CE; padding:14px 20px; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                @if($booking)
                    <a href="{{ route('panel.bookings.show', $booking) }}"
                       style="font-weight:700; font-size:13px; color:#263322; letter-spacing:0.06em; text-decoration:none; border-bottom:1px solid #4B6043;">
                        {{ $booking->kode_booking }}
                    </a>
                @else
                    <span style="font-weight:700; font-size:13px; color:#263322;">Booking #{{ $cancellation->booking_id }}</span>
                @endif

                <span class="badge badge-{{ $cancellation->status }}">{{ strtoupper($cancellation->status) }}</span>

                @if($booking)
                    <span class="badge" style="{{ $booking->pakai_asuransi ? 'background:#d5e9c7;color:#263322;border-color:#6D7F63;' : 'background:#FFFFFF;color:#5A6356;border-color:#D6D5CE;' }}">
                        {{ $booking->pakai_asuransi ? 'Pakai Asuransi Glamping' : 'Tanpa Asuransi' }}
                    </span>
                @endif
            </div>

            <div style="font-size:11px; font-weight:600; letter-spacing:0.06em; text-transform:uppercase; color:#6D7F63;">
                Diajukan: {{ $cancellation->created_at->format('d M Y, H:i') }}
            </div>
        </div>

        {{-- Card Body --}}
        <div class="grid-2-1" style="padding:20px; gap:24px;">

            {{-- Left Column: Booking & Reason Info --}}
            <div>
                @if($booking)
                <div class="grid-2col" style="padding-bottom:16px; margin-bottom:16px; border-bottom:1px solid #D6D5CE; gap:14px;">
                    <div>
                        <div class="form-label" style="margin-bottom:3px;">Pemesan</div>
                        <div style="font-weight:600; color:#263322; font-size:14px;">{{ $booking->nama_pemesan }}</div>
                        <div style="font-size:12px; color:#5A6356;">{{ $booking->email_pemesan }} &bull; {{ $booking->telepon_pemesan }}</div>
                    </div>
                    <div>
                        <div class="form-label" style="margin-bottom:3px;">Jadwal &amp; Status Booking</div>
                        <div style="font-weight:600; color:#263322; font-size:13px;">
                            {{ \Carbon\Carbon::parse($booking->tanggal_mulai)->format('d M Y') }} — {{ \Carbon\Carbon::parse($booking->tanggal_selesai)->format('d M Y') }}
                            <span style="font-weight:400; color:#6D7F63;">({{ $booking->durasi_hari }} hari)</span>
                        </div>
                        <div style="margin-top:4px;">
                            <span class="badge badge-{{ $booking->status }}">Booking: {{ $booking->status }}</span>
                        </div>
                    </div>
                </div>

                <div class="grid-2col" style="padding-bottom:16px; margin-bottom:16px; border-bottom:1px solid #D6D5CE; gap:14px;">
                    <div>
                        <div class="form-label" style="margin-bottom:6px;">Item Disewa</div>
                        @forelse($booking->items as $bi)
                            <div style="font-size:13px; color:#263322; line-height:1.6;">
                                <strong>{{ $bi->jumlah_unit }}&times;</strong> {{ $bi->item?->nama ?? 'Item #' . $bi->item_id }}
                                <span style="font-size:11px; color:#6D7F63;">(Rp {{ number_format($bi->subtotal, 0, ',', '.') }})</span>
                            </div>
                        @empty
                            <span style="font-size:12px; color:#6D7F63;">Tidak ada item</span>
                        @endforelse
                    </div>
                    <div>
                        <div class="form-label" style="margin-bottom:6px;">Rincian Pembayaran</div>
                        <div style="font-size:12px; color:#5A6356; line-height:1.8;">
                            <div>Total Harga: <strong style="color:#263322;">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</strong></div>
                            <div>Biaya Asuransi: <strong style="color:#263322;">Rp {{ number_format($booking->biaya_asuransi, 0, ',', '.') }}</strong></div>
                            @if($suggestion)
                            <div>Dasar Refund (Total &minus; Asuransi): <strong style="color:#263322;">Rp {{ number_format($suggestion['dasar_refund'], 0, ',', '.') }}</strong></div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                <div>
                    <div class="form-label" style="margin-bottom:6px;">Alasan Pembatalan Pemesan</div>
                    <div style="background:#FAF9F4; border:1px solid #D6D5CE; padding:12px 14px; font-size:13px; color:#263322; line-height:1.6;">
                        {{ $cancellation->alasan }}
                    </div>
                </div>
            </div>

            {{-- Right Column: Decision / Result --}}
            <div>
                @if($cancellation->status === 'pending')
                    {{-- Refund Rule Box --}}
                    @if($suggestion)
                    <div style="background:#EFECE4; border:1px solid #D6D5CE; padding:14px; margin-bottom:16px;">
                        <div style="font-size:10px; font-weight:700; letter-spacing:0.1em; text-transform:uppercase; color:#4B6043; margin-bottom:6px;">
                            Kalkulasi Saran Refund Otomatis
                        </div>
                        <div style="font-size:12px; color:#263322; line-height:1.5; margin-bottom:8px;">
                            {{ $suggestion['aturan'] }}
                        </div>
                        <div style="font-family:'Playfair Display',serif; font-size:22px; font-weight:600; color:#263322; text-shadow:0 2px 12px rgba(75,96,67,0.25);">
                            Rp {{ number_format($suggestion['nominal'], 0, ',', '.') }}
                            <span style="font-family:'Plus Jakarta Sans',sans-serif; font-size:11px; font-weight:600; color:#6D7F63; text-shadow:none;">({{ $suggestion['persentase'] }}%)</span>
                        </div>
                    </div>
                    @endif

                    {{-- Approve Form --}}
                    <form method="POST" action="{{ route('panel.cancellations.approve', $cancellation) }}"
                          style="border:1px solid #4B6043; background:#FAF9F4; padding:16px; margin-bottom:12px;"
                          onsubmit="return confirm('Setujui pembatalan ini? Status booking akan diubah menjadi cancelled dan stok akan terlepas.')">
                        @csrf
                        @method('PATCH')
                        <div style="font-size:11px; font-weight:700; letter-spacing:0.08em; text-transform:uppercase; color:#263322; margin-bottom:12px;">
                            Terima Pembatalan (Approve)
                        </div>

                        <div style="margin-bottom:12px;">
                            <label class="form-label" for="refund_{{ $cancellation->id }}">Nominal Refund (Rp)</label>
                            <input type="number" id="refund_{{ $cancellation->id }}" name="nominal_refund"
                                   class="form-input" min="0"
                                   value="{{ $suggestion['nominal'] ?? 0 }}" required>
                        </div>

                        <div style="margin-bottom:12px;">
                            <label class="form-label" for="note_approve_{{ $cancellation->id }}">Catatan Admin / Deposit</label>
                            <textarea id="note_approve_{{ $cancellation->id }}" name="catatan_admin" class="form-textarea"
                                      style="min-height:66px;" placeholder="Catatan pencairan refund, potongan deposit, rekening tujuan..."></textarea>
                        </div>

                        <button type="submit" class="btn-primary" style="width:100%; justify-content:center;">
                            <span class="material-symbols-outlined" style="font-size:16px;">check_circle</span>
                            Terima &amp; Batalkan Booking
                        </button>
                    </form>

                    {{-- Reject Form --}}
                    <form method="POST" action="{{ route('panel.cancellations.reject', $cancellation) }}"
                          style="border:1px solid #D6D5CE; background:#FFFFFF; padding:16px;"
                          onsubmit="return confirm('Tolak pengajuan pembatalan ini?')">
                        @csrf
                        @method('PATCH')
                        <div style="font-size:11px; font-weight:700; letter-spacing:0.08em; text-transform:uppercase; color:#93000a; margin-bottom:10px;">
                            Tolak Pembatalan (Reject)
                        </div>

                        <div style="margin-bottom:12px;">
                            <label class="form-label" for="note_reject_{{ $cancellation->id }}">Catatan Penolakan</label>
                            <input type="text" id="note_reject_{{ $cancellation->id }}" name="catatan_admin"
                                   class="form-input" placeholder="Alasan penolakan (opsional)...">
                        </div>

                        <button type="submit" class="btn-danger" style="width:100%; justify-content:center;">
                            <span class="material-symbols-outlined" style="font-size:16px;">cancel</span>
                            Tolak Pengajuan
                        </button>
                    </form>
                @else
                    {{-- Processed Result --}}
                    <div style="background:#FAF9F4; border:1px solid #D6D5CE; padding:18px;">
                        <div style="font-size:11px; font-weight:700; letter-spacing:0.08em; text-transform:uppercase; color:#6D7F63; margin-bottom:12px; padding-bottom:10px; border-bottom:1px solid #D6D5CE;">
                            Keputusan Pemrosesan
                        </div>

                        <div style="margin-bottom:12px;">
                            <div class="form-label" style="margin-bottom:2px;">Status Akhir</div>
                            <span class="badge badge-{{ $cancellation->status }}">{{ strtoupper($cancellation->status) }}</span>
                        </div>

                        @if($cancellation->status === 'approved')
                        <div style="margin-bottom:12px;">
                            <div class="form-label" style="margin-bottom:2px;">Nominal Refund Disetujui</div>
                            <div style="font-family:'Playfair Display',serif; font-size:24px; font-weight:600; color:#263322; text-shadow:0 2px 12px rgba(75,96,67,0.25);">
                                Rp {{ number_format($cancellation->nominal_refund, 0, ',', '.') }}
                            </div>
                        </div>
                        @endif

                        <div style="margin-bottom:12px;">
                            <div class="form-label" style="margin-bottom:2px;">Diproses Oleh</div>
                            <div style="font-size:13px; font-weight:600; color:#263322;">
                                {{ $cancellation->processor?->name ?? 'Sistem / Terhapus' }}
                            </div>
                            <div style="font-size:11px; color:#6D7F63;">
                                {{ $cancellation->updated_at->format('d M Y, H:i') }}
                            </div>
                        </div>

                        <div>
                            <div class="form-label" style="margin-bottom:4px;">Catatan Admin</div>
                            <div style="font-size:13px; color:#5A6356; line-height:1.5;">
                                {{ $cancellation->catatan_admin ?: '—' }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>
@empty
    <div style="background:#FFFFFF; border:1px solid #D6D5CE; padding:48px 24px; text-align:center; color:#6D7F63;">
        <span class="material-symbols-outlined" style="font-size:40px; color:#D6D5CE; display:block; margin-bottom:10px;">inbox</span>
        <div style="font-size:14px;">Belum ada pengajuan pembatalan{{ $status ? " dengan status {$status}" : '' }}.</div>
    </div>
@endforelse

@if($cancellations->hasPages())
<div style="background:#FFFFFF; border:1px solid #D6D5CE; padding:14px 20px;">
    {{ $cancellations->links() }}
</div>
@endif

@endsection
