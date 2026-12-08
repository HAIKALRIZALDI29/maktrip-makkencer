@extends('layouts.app')

@section('title', 'Katalog Alat & Paket')

@section('content')

{{-- ═══ INTRO HEADER ═══ --}}
<section class="w-full bg-surface-container-low pt-8 pb-10 px-6 sm:px-10 border-b border-outline-variant">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div class="max-w-3xl space-y-3">
            <div class="flex items-center gap-2.5">
                <span class="inline-block w-2 h-2 bg-primary"></span>
                <span class="font-label text-label-sm uppercase tracking-widest text-secondary font-semibold">Inventaris Resmi Ekspedisi 2024 / 2025</span>
            </div>
            <h1 class="font-headline text-headline-lg text-primary leading-tight tracking-tight">
                Katalog Perlengkapan &amp; Paket Ekspedisi
            </h1>
            <p class="font-body text-body-lg text-on-surface-variant max-w-2xl">
                Peralatan gunung berkualitas tinggi, teruji cuaca ekstrem, dan disterilisasi standar medis untuk pendakian aman di Nusantara.
            </p>
        </div>
        <div class="flex flex-col items-start md:items-end border-l-2 md:border-l-0 md:border-r-2 border-primary-container pl-4 md:pl-0 md:pr-4 py-1 self-start md:self-end">
            <div class="flex items-center gap-2 text-primary font-title text-title-md">
                <span class="material-symbols-outlined text-[18px]">verified</span>
                <span>{{ $items->total() }} Peralatan Terdaftar</span>
            </div>
            <div class="font-label text-label-sm uppercase tracking-widest text-secondary mt-0.5">
                Terverifikasi Siap Pakai • QC Berlapis
            </div>
        </div>
    </div>
</section>

{{-- ═══ FILTER BAR ═══ --}}
<section class="w-full bg-surface-container-low border-b border-outline-variant sticky top-[72px] z-40">
    <div class="max-w-7xl mx-auto px-6 sm:px-10">
        {{-- Jenis Tabs --}}
        <div class="flex items-center gap-6 overflow-x-auto pt-4 text-nowrap">
            <a href="{{ route('catalog.index') }}"
               class="font-label text-label-md uppercase tracking-wider pb-3.5 border-b-2 transition-colors {{ !request('jenis') && !request('kategori') ? 'text-primary border-primary font-bold' : 'text-secondary hover:text-primary border-transparent' }}">
                Semua
            </a>
            <a href="{{ route('catalog.index', ['jenis' => 'alat']) }}"
               class="font-label text-label-md uppercase tracking-wider pb-3.5 border-b-2 transition-colors {{ request('jenis') === 'alat' ? 'text-primary border-primary font-bold' : 'text-secondary hover:text-primary border-transparent' }}">
                Alat Gunung
            </a>
            <a href="{{ route('catalog.index', ['jenis' => 'glamping']) }}"
               class="font-label text-label-md uppercase tracking-wider pb-3.5 border-b-2 transition-colors {{ request('jenis') === 'glamping' ? 'text-primary border-primary font-bold' : 'text-secondary hover:text-primary border-transparent' }}">
                Glamping
            </a>
        </div>
    </div>

    {{-- Kategori & Search --}}
    <div class="border-t border-outline-variant bg-surface-container py-4 px-6 sm:px-10">
        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
            <form method="GET" action="{{ route('catalog.index') }}" class="flex flex-col lg:flex-row items-stretch lg:items-center gap-3 w-full">
                @if(request('jenis'))
                    <input type="hidden" name="jenis" value="{{ request('jenis') }}">
                @endif

                {{-- Kategori select --}}
                <select name="kategori"
                        onchange="this.form.submit()"
                        class="bg-surface-container-lowest border border-outline-variant px-4 py-2 font-body text-body-md text-on-surface focus:outline-none focus:border-primary-container transition-colors">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>
                            {{ $kat }}
                        </option>
                    @endforeach
                </select>

                @if(request('kategori') || request('jenis'))
                    <a href="{{ route('catalog.index') }}"
                       class="px-4 py-2 border border-outline-variant bg-surface-container-lowest font-label text-label-sm uppercase tracking-wider text-secondary hover:text-primary transition-colors flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[14px]">close</span>
                        Reset Filter
                    </a>
                @endif
            </form>
        </div>
    </div>
</section>

