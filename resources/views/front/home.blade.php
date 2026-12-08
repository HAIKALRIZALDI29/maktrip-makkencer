@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

{{-- ═══ HERO SECTION ═══ --}}
<section class="w-full px-6 lg:px-12 py-16 lg:py-24 border-b border-outline-variant">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">

        {{-- Left: Editorial Headline --}}
        <div class="lg:col-span-6 flex flex-col justify-center space-y-6">
            <div class="flex items-center gap-3">
                <span class="w-2.5 h-2.5 bg-primary-container"></span>
                <span class="font-label text-label-sm uppercase tracking-widest text-secondary font-semibold">
                    Perlengkapan Gunung &amp; Glamping
                </span>
            </div>

            <h1 class="font-headline text-headline-lg lg:text-display text-primary leading-[1.1] tracking-tight" style="text-shadow: 0 2px 14px rgba(75,96,67,0.18);">
                Petualangan Tenang dengan
                <span class="text-primary-container italic block mt-1">
                    Peralatan Standar Ekspedisi.
                </span>
            </h1>

            <p class="font-body text-body-lg text-on-surface-variant max-w-xl leading-relaxed">
                Penyewaan tenda alpine, carrier teknikal, dan perlengkapan bivak berkualitas tinggi yang dirawat higienis untuk kenyamanan mendaki di gunung Nusantara.
            </p>

            <div class="pt-4 flex flex-wrap items-center gap-6">
                <a href="{{ route('catalog.index') }}"
                   class="inline-flex items-center justify-center bg-primary-container text-on-primary px-8 py-3.5 font-label text-label-md font-semibold uppercase tracking-widest hover:bg-primary transition-colors">
                    Lihat Katalog
                </a>
                <a href="#cara-reservasi"
                   class="font-label text-label-md font-semibold uppercase tracking-wider text-primary underline underline-offset-8 hover:text-primary-container transition-colors">
                    Cara Reservasi →
                </a>
            </div>

            <div class="pt-4 border-t border-outline-variant flex flex-wrap items-center gap-y-2 gap-x-6 text-on-surface-variant font-label text-label-sm uppercase tracking-wider">
                <span class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[15px] text-primary">verified</span>
                    Ketersediaan Terverifikasi Langsung
                </span>
                <span class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[15px] text-primary">sanitizer</span>
                    Sterilisasi Standar Medis Tiap Pakai
                </span>
            </div>
        </div>

        {{-- Right: Hero Visual --}}
        <div class="lg:col-span-6 flex flex-col">
            <div class="relative w-full border border-[#D6D5CE] bg-surface overflow-hidden rounded-none">
                <img src="{{ asset('images/puncak-prau.jpg') }}"
                     alt="Pemandangan Puncak Prau — Maktrip MakKencer"
                     class="w-full h-[380px] lg:h-[480px] object-cover block rounded-none">
                <div class="absolute top-4 left-4 bg-surface-container-low px-3 py-1.5 border border-[#D6D5CE] flex items-center gap-2 rounded-none">
                    <img src="{{ asset('images/maktrip-logo.png') }}" alt="Logo Maktrip" class="w-4 h-4 object-contain">
                    <span class="font-label text-label-sm tracking-widest uppercase text-primary font-bold">Field Specimen 01</span>
                </div>
            </div>
            <div class="pt-3 flex items-center justify-between font-label text-label-sm text-on-surface-variant border-t border-outline-variant mt-0">
                <span>Lokasi Uji: Puncak Prau, 2.565 mdpl</span>
                <span class="italic text-secondary font-headline text-headline-sm">Tenda Dome &amp; Seri Alpine</span>
            </div>
        </div>
    </div>
</section>

