@extends('layouts.panel')

@section('title', 'Detail Transaksi ' . $booking->kode_booking)
@section('page-label', 'Detail Transaksi & Inspeksi Alat')

@section('content')

<div style="margin-bottom:20px;">
    <a href="{{ route('panel.bookings.index') }}" style="display:inline-flex; align-items:center; gap:6px; font-size:11px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#6D7F63; text-decoration:none;">
        <span class="material-symbols-outlined" style="font-size:16px;">arrow_back</span>
        Kembali ke Daftar Transaksi
    </a>
</div>

{{-- Header --}}
<div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:24px; gap:16px; flex-wrap:wrap; padding-bottom:20px; border-bottom:1px solid #D6D5CE;">
    <div>
        <div style="font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#6D7F63; margin-bottom:6px;">
            <span style="display:inline-block; width:6px; height:6px; background:#4B6043; margin-right:8px; vertical-align:middle;"></span>
            Dossier Transaksi
        </div>
        <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
            <h1 class="font-editorial" style="font-size:30px; font-weight:600; color:#263322; margin:0;">
                {{ $booking->kode_booking }}
            </h1>
            <span class="badge badge-{{ $booking->status }}">{{ strtoupper($booking->status) }}</span>
        </div>
    </div>

    @if($booking->status === 'confirmed')
    <form method="POST" action="{{ route('panel.bookings.complete', $booking) }}"
          onsubmit="return confirm('Tandai transaksi {{ $booking->kode_booking }} sebagai selesai (completed)?')">
        @csrf
        @method('PATCH')
        <button type="submit"
                class="btn-primary"
                style="padding:11px 22px; {{ !$allChecked ? 'opacity:0.55;' : '' }}">
            <span class="material-symbols-outlined" style="font-size:18px;">task_alt</span>
            Tandai Booking Selesai (Completed)
        </button>
        @if(!$allChecked)
            <div style="font-size:11px; color:#573e1d; margin-top:6px; text-align:right;">
                Periksa {{ $belumDicekCount }} item lagi sebelum menyelesaikan transaksi.
            </div>
        @endif
    </form>
    @endif
</div>

@if($errors->any())
<div style="background:#ffdad6; border:1px solid #ba1a1a; padding:14px 18px; margin-bottom:20px; color:#93000a; font-size:13px;">
    <strong style="display:block; margin-bottom:4px; text-transform:uppercase; font-size:11px; letter-spacing:0.08em;">Periksa Input Anda</strong>
    <ul style="margin:0; padding-left:18px;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@if($booking->cancellation)
<div style="background:#EFECE4; border:1px solid #D6D5CE; padding:14px 18px; margin-bottom:20px; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
    <div>
        <span class="badge badge-{{ $booking->cancellation->status }}" style="margin-right:8px;">
            Pembatalan: {{ strtoupper($booking->cancellation->status) }}
        </span>
        <span style="font-size:13px; color:#263322;">
            Alasan: {{ $booking->cancellation->alasan }}
        </span>
    </div>
    <a href="{{ route('panel.cancellations.index') }}" class="btn-secondary" style="padding:6px 14px; font-size:10px;">
        Buka Pengajuan Pembatalan &rarr;
    </a>
</div>
@endif

