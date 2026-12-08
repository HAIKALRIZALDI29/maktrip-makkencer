@extends('layouts.app')

@section('title', 'Cek Booking & Digital Pickup Pass')

@section('content')

@php
    $fieldClass = 'w-full bg-surface-container-lowest border border-outline-variant px-4 py-2.5 font-body text-body-md text-primary focus:outline-none focus:border-primary transition-colors';
    $labelClass = 'block font-label text-label-md uppercase tracking-wider text-secondary font-semibold';
    $statusLabel = ['confirmed' => 'Terkonfirmasi', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'];
@endphp

{{-- ═══ INTRO HEADER ═══ --}}
<section class="w-full bg-surface-container-low pt-8 pb-10 px-6 sm:px-10 border-b border-outline-variant">
    <div class="max-w-7xl mx-auto space-y-3">
        <div class="flex items-center gap-2.5">
            <span class="inline-block w-2 h-2 bg-primary"></span>
            <span class="font-label text-label-sm uppercase tracking-widest text-secondary font-semibold">Verifikasi Pengambilan</span>
        </div>
        <h1 class="font-headline text-headline-lg text-primary leading-tight tracking-tight">
            Cek Booking &amp; Digital Pickup Pass
        </h1>
        <p class="font-body text-body-lg text-on-surface-variant max-w-2xl">
            Masukkan kode booking dan email atau nomor telepon pemesan untuk menampilkan kartu pengambilan.
        </p>
    </div>
</section>

<section class="w-full px-6 sm:px-10 py-10">
    <div class="max-w-7xl mx-auto space-y-10">

        {{-- ═══ FORM PENCARIAN ═══ --}}
        <div class="border border-outline-variant bg-surface-container-lowest max-w-3xl">
            <div class="px-6 py-4 border-b border-outline-variant flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">search</span>
                <h2 class="font-title text-title-lg text-primary font-bold">Verifikasi Booking</h2>
            </div>
            <form method="POST" action="{{ route('checkin.cek.search') }}" class="p-6 space-y-5">
                @csrf

                @if($errors->any())
                    <div class="p-4 border border-error bg-error-container">
                        <ul class="space-y-1">
                            @foreach($errors->all() as $error)
                                <li class="font-body text-body-md text-on-error-container flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[14px]">error</span>
                                    {{ $error }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label for="kode_booking" class="{{ $labelClass }}">Kode Booking</label>
                        <input type="text" id="kode_booking" name="kode_booking"
                               value="{{ old('kode_booking', request('kode_booking')) }}"
                               placeholder="MMK-20261203-AB12"
                               class="{{ $fieldClass }} uppercase" required>
                    </div>
                    <div class="space-y-1">
                        <label for="kontak" class="{{ $labelClass }}">Email atau Telepon Pemesan</label>
                        <input type="text" id="kontak" name="kontak"
                               value="{{ old('kontak') }}"
                               placeholder="email@contoh.com / 08123456789"
                               class="{{ $fieldClass }}" required>
                    </div>
                </div>
                <p class="font-label text-label-sm text-on-surface-variant">
                    Gunakan email atau nomor telepon persis seperti yang diisikan saat reservasi.
                </p>
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 bg-primary-container text-on-primary px-8 py-3 font-label text-label-md font-semibold uppercase tracking-widest hover:bg-primary transition-colors">
                    <span class="material-symbols-outlined text-[16px]">verified</span>
                    Cek Booking
                </button>
            </form>
        </div>

        {{-- ═══ HASIL ═══ --}}
        @if($searched)

            @if(! $booking)
                <div class="max-w-3xl p-6 border border-error bg-error-container flex items-start gap-3">
                    <span class="material-symbols-outlined text-error">search_off</span>
                    <div>
                        <span class="font-label text-label-md uppercase tracking-wider text-on-error-container font-bold block">Booking Tidak Ditemukan</span>
                        <p class="font-body text-body-md text-on-error-container">Periksa kembali kode booking serta email atau nomor telepon yang digunakan saat reservasi.</p>
                    </div>
                </div>

            @elseif($booking->status !== 'confirmed')
                <div class="max-w-3xl p-6 border border-outline-variant bg-surface-container-lowest flex items-start gap-3">
                    <span class="material-symbols-outlined text-primary">info</span>
                    <div>
                        <span class="font-label text-label-md uppercase tracking-wider text-primary font-bold block">
                            {{ $booking->kode_booking }} — {{ $statusLabel[$booking->status] ?? $booking->status }}
                        </span>
                        <p class="font-body text-body-md text-on-surface-variant">
                            Digital Pickup Pass hanya tersedia untuk booking berstatus terkonfirmasi.
                        </p>
                    </div>
                </div>

            @else
                @php
                    $itemAlat     = $booking->items->filter(fn ($bi) => $bi->item->jenis === 'alat');
                    $itemGlamping = $booking->items->filter(fn ($bi) => $bi->item->jenis === 'glamping');
                @endphp

                {{-- Kartu Pengambilan --}}
                <div class="border border-primary-container bg-surface-container-lowest">
                    <div class="px-6 py-4 border-b border-outline-variant flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-[20px]">badge</span>
                            <h2 class="font-title text-title-lg text-primary font-bold">Digital Pickup Pass</h2>
                        </div>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 border border-primary-container bg-surface-container font-label text-label-sm uppercase tracking-wider text-primary font-bold text-glow-sm">
                            <span class="material-symbols-outlined text-[13px]">verified</span>
                            {{ $statusLabel[$booking->status] }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12">
                        {{-- QR --}}
                        <div class="md:col-span-4 p-8 flex flex-col items-center justify-center gap-4 border-b md:border-b-0 md:border-r border-outline-variant">
                            <div id="qr-box" class="p-3 bg-white border border-outline-variant" aria-label="QR code dummy {{ $booking->kode_booking }}"></div>
                            <div class="text-center">
                                <div class="font-label text-label-sm uppercase tracking-widest text-secondary">Kode Booking</div>
                                <div class="font-headline text-headline-sm text-primary-container font-bold text-glow tracking-widest break-all">{{ $booking->kode_booking }}</div>
                            </div>
                            <span class="font-label text-label-sm uppercase tracking-wider text-on-surface-variant">QR dummy untuk simulasi</span>
                        </div>

                        {{-- Detail --}}
                        <div class="md:col-span-8 p-6 md:p-8 space-y-6">
                            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-4">
                                <div>
                                    <dt class="font-label text-label-sm uppercase tracking-wider text-secondary">Pemesan</dt>
                                    <dd class="font-body text-body-md text-on-surface">{{ $booking->nama_pemesan }}</dd>
                                </div>
                                <div>
                                    <dt class="font-label text-label-sm uppercase tracking-wider text-secondary">Kontak</dt>
                                    <dd class="font-body text-body-md text-on-surface">{{ $booking->telepon_pemesan }}</dd>
                                </div>
                                <div>
                                    <dt class="font-label text-label-sm uppercase tracking-wider text-secondary">Tanggal Mulai</dt>
                                    <dd class="font-body text-body-md text-on-surface">{{ $booking->tanggal_mulai->locale('id')->translatedFormat('d F Y') }}</dd>
                                </div>
                                <div>
                                    <dt class="font-label text-label-sm uppercase tracking-wider text-secondary">Tanggal Selesai</dt>
                                    <dd class="font-body text-body-md text-on-surface">{{ $booking->tanggal_selesai->locale('id')->translatedFormat('d F Y') }} ({{ $booking->durasi_hari }} hari)</dd>
                                </div>
                            </dl>

                            <div class="border border-outline-variant overflow-x-auto">
                                <table class="w-full text-left">
                                    <thead>
                                        <tr class="bg-surface-container border-b border-outline-variant">
                                            <th class="px-4 py-2.5 font-label text-label-sm uppercase tracking-wider text-secondary">Item Sewa</th>
                                            <th class="px-4 py-2.5 font-label text-label-sm uppercase tracking-wider text-secondary">Jenis</th>
                                            <th class="px-4 py-2.5 font-label text-label-sm uppercase tracking-wider text-secondary text-right">Unit</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-outline-variant">
                                        @foreach($booking->items as $bi)
                                            <tr>
                                                <td class="px-4 py-2.5 font-body text-body-md text-on-surface">{{ $bi->item->nama }}</td>
                                                <td class="px-4 py-2.5 font-body text-body-md text-on-surface-variant">{{ $bi->item->jenis === 'glamping' ? 'Glamping' : 'Alat Gunung' }}</td>
                                                <td class="px-4 py-2.5 font-body text-body-md text-on-surface text-right">{{ $bi->jumlah_unit }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Checklist --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    {{-- Checklist kondisi awal alat --}}
                    <div class="border border-outline-variant bg-surface-container-lowest">
                        <div class="px-6 py-4 border-b border-outline-variant flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-[20px]">checklist</span>
                            <h3 class="font-title text-title-lg text-primary font-bold">Checklist Kondisi Awal Alat</h3>
                        </div>
                        <div class="p-6 space-y-6">
                            @forelse($itemAlat as $bi)
                                <div class="space-y-2">
                                    <div class="font-label text-label-md uppercase tracking-wider text-primary font-bold">
                                        {{ $bi->item->nama }} <span class="text-secondary">× {{ $bi->jumlah_unit }}</span>
                                    </div>
                                    @foreach(['Jumlah unit sesuai pesanan', 'Seluruh komponen dan aksesori lengkap', 'Kondisi fisik baik (tidak sobek, patah, atau rusak)', 'Alat bersih dan siap pakai'] as $n => $baris)
                                        <label class="flex items-start gap-3 cursor-pointer">
                                            <input type="checkbox" class="mt-1 w-4 h-4 accent-[#4B6043]">
                                            <span class="font-body text-body-md text-on-surface-variant">{{ $baris }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            @empty
                                <p class="font-body text-body-md text-on-surface-variant">Tidak ada alat gunung pada booking ini.</p>
                            @endforelse
                            <p class="font-label text-label-sm text-on-surface-variant">Dicek bersama petugas saat pengambilan; centang tidak disimpan.</p>
                        </div>
                    </div>

                    {{-- Checklist serah terima glamping & asuransi --}}
                    <div class="border border-outline-variant bg-surface-container-lowest">
                        <div class="px-6 py-4 border-b border-outline-variant flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-[20px]">night_shelter</span>
                            <h3 class="font-title text-title-lg text-primary font-bold">Serah Terima Glamping &amp; Asuransi</h3>
                        </div>
                        <div class="p-6 space-y-6">
                            @forelse($itemGlamping as $bi)
                                <div class="space-y-2">
                                    <div class="font-label text-label-md uppercase tracking-wider text-primary font-bold">
                                        {{ $bi->item->nama }} <span class="text-secondary">× {{ $bi->jumlah_unit }}</span>
                                    </div>
                                    @foreach(['Akses atau kunci unit diserahkan', 'Kamar dan kasur bersih serta layak pakai', 'Listrik, lampu, dan perlengkapan kamar berfungsi', 'Inventaris kamar sesuai daftar'] as $baris)
                                        <label class="flex items-start gap-3 cursor-pointer">
                                            <input type="checkbox" class="mt-1 w-4 h-4 accent-[#4B6043]">
                                            <span class="font-body text-body-md text-on-surface-variant">{{ $baris }}</span>
                                        </label>
                                    @endforeach
                                </div>

                                <div class="p-4 border-l-2 {{ $booking->pakai_asuransi ? 'border-primary-container' : 'border-outline-variant' }} bg-surface-container-low">
                                    <span class="font-label text-label-sm uppercase tracking-widest text-secondary block">Status Asuransi</span>
                                    @if($booking->pakai_asuransi)
                                        <span class="font-headline text-headline-sm text-primary-container font-semibold text-glow-sm">Aktif</span>
                                        <span class="font-body text-body-md text-on-surface-variant">— Rp {{ number_format($booking->biaya_asuransi, 0, ',', '.') }}</span>
                                    @else
                                        <span class="font-headline text-headline-sm text-primary font-semibold">Tidak Diambil</span>
                                    @endif
                                </div>
                            @empty
                                <p class="font-body text-body-md text-on-surface-variant">Tidak ada unit glamping pada booking ini, sehingga tidak ada serah terima kamar maupun asuransi.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            @endif
        @endif
    </div>
</section>

@endsection

@if($searched && $booking && $booking->status === 'confirmed')
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
    new QRCode(document.getElementById('qr-box'), {
        text: @json($booking->kode_booking),
        width: 168,
        height: 168,
        colorDark: '#263322',
        colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.M
    });
</script>
@endpush
@endif