{{-- ═══ POPULAR GEAR / LATEST ITEMS ═══ --}}
<section class="w-full px-6 lg:px-12 py-16 lg:py-20 border-b border-outline-variant">
    <div class="max-w-7xl mx-auto">
        {{-- Header Row --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 pb-6 border-b border-outline-variant gap-4">
            <div>
                <span class="font-label text-label-sm uppercase tracking-widest text-secondary font-semibold block mb-1">
                    Koleksi Unggulan
                </span>
                <h2 class="font-headline text-headline-md text-primary">
                    Alat &amp; Paket Populer
                </h2>
                <p class="font-body text-body-md text-on-surface-variant mt-1">
                    Pilihan utama para pendaki dan pegiat alam terbuka musim ini.
                </p>
            </div>
            <div>
                <a href="{{ route('catalog.index') }}"
                   class="font-label text-label-md uppercase tracking-widest text-primary-container font-semibold inline-flex items-center gap-1.5 hover:text-primary transition-colors">
                    Lihat Semua Katalog
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>
        </div>

        {{-- 4-Column Grid --}}
        @if($latestItems->isEmpty())
            <div class="col-span-4 py-16 text-center border border-outline-variant bg-surface-container-lowest">
                <span class="material-symbols-outlined text-[40px] text-outline mb-3 block">inventory_2</span>
                <p class="font-label text-label-md uppercase tracking-widest text-on-surface-variant">Belum ada item di katalog</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($latestItems as $item)
                    <article class="flex flex-col group border border-[#D6D5CE] bg-surface-container-lowest rounded-none">
                        <div class="w-full aspect-[4/3] border-b border-[#D6D5CE] bg-surface-container-high relative overflow-hidden">
                            <img src="{{ $item->gambar_url }}"
                                 alt="{{ $item->nama }}"
                                 class="w-full h-full {{ $item->gambar ? 'object-cover transition-transform duration-500 group-hover:scale-105' : 'object-contain p-8 bg-surface-container opacity-40' }}">
                            <span class="absolute top-2 right-2 bg-surface px-2 py-0.5 border border-outline-variant font-label text-label-sm text-primary uppercase font-bold">
                                Stok: {{ $item->stok_total }} unit
                            </span>
                            <span class="absolute top-2 left-2 bg-primary-container text-on-primary px-2 py-0.5 font-label text-label-sm uppercase tracking-wider font-bold">
                                {{ $item->jenis === 'glamping' ? 'Glamping' : 'Alat Gunung' }}
                            </span>
                        </div>
                        <div class="p-4 flex flex-col flex-1">
                            <div class="font-label text-label-sm text-secondary uppercase tracking-wider mb-1">{{ $item->kategori }}</div>
                            <h3 class="font-headline text-title-lg text-primary mb-1">{{ $item->nama }}</h3>
                            @if($item->deskripsi)
                                <p class="font-body text-body-md text-on-surface-variant mb-3 line-clamp-2">{{ Str::limit($item->deskripsi, 60) }}</p>
                            @endif
                            <div class="mt-auto pt-3 border-t border-outline-variant flex items-baseline justify-between mb-3">
                                <span class="font-headline text-headline-sm text-primary-container font-semibold text-glow-sm">
                                    Rp {{ number_format($item->tarif_harian, 0, ',', '.') }}
                                </span>
                                <span class="font-label text-label-sm uppercase tracking-wider text-on-surface-variant">/ hari</span>
                            </div>
                            @if($item->stok_total > 0)
                                <form method="POST" action="{{ route('booking.cart.add') }}">
                                    @csrf
                                    <input type="hidden" name="item_id" value="{{ $item->id }}">
                                    <input type="hidden" name="jumlah_unit" value="1">
                                    <button type="submit"
                                            class="w-full py-2.5 bg-primary-container text-on-primary font-label text-label-sm uppercase tracking-widest font-bold hover:bg-primary transition-colors rounded-none flex items-center justify-center gap-1.5">
                                        <span class="material-symbols-outlined text-[16px]">add_shopping_cart</span>
                                        Pesan Alat
                                    </button>
                                </form>
                            @else
                                <button disabled
                                        class="w-full py-2.5 bg-surface-container border border-outline-variant font-label text-label-sm uppercase tracking-widest text-on-surface-variant cursor-not-allowed rounded-none">
                                    Stok Habis
                                </button>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- ═══ STATISTIK PENYEWAAN & KETERSEDIAAN ═══ --}}