{{-- ═══ CATALOG GRID ═══ --}}
<section class="w-full bg-surface-container-low py-12 px-6 sm:px-10">
    <div class="max-w-7xl mx-auto">
        @if($items->isEmpty())
            <div class="py-24 text-center border border-outline-variant bg-surface-container-lowest">
                <span class="material-symbols-outlined text-[48px] text-outline-variant block mb-4">inventory_2</span>
                <h3 class="font-headline text-headline-sm text-primary mb-2">Belum Ada Item</h3>
                <p class="font-body text-body-md text-on-surface-variant mb-6">Tidak ditemukan alat dengan filter yang dipilih.</p>
                <a href="{{ route('catalog.index') }}"
                   class="inline-flex items-center gap-1.5 bg-primary-container text-on-primary px-6 py-3 font-label text-label-md uppercase tracking-wider hover:bg-primary transition-colors">
                    Lihat Semua Katalog
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-8 gap-y-12">
                @foreach($items as $item)
                    <div class="flex flex-col group">
                        {{-- Image --}}
                        <div class="relative w-full aspect-[4/3] bg-surface-container-high overflow-hidden border border-[#D6D5CE] rounded-none">
                            <img src="{{ $item->gambar_url }}"
                                 alt="{{ $item->nama }}"
                                 class="w-full h-full {{ $item->gambar ? 'object-cover transition-transform duration-500 group-hover:scale-105' : 'object-contain p-8 bg-surface-container opacity-40' }}">
                            {{-- Jenis Badge --}}
                            <div class="absolute top-2.5 left-2.5 bg-surface-container-low/95 px-2 py-0.5 border border-outline-variant font-label text-label-sm uppercase tracking-wider text-primary">
                                {{ $item->jenis === 'glamping' ? 'Glamping' : 'Alat Gunung' }}
                            </div>
                            {{-- Stok Badge --}}
                            <div class="absolute top-2.5 right-2.5 bg-surface-container-lowest px-2 py-0.5 border border-outline-variant font-label text-label-sm uppercase tracking-wider text-primary font-bold">
                                Stok: {{ $item->stok_total }}
                            </div>
                        </div>

                        {{-- Content --}}
                        <div class="pt-3.5 flex flex-col flex-1">
                            <div class="flex items-center justify-between text-secondary font-label text-label-sm uppercase tracking-wider mb-1">
                                <span>{{ $item->kategori }}</span>
                            </div>
                            <h3 class="font-title text-title-lg text-primary mb-1 group-hover:text-primary-container transition-colors">{{ $item->nama }}</h3>
                            @if($item->deskripsi)
                                <p class="font-body text-body-md text-on-surface-variant mb-3 leading-relaxed line-clamp-2">{{ $item->deskripsi }}</p>
                            @endif
                            <div class="mt-auto pt-3 border-t border-outline-variant flex items-baseline justify-between">
                                <span class="font-headline text-headline-sm text-primary-container font-semibold" style="text-shadow: 0 2px 10px rgba(75,96,67,0.2);">
                                    Rp {{ number_format($item->tarif_harian, 0, ',', '.') }}
                                </span>
                                <span class="font-label text-label-sm uppercase tracking-wider text-on-surface-variant">/ hari</span>
                            </div>
                            {{-- Tombol Pesan Alat --}}
                            @if($item->stok_total > 0)
                                <form method="POST" action="{{ route('booking.cart.add') }}" class="mt-3">
                                    @csrf
                                    <input type="hidden" name="item_id" value="{{ $item->id }}">
                                    <input type="hidden" name="jumlah_unit" value="1">
                                    <button type="submit"
                                            class="w-full py-2.5 bg-primary-container text-on-primary font-label text-label-sm uppercase tracking-widest font-bold hover:bg-primary transition-colors rounded-none flex items-center justify-center gap-1.5">
                                        <span class="material-symbols-outlined text-[16px]">add_shopping_cart</span>
                                        Pilih Sewa
                                    </button>
                                </form>
                            @else
                                <button disabled
                                        class="mt-3 w-full py-2.5 bg-surface-container border border-outline-variant font-label text-label-sm uppercase tracking-widest text-on-surface-variant cursor-not-allowed rounded-none">
                                    Stok Habis
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($items->hasPages())
                <div class="mt-14 pt-8 border-t border-outline-variant flex items-center justify-center gap-2">
                    {{ $items->links() }}
                </div>
            @endif
        @endif
    </div>
</section>