{{-- Booking Metadata Grid --}}
<div class="grid-4col" style="border:1px solid #D6D5CE; background:#FFFFFF; margin-bottom:24px;">
    <div style="padding:20px; border-right:1px solid #D6D5CE; border-bottom:1px solid #D6D5CE;">
        <div class="form-label">Data Pemesan</div>
        <div style="font-weight:600; font-size:15px; color:#263322;">{{ $booking->nama_pemesan }}</div>
        <div style="font-size:12px; color:#5A6356; margin-top:4px;">{{ $booking->email_pemesan }}</div>
        <div style="font-size:12px; color:#5A6356;">{{ $booking->telepon_pemesan }}</div>
    </div>
    <div style="padding:20px; border-right:1px solid #D6D5CE; border-bottom:1px solid #D6D5CE;">
        <div class="form-label">Periode Sewa</div>
        <div style="font-weight:600; font-size:14px; color:#263322;">
            {{ \Carbon\Carbon::parse($booking->tanggal_mulai)->format('d M Y') }} — {{ \Carbon\Carbon::parse($booking->tanggal_selesai)->format('d M Y') }}
        </div>
        <div style="font-size:12px; color:#6D7F63; margin-top:4px;">Durasi: {{ $booking->durasi_hari }} hari</div>
        <div style="font-size:12px; color:#6D7F63;">Metode: {{ strtoupper($booking->metode_pembayaran) }}</div>
    </div>
    <div style="padding:20px; border-right:1px solid #D6D5CE; border-bottom:1px solid #D6D5CE;">
        <div class="form-label">Total Harga Sewa</div>
        <div class="kpi-number" style="font-size:24px;">
            Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
        </div>
        <div style="font-size:11px; color:#5A6356; margin-top:6px;">
            Asuransi: {{ $booking->pakai_asuransi ? 'Ya (Rp ' . number_format($booking->biaya_asuransi, 0, ',', '.') . ')' : 'Tidak' }}
        </div>
    </div>
    <div style="padding:20px; border-bottom:1px solid #D6D5CE;">
        <div class="form-label">Total Biaya Penggantian</div>
        <div class="kpi-number" style="font-size:24px; {{ $totalPenggantian > 0 ? 'color:#ba1a1a;' : '' }}">
            Rp {{ number_format($totalPenggantian, 0, ',', '.') }}
        </div>
        <div style="font-size:11px; color:#6D7F63; margin-top:6px;">
            Progres Cek: {{ $sudahDicekCount }}/{{ $booking->items->count() }} item
        </div>
    </div>
</div>