<section class="w-full px-6 lg:px-12 py-16 border-b border-outline-variant bg-surface-container" id="statistik">
    <div class="max-w-7xl mx-auto">
        <div class="mb-10">
            <span class="font-label text-label-sm uppercase tracking-widest text-secondary font-semibold block mb-1">Analitik Inventaris</span>
            <h2 class="font-headline text-headline-md text-primary">Statistik Penyewaan &amp; Ketersediaan</h2>
            <p class="font-body text-body-md text-on-surface-variant mt-1">Ringkasan aktivitas reservasi dan pemakaian stok langsung dari basis data Maktrip MakKencer.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- a) Tren Penyewaan --}}
            <div class="border border-outline-variant bg-surface-container-lowest p-6 space-y-4">
                <div>
                    <span class="font-label text-label-sm uppercase tracking-widest text-secondary font-bold block">Tren Penyewaan Bulanan</span>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span class="font-headline text-headline-lg text-primary-container font-bold text-glow">{{ $charts['tren']['total'] }}</span>
                        <span class="font-label text-label-sm uppercase tracking-wider text-on-surface-variant">reservasi · 6 bulan terakhir</span>
                    </div>
                </div>
                <div class="relative h-56">
                    <canvas id="chart-tren" aria-label="Grafik garis tren penyewaan per bulan" role="img"></canvas>
                </div>
            </div>

            {{-- b) Status Transaksi & Pembatalan --}}
            <div class="border border-outline-variant bg-surface-container-lowest p-6 space-y-4">
                <div>
                    <span class="font-label text-label-sm uppercase tracking-widest text-secondary font-bold block">Status Transaksi &amp; Pembatalan</span>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span class="font-headline text-headline-lg text-primary-container font-bold text-glow">{{ $charts['status']['total'] }}</span>
                        <span class="font-label text-label-sm uppercase tracking-wider text-on-surface-variant">total transaksi</span>
                    </div>
                </div>
                <div class="relative h-56">
                    @if($charts['status']['total'] > 0)
                        <canvas id="chart-status" aria-label="Grafik donat status transaksi" role="img"></canvas>
                    @else
                        <div class="h-full flex items-center justify-center border border-dashed border-outline-variant bg-surface-container">
                            <p class="font-label text-label-sm uppercase tracking-widest text-on-surface-variant">Belum ada transaksi</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- c) Pemakaian Stok --}}
            <div class="border border-outline-variant bg-surface-container-lowest p-6 space-y-4">
                <div>
                    <span class="font-label text-label-sm uppercase tracking-widest text-secondary font-bold block">Pemakaian Stok per Kategori</span>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span class="font-headline text-headline-lg text-primary-container font-bold text-glow">{{ $charts['stok']['terpakaiSemua'] }}/{{ $charts['stok']['totalSemua'] }}</span>
                        <span class="font-label text-label-sm uppercase tracking-wider text-on-surface-variant">unit terpakai hari ini</span>
                    </div>
                </div>
                <div class="relative h-56">
                    @if(count($charts['stok']['labels']) > 0)
                        <canvas id="chart-stok" aria-label="Grafik batang horizontal pemakaian stok per kategori" role="img"></canvas>
                    @else
                        <div class="h-full flex items-center justify-center border border-dashed border-outline-variant bg-surface-container">
                            <p class="font-label text-label-sm uppercase tracking-widest text-on-surface-variant">Belum ada item</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══ CARA RESERVASI ═══ --}}