{{-- ═══ KETENTUAN GANTI RUGI & ASURANSI ═══ --}}
<section class="w-full px-6 sm:px-10 py-16 border-t border-outline-variant bg-surface-container">
    <div class="max-w-7xl mx-auto">
        <div class="mb-10">
            <span class="font-label text-label-sm uppercase tracking-widest text-secondary font-semibold block mb-1">Kebijakan Inventaris</span>
            <h2 class="font-headline text-headline-md text-primary">Ketentuan &amp; Klausul Perlindungan</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- Ketentuan Ganti Rugi --}}
            <div class="border border-outline-variant bg-surface-container-lowest p-8 space-y-5">
                <div class="flex items-center gap-3 pb-4 border-b border-outline-variant">
                    <span class="material-symbols-outlined text-[22px] text-primary">gavel</span>
                    <h3 class="font-title text-title-lg text-primary font-bold">Ganti Rugi Kerusakan &amp; Kehilangan</h3>
                </div>
                <ul class="space-y-4">
                    @php
                        $ketentuanGantiRugi = [
                            ['icon' => 'construction', 'title' => 'Kerusakan Ringan', 'desc' => 'Goresan, noda, atau kerusakan minor pada alat dikenakan biaya perbaikan sesuai estimasi teknisi, maksimal 30% dari nilai alat.'],
                            ['icon' => 'report', 'title' => 'Kerusakan Berat', 'desc' => 'Kerusakan struktural, patah, atau sobek besar dikenakan biaya penggantian 50%–100% dari harga pasar alat baru.'],
                            ['icon' => 'search_off', 'title' => 'Kehilangan Alat', 'desc' => 'Alat yang hilang dikenakan penggantian penuh 100% harga pasar. Penyewa wajib melaporkan maksimal 24 jam setelah kejadian.'],
                            ['icon' => 'schedule', 'title' => 'Keterlambatan Pengembalian', 'desc' => 'Keterlambatan dikenakan tarif harian ekstra per hari, dihitung otomatis hingga alat dikembalikan ke pos basecamp.'],
                        ];
                    @endphp
                    @foreach($ketentuanGantiRugi as $item)
                        <li class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-[18px] text-primary mt-0.5 shrink-0">{{ $item['icon'] }}</span>
                            <div>
                                <span class="font-label text-label-md uppercase tracking-wider text-primary font-bold block mb-0.5">{{ $item['title'] }}</span>
                                <span class="font-body text-body-md text-on-surface-variant leading-relaxed">{{ $item['desc'] }}</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Ketentuan Asuransi Glamping --}}
            <div class="border border-outline-variant bg-surface-container-lowest p-8 space-y-5">
                <div class="flex items-center gap-3 pb-4 border-b border-outline-variant">
                    <span class="material-symbols-outlined text-[22px] text-primary">verified_user</span>
                    <h3 class="font-title text-title-lg text-primary font-bold">Asuransi Proteksi Glamping</h3>
                </div>
                <div class="p-4 border-l-2 border-primary-container bg-surface-container-low">
                    <p class="font-body text-body-md text-on-surface leading-relaxed">
                        Paket glamping premium dilengkapi <strong>Proteksi Perlengkapan Ekspedisi</strong> — perlindungan otomatis terhadap kerusakan akibat cuaca ekstrem, bencana alam, dan kejadian tak terduga.
                    </p>
                </div>
                <ul class="space-y-4">
                    @php
                        $ketentuanAsuransi = [
                            ['icon' => 'thunderstorm', 'title' => 'Force Majeure', 'desc' => 'Kerusakan akibat badai, petir, banjir, atau bencana alam tercatat BMKG ditanggung penuh tanpa potongan.'],
                            ['icon' => 'cancel_schedule_send', 'title' => 'Pembatalan Bergaransi', 'desc' => 'Pembatalan >72 jam sebelum tanggal pengambilan mendapat refund 100%. Pembatalan 24–72 jam mendapat refund 50%.'],
                            ['icon' => 'health_and_safety', 'title' => 'Kondisi Medis Darurat', 'desc' => 'Pembatalan karena kondisi medis anggota tim yang terdokumentasi mendapat proteksi refund penuh.'],
                            ['icon' => 'policy', 'title' => 'Penutupan Jalur Resmi', 'desc' => 'Jika jalur ditutup resmi oleh Balai Taman Nasional, refund otomatis diproses tanpa biaya administrasi.'],
                        ];
                    @endphp
                    @foreach($ketentuanAsuransi as $item)
                        <li class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-[18px] text-primary mt-0.5 shrink-0">{{ $item['icon'] }}</span>
                            <div>
                                <span class="font-label text-label-md uppercase tracking-wider text-primary font-bold block mb-0.5">{{ $item['title'] }}</span>
                                <span class="font-body text-body-md text-on-surface-variant leading-relaxed">{{ $item['desc'] }}</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

@endsection