{{-- Booking Items & Condition Inspection Forms --}}
<div style="background:#FFFFFF; border:1px solid #D6D5CE;">
    <div style="padding:18px 24px; border-bottom:1px solid #D6D5CE; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
        <div>
            <h2 class="font-editorial" style="font-size:20px; font-weight:500; color:#263322; margin:0;">
                Daftar Item &amp; Pencatatan Kondisi Pengembalian
            </h2>
            <div style="font-size:12px; color:#5A6356; margin-top:4px;">
                Periksa kondisi setiap unit yang kembali. Biaya penggantian wajib diisi jika alat berstatus <strong>rusak</strong> atau <strong>hilang</strong>.
            </div>
        </div>
        <span style="font-size:11px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#4B6043; background:#EFECE4; padding:6px 12px; border:1px solid #D6D5CE;">
            {{ $sudahDicekCount }} / {{ $booking->items->count() }} Diperiksa
        </span>
    </div>

    <div>
        @forelse($booking->items as $bi)
        <div style="padding:22px 24px; border-bottom:1px solid #D6D5CE;">
            <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:16px; flex-wrap:wrap; margin-bottom:16px;">
                <div>
                    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                        <span style="font-weight:700; font-size:15px; color:#263322;">
                            {{ $bi->item?->nama ?? 'Item #' . $bi->item_id }}
                        </span>
                        @if($bi->item)
                        <span class="badge" style="{{ $bi->item->jenis === 'glamping' ? 'background:#ffddb5;color:#2a1800;border-color:#705531;' : 'background:#d5e9c7;color:#263322;border-color:#6D7F63;' }}">
                            {{ ucfirst($bi->item->jenis) }}
                        </span>
                        @endif
                        <span class="badge badge-{{ $bi->kondisi_kembali }}">
                            Kondisi: {{ str_replace('_', ' ', $bi->kondisi_kembali) }}
                        </span>
                    </div>
                    <div style="font-size:12px; color:#5A6356; margin-top:4px;">
                        Jumlah: <strong>{{ $bi->jumlah_unit }} unit</strong>
                        &bull; Tarif: Rp {{ number_format($bi->harga_satuan, 0, ',', '.') }}/hari
                        &bull; Subtotal: <strong>Rp {{ number_format($bi->subtotal, 0, ',', '.') }}</strong>
                    </div>
                </div>

                @if($bi->biaya_penggantian > 0)
                <div style="background:#ffdad6; border:1px solid #ba1a1a; padding:6px 12px; text-align:right;">
                    <div style="font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; color:#93000a;">Denda Penggantian</div>
                    <div style="font-weight:700; font-size:14px; color:#93000a;">Rp {{ number_format($bi->biaya_penggantian, 0, ',', '.') }}</div>
                </div>
                @endif
            </div>

            @if($booking->status !== 'cancelled')
            <form method="POST" action="{{ route('panel.bookings.items.update', [$booking, $bi]) }}"
                  style="background:#FAF9F4; border:1px solid #D6D5CE; padding:16px;"
                  data-condition-form>
                @csrf
                @method('PATCH')

                <div style="display:grid; grid-template-columns:1fr 1fr 2fr auto; gap:14px; align-items:end;" class="item-condition-grid">
                    <div>
                        <label class="form-label" for="kondisi_{{ $bi->id }}">Kondisi Kembali <span style="color:#ba1a1a;">*</span></label>
                        <select id="kondisi_{{ $bi->id }}" name="kondisi_kembali" class="form-select condition-select" required>
                            @if($bi->kondisi_kembali === 'belum_dicek')
                                <option value="" disabled selected>— Pilih Kondisi —</option>
                            @endif
                            <option value="baik" {{ $bi->kondisi_kembali === 'baik' ? 'selected' : '' }}>Baik</option>
                            <option value="rusak" {{ $bi->kondisi_kembali === 'rusak' ? 'selected' : '' }}>Rusak</option>
                            <option value="hilang" {{ $bi->kondisi_kembali === 'hilang' ? 'selected' : '' }}>Hilang</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label" for="biaya_{{ $bi->id }}">
                            Biaya Penggantian (Rp)
                            <span class="fee-required-mark" style="color:#ba1a1a; display:{{ in_array($bi->kondisi_kembali, ['rusak', 'hilang']) ? 'inline' : 'none' }};">*</span>
                        </label>
                        <input type="number" id="biaya_{{ $bi->id }}" name="biaya_penggantian"
                               class="form-input fee-input"
                               value="{{ $bi->biaya_penggantian }}" min="0"
                               placeholder="0">
                    </div>

                    <div>
                        <label class="form-label" for="catatan_{{ $bi->id }}">Catatan Kondisi</label>
                        <input type="text" id="catatan_{{ $bi->id }}" name="catatan_kondisi" class="form-input"
                               value="{{ $bi->catatan_kondisi }}"
                               placeholder="mis. Frame patah 1 ruas, pasak kurang 2, atau lengkap &amp; bersih...">
                    </div>

                    <div>
                        <button type="submit" class="btn-primary" style="height:41px; white-space:nowrap;">
                            <span class="material-symbols-outlined" style="font-size:16px;">save</span>
                            Simpan Kondisi
                        </button>
                    </div>
                </div>
            </form>
            @else
                <div style="background:#EFECE4; border:1px solid #D6D5CE; padding:12px 14px; font-size:12px; color:#5A6356;">
                    Transaksi ini berstatus <strong>cancelled</strong>, pemeriksaan pengembalian alat dinonaktifkan.
                </div>
            @endif
        </div>
        @empty
        <div style="padding:40px; text-align:center; color:#6D7F63;">
            Tidak ada item dalam transaksi ini.
        </div>
        @endforelse
    </div>
</div>

<style>
@media (max-width: 900px) {
    .item-condition-grid { grid-template-columns: 1fr !important; }
}
</style>

@push('scripts')
<script>
document.querySelectorAll('[data-condition-form]').forEach(function (form) {
    const select = form.querySelector('.condition-select');
    const feeInput = form.querySelector('.fee-input');
    const requiredMark = form.querySelector('.fee-required-mark');

    function syncFeeState(isInitial) {
        const val = select.value;
        const needsFee = (val === 'rusak' || val === 'hilang');
        if (requiredMark) {
            requiredMark.style.display = needsFee ? 'inline' : 'none';
        }
        feeInput.required = needsFee;
        feeInput.min = needsFee ? '1' : '0';
        if (!isInitial) {
            if (val === 'baik') {
                feeInput.value = '0';
            } else if (needsFee && feeInput.value === '0') {
                feeInput.value = '';
                feeInput.placeholder = 'Wajib diisi > 0';
            }
        }
    }

    syncFeeState(true);
    select.addEventListener('change', function () { syncFeeState(false); });
});
</script>
@endpush

@endsection
