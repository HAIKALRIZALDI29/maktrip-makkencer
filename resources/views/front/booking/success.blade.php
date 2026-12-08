@extends('layouts.app')

@section('title', 'Reservasi Terkonfirmasi')

@section('content')

<section class="w-full px-6 sm:px-10 py-12">
    <div class="max-w-3xl mx-auto space-y-8">

        {{-- Kode Booking --}}
        <div class="border border-primary-container bg-surface-container-lowest p-8 md:p-10 text-center space-y-4">
            <span class="material-symbols-outlined text-[40px] text-primary">task_alt</span>
            <span class="font-label text-label-sm uppercase tracking-widest text-secondary font-bold block">Reservasi Terkonfirmasi</span>
            <h1 class="font-headline text-headline-md text-primary">Kode Booking Anda</h1>
            <div class="font-headline text-headline-lg text-primary-container font-bold text-glow tracking-widest break-all">
                {{ $booking->kode_booking }}
            </div>
            <p class="font-body text-body-md text-on-surface-variant max-w-xl mx-auto leading-relaxed">
                Simpan kode ini. Untuk menampilkan Digital Pickup Pass di Pos Basecamp, masukkan kode booking beserta email atau nomor telepon yang Anda gunakan saat reservasi.
            </p>
            <div class="pt-2 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ route('checkin.cek', ['kode_booking' => $booking->kode_booking]) }}"
                   class="inline-flex items-center justify-center bg-primary-container text-on-primary px-6 py-3 font-label text-label-md font-semibold uppercase tracking-widest hover:bg-primary transition-colors rounded-none">
                    Cek Booking &amp; Kartu QR
                </a>
                @auth
                    <a href="{{ route('profile.index') }}#manifest"
                       class="inline-flex items-center justify-center border border-primary-container text-primary-container px-6 py-3 font-label text-label-md font-semibold uppercase tracking-widest hover:bg-surface-container transition-colors rounded-none">
                        Riwayat Sewa
                    </a>
                @endauth
            </div>
        </div>

        {{-- Ringkasan --}}
        <div class="border border-outline-variant bg-surface-container-lowest">
            <div class="px-6 py-4 border-b border-outline-variant">
                <h2 class="font-title text-title-lg text-primary font-bold">Ringkasan Reservasi</h2>
            </div>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-4 p-6">
                <div>
                    <dt class="font-label text-label-sm uppercase tracking-wider text-secondary">Pemesan</dt>
                    <dd class="font-body text-body-md text-on-surface">{{ $booking->nama_pemesan }}</dd>
                </div>
                <div>
                    <dt class="font-label text-label-sm uppercase tracking-wider text-secondary">Kontak</dt>
                    <dd class="font-body text-body-md text-on-surface">{{ $booking->email_pemesan }} · {{ $booking->telepon_pemesan }}</dd>
                </div>
                <div>
                    <dt class="font-label text-label-sm uppercase tracking-wider text-secondary">Periode Sewa</dt>
                    <dd class="font-body text-body-md text-on-surface">
                        {{ $booking->tanggal_mulai->locale('id')->translatedFormat('d M Y') }} – {{ $booking->tanggal_selesai->locale('id')->translatedFormat('d M Y') }}
                        ({{ $booking->durasi_hari }} hari)
                    </dd>
                </div>
                <div>
                    <dt class="font-label text-label-sm uppercase tracking-wider text-secondary">Pembayaran</dt>
                    <dd class="font-body text-body-md text-on-surface">
                        {{ $booking->metode_pembayaran === 'sandbox_va' ? 'Virtual Account (Sandbox)' : ($booking->metode_pembayaran === 'sandbox_ewallet' ? 'E-Wallet (Sandbox)' : $booking->metode_pembayaran) }}
                    </dd>
                </div>
            </dl>

            <div class="border-t border-outline-variant overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-surface-container border-b border-outline-variant">
                            <th class="px-6 py-3 font-label text-label-sm uppercase tracking-wider text-secondary">Item</th>
                            <th class="px-6 py-3 font-label text-label-sm uppercase tracking-wider text-secondary text-right">Unit</th>
                            <th class="px-6 py-3 font-label text-label-sm uppercase tracking-wider text-secondary text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach($booking->items as $bi)
                            <tr>
                                <td class="px-6 py-3 font-body text-body-md text-on-surface">{{ $bi->item->nama }}</td>
                                <td class="px-6 py-3 font-body text-body-md text-on-surface text-right">{{ $bi->jumlah_unit }}</td>
                                <td class="px-6 py-3 font-body text-body-md text-on-surface text-right">Rp {{ number_format($bi->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                        @if($booking->pakai_asuransi)
                            <tr>
                                <td class="px-6 py-3 font-body text-body-md text-on-surface" colspan="2">Asuransi Proteksi Glamping</td>
                                <td class="px-6 py-3 font-body text-body-md text-on-surface text-right">Rp {{ number_format($booking->biaya_asuransi, 0, ',', '.') }}</td>
                            </tr>
                        @endif
                    </tbody>
                    <tfoot>
                        <tr class="border-t border-outline-variant">
                            <td class="px-6 py-4 font-label text-label-md uppercase tracking-wider text-primary font-bold" colspan="2">Total</td>
                            <td class="px-6 py-4 text-right font-headline text-headline-sm text-primary-container font-semibold text-glow-sm">
                                Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</section>

@endsection