<section class="w-full px-6 lg:px-12 py-16 lg:py-20 border-b border-outline-variant" id="cara-reservasi">
    <div class="max-w-7xl mx-auto">
        <div class="mb-12 max-w-2xl">
            <span class="font-label text-label-sm uppercase tracking-widest text-secondary font-semibold block mb-2">Panduan Operasional</span>
            <h2 class="font-headline text-headline-md text-primary">Cara Reservasi Alat</h2>
            <p class="font-body text-body-md text-on-surface-variant mt-2 leading-relaxed">
                Proses sederhana, terstruktur, dan transparan — dari pilih alat hingga ambil di loker basecamp.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-0 border border-outline-variant">
            @php
                $steps = [
                    ['no' => '01', 'icon' => 'search', 'title' => 'Pilih Alat', 'desc' => 'Jelajahi katalog perlengkapan gunung & glamping. Filter berdasarkan jenis, kategori, dan tanggal ketersediaan.'],
                    ['no' => '02', 'icon' => 'edit_calendar', 'title' => 'Buat Reservasi', 'desc' => 'Isi formulir reservasi dengan tanggal mulai, tanggal selesai, dan jumlah unit yang dibutuhkan.'],
                    ['no' => '03', 'icon' => 'payments', 'title' => 'Pembayaran', 'desc' => 'Selesaikan pembayaran melalui transfer bank, QRIS, atau virtual account. Konfirmasi otomatis via WhatsApp.'],
                    ['no' => '04', 'icon' => 'lock_open', 'title' => 'Ambil di Loker', 'desc' => 'Gunakan kode booking Anda untuk membuka loker mandiri di Pos Kaliurang atau Pos Selo, 24 jam.'],
                ];
            @endphp
            @foreach($steps as $idx => $step)
                <div class="p-7 {{ $idx < 3 ? 'border-b md:border-b-0 md:border-r' : '' }} border-outline-variant bg-surface-container-lowest flex flex-col gap-5">
                    <div class="flex items-start justify-between">
                        <span class="font-headline text-headline-lg text-primary-container font-bold text-glow" style="text-shadow: 0 2px 10px rgba(75,96,67,0.2);">{{ $step['no'] }}</span>
                        <span class="material-symbols-outlined text-[22px] text-primary">{{ $step['icon'] }}</span>
                    </div>
                    <div>
                        <h3 class="font-title text-title-lg text-primary mb-2">{{ $step['title'] }}</h3>
                        <p class="font-body text-body-md text-on-surface-variant leading-relaxed">{{ $step['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- CTA Reservasi Online --}}
        <div class="mt-8 p-6 border border-primary-container bg-surface-container-lowest flex flex-col md:flex-row items-start md:items-center justify-between gap-4 rounded-none">
            <div>
                <span class="font-label text-label-sm uppercase tracking-widest text-primary font-bold block mb-1">Reservasi Online Siap Pakai</span>
                <p class="font-body text-body-md text-on-surface-variant">Pilih peralatan dan jadwal ekspedisi Anda langsung melalui formulir reservasi dengan validasi stok real-time.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('booking.index') }}"
                   class="bg-primary-container text-on-primary px-6 py-3 font-label text-label-md uppercase tracking-wider font-semibold hover:bg-primary transition-colors rounded-none inline-flex items-center gap-2">
                    <span class="material-symbols-outlined text-[16px]">edit_calendar</span>
                    Mulai Reservasi
                </a>
                <a href="{{ route('checkin.cek') }}"
                   class="border border-primary-container text-primary-container px-5 py-3 font-label text-label-md uppercase tracking-wider font-semibold hover:bg-surface-container transition-colors rounded-none">
                    Cek Booking
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ═══ KONTAK ═══ --}}
<section class="w-full px-6 lg:px-12 py-16 border-b border-outline-variant bg-surface-container-low" id="kontak">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-5 space-y-5">
                <div>
                    <span class="font-label text-label-sm uppercase tracking-widest text-secondary font-semibold block mb-2">Hubungi Basecamp</span>
                    <h2 class="font-headline text-headline-md text-primary">Kontak &amp; Lokasi</h2>
                </div>
                <p class="font-body text-body-md text-on-surface-variant leading-relaxed">
                    Tim kami siap membantu perencanaan ekspedisi Anda. Kunjungi kami langsung di Pos Basecamp atau hubungi via saluran resmi.
                </p>
                <ul class="space-y-4">
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-[20px] text-primary mt-0.5">pin_drop</span>
                        <div>
                            <span class="font-label text-label-sm uppercase tracking-wider text-secondary block mb-0.5">Pos Kaliurang</span>
                            <span class="font-body text-body-md text-on-surface">Jl. Kaliurang Km 20, Sleman, Yogyakarta</span>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-[20px] text-primary mt-0.5">pin_drop</span>
                        <div>
                            <span class="font-label text-label-sm uppercase tracking-wider text-secondary block mb-0.5">Pos Selo</span>
                            <span class="font-body text-body-md text-on-surface">Desa Selo, Boyolali, Jawa Tengah</span>
                        </div>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px] text-primary">call</span>
                        <span class="font-body text-body-md text-on-surface">+62 812-XXXX-XXXX (WhatsApp)</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px] text-primary">schedule</span>
                        <span class="font-body text-body-md text-on-surface">Operasional 24 Jam (Loker Mandiri)</span>
                    </li>
                </ul>
            </div>

            <div class="lg:col-span-7">
                <div class="border border-[#D6D5CE] bg-surface-container-lowest rounded-none overflow-hidden">
                    <iframe
                        title="Peta Lokasi Basecamp Pendakian Gunung Prau"
                        src="https://www.openstreetmap.org/export/embed.html?bbox=109.9018%2C-7.2265%2C109.9418%2C-7.1865&amp;layer=mapnik&amp;marker=-7.2065%2C109.9218"
                        class="w-full h-72 lg:h-[340px] block rounded-none"
                        style="border: 0;"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                    <div class="px-4 py-2.5 bg-surface-container-low border-t border-[#D6D5CE] flex flex-wrap items-center justify-between gap-2">
                        <span class="font-label text-label-sm uppercase tracking-wider text-secondary">
                            Basecamp Pendakian Prau &bull; Koordinat: -7.2065, 109.9218
                        </span>
                        <a href="https://www.openstreetmap.org/?mlat=-7.2065&amp;mlon=109.9218#map=14/-7.2065/109.9218"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="font-label text-label-sm uppercase tracking-wider text-primary font-semibold underline underline-offset-4 hover:text-primary-container">
                            Buka Peta Penuh &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    (function () {
        const charts = @json($charts);
        const OLIVE = '#4B6043', SAGE = '#6D7F63', SAND = '#B5946B';
        const GRID = '#D6D5CE', INK = '#263322';

        Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
        Chart.defaults.font.size = 11;
        Chart.defaults.color = INK;
        Chart.defaults.plugins.legend.labels.boxWidth = 10;
        Chart.defaults.plugins.legend.labels.boxHeight = 10;

        const tooltip = {
            backgroundColor: INK,
            titleColor: '#F5F4EF',
            bodyColor: '#F5F4EF',
            cornerRadius: 0,
            displayColors: false
        };

        // a) Garis: tren penyewaan
        new Chart(document.getElementById('chart-tren'), {
            type: 'line',
            data: {
                labels: charts.tren.labels,
                datasets: [{
                    label: 'Reservasi',
                    data: charts.tren.data,
                    borderColor: OLIVE,
                    backgroundColor: OLIVE,
                    borderWidth: 2,
                    pointRadius: 3,
                    pointStyle: 'rect',
                    tension: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip },
                scales: {
                    x: { grid: { display: false }, border: { color: GRID } },
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: GRID }, border: { display: false } }
                }
            }
        });

        // b) Donat: status transaksi
        const elStatus = document.getElementById('chart-status');
        if (elStatus) {
            new Chart(elStatus, {
                type: 'doughnut',
                data: {
                    labels: charts.status.labels,
                    datasets: [{
                        data: charts.status.data,
                        backgroundColor: [OLIVE, SAGE, SAND],
                        borderColor: '#FFFFFF',
                        borderWidth: 2,
                        borderRadius: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '62%',
                    plugins: { legend: { position: 'bottom' }, tooltip: { ...tooltip, displayColors: true } }
                }
            });
        }

        // c) Batang horizontal: pemakaian stok per kategori
        const elStok = document.getElementById('chart-stok');
        if (elStok) {
            new Chart(elStok, {
                type: 'bar',
                data: {
                    labels: charts.stok.labels,
                    datasets: [{
                        label: 'Pemakaian stok (%)',
                        data: charts.stok.persen,
                        backgroundColor: [OLIVE, SAGE, SAND],
                        borderWidth: 0,
                        borderRadius: 0
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            ...tooltip,
                            callbacks: {
                                label: (ctx) => ctx.parsed.x + '% (' + charts.stok.terpakai[ctx.dataIndex] + ' dari ' + charts.stok.total[ctx.dataIndex] + ' unit)'
                            }
                        }
                    },
                    scales: {
                        x: { beginAtZero: true, max: 100, ticks: { callback: (v) => v + '%' }, grid: { color: GRID }, border: { display: false } },
                        y: { grid: { display: false }, border: { color: GRID } }
                    }
                }
            });
        }
    })();
</script>
@endpush
