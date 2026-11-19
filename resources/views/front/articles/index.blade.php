@extends('layouts.app')

@section('title', 'Jurnal & Panduan Lapangan')

@section('content')

{{-- ═══ TOP BANNER ═══ --}}
<section class="w-full border-b border-outline-variant py-3 px-6 md:px-12 bg-surface-container-low">
    <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-4 text-secondary font-label text-label-sm uppercase tracking-widest">
        <div class="flex items-center gap-2">
            <span class="inline-block w-1.5 h-1.5 bg-primary-container"></span>
            <span>Arsip Literasi Terkurasi — No. Dokumen: MKTR-PUB-24/25</span>
        </div>
        <div class="flex items-center gap-6">
            <span class="hidden sm:inline">Koordinat Pos: 7°35'12.4"S 110°26'18.8"E</span>
            <span class="text-primary font-bold">Status: Terbuka untuk Umum</span>
        </div>
    </div>
</section>

{{-- ═══ EDITORIAL HEADER ═══ --}}
<section class="w-full pt-12 pb-10 px-6 md:px-12 bg-surface-container-low border-b border-outline-variant">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 pb-10">
            <div class="max-w-3xl space-y-4">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary text-[18px]">menu_book</span>
                    <p class="font-label text-label-md text-secondary uppercase tracking-[0.16em]">
                        Catatan Ekspedisi &amp; Literatur Rimba
                    </p>
                </div>
                <h1 class="font-headline text-display-mobile lg:text-display text-primary tracking-tight" style="text-shadow: 0 2px 14px rgba(75, 96, 67, 0.18);">
                    Jurnal &amp; Panduan Lapangan
                </h1>
                <p class="font-body text-body-lg text-on-surface-variant max-w-2xl leading-relaxed">
                    Kumpulan monograf teknis perkemahan dataran tinggi, protokol perawatan instrumen alam bebas, telaah material ultralight, serta pedoman etika kesiapsiagaan darurat untuk petualang mandiri.
                </p>
            </div>
            {{-- Editorial Stamp Badge --}}
            <div class="hidden lg:flex flex-col items-start border-l border-outline-variant pl-8 py-1 space-y-2">
                <span class="font-label text-label-sm uppercase tracking-widest text-secondary">Edisi Cetak Daring</span>
                <span class="font-headline text-headline-sm text-primary italic">Vol. IV / Kuartal Hujan</span>
                <span class="font-label text-label-sm text-on-surface-variant">Kurasi Laboratorium Lapangan Merapi</span>
            </div>
        </div>

        {{-- Count bar --}}
        <div class="pt-6 border-t border-outline-variant flex flex-wrap items-center justify-between gap-4">
            <span class="font-label text-label-sm text-secondary uppercase tracking-widest">
                {{ $articles->total() }} Artikel Tersedia
            </span>
            <span class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider">
                Diurutkan berdasarkan terbaru
            </span>
        </div>
    </div>
</section>

{{-- ═══ ARTICLE GRID ═══ --}}
<section class="w-full py-16 px-6 md:px-12 bg-surface-container-low">
    <div class="max-w-7xl mx-auto">

        @if($articles->isEmpty())
            <div class="py-24 text-center border border-outline-variant bg-surface-container-lowest">
                <span class="material-symbols-outlined text-[48px] text-outline-variant block mb-4">article</span>
                <h3 class="font-headline text-headline-sm text-primary mb-2">Belum Ada Artikel</h3>
                <p class="font-body text-body-md text-on-surface-variant">Tim redaksi sedang menyiapkan konten terbaru.</p>
            </div>
        @else
            {{-- Featured First Article --}}
            @php $featured = $articles->first(); @endphp
            @if($articles->currentPage() === 1 && $featured)
                <div class="mb-14 border border-outline-variant bg-surface-container-lowest">
                    <div class="mb-6 px-6 pt-6 flex items-center gap-3">
                        <span class="h-2 w-2 bg-primary"></span>
                        <span class="font-label text-label-md uppercase tracking-widest text-primary font-semibold">Sorotan Utama Edisi Ini</span>
                    </div>
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-0">
                        {{-- Image --}}
                        <div class="lg:col-span-6 relative border-b lg:border-b-0 lg:border-r border-outline-variant overflow-hidden group min-h-[300px]">
                            @if($featured->gambar)
                                <img src="{{ asset('storage/'.$featured->gambar) }}"
                                     alt="{{ $featured->judul }}"
                                     class="w-full h-full min-h-[300px] object-cover transition-transform duration-700 group-hover:scale-[1.01]">
                            @else
                                <div class="w-full h-full min-h-[300px] bg-surface-container flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[48px] text-outline-variant">article</span>
                                </div>
                            @endif
                            <div class="absolute top-4 left-4 bg-primary text-on-primary px-3 py-1.5 font-label text-label-sm uppercase tracking-widest">
                                Artikel Utama
                            </div>
                        </div>
                        {{-- Content --}}
                        <div class="lg:col-span-6 p-8 lg:p-12 flex flex-col justify-between bg-surface-container-lowest">
                            <div class="space-y-5">
                                <div class="flex flex-wrap items-center gap-3 text-secondary font-label text-label-sm uppercase tracking-wider">
                                    <span class="text-tertiary-container font-bold tracking-widest">Panduan &amp; Ekspedisi</span>
                                    <span class="text-outline-variant">•</span>
                                    <span>{{ $featured->created_at->diffForHumans() }}</span>
                                    @if($featured->author)
                                        <span class="text-outline-variant">•</span>
                                        <span>{{ $featured->author->name }}</span>
                                    @endif
                                </div>
                                <h2 class="font-headline text-headline-lg text-primary font-serif leading-tight" style="text-shadow: 0 2px 12px rgba(75, 96, 67, 0.22);">
                                    {{ $featured->judul }}
                                </h2>
                                <p class="font-body text-body-lg text-on-surface-variant leading-relaxed">
                                    {{ Str::limit(strip_tags($featured->konten), 200) }}
                                </p>
                            </div>
                            <div class="pt-6 border-t border-outline-variant flex items-center justify-between">
                                <a href="{{ route('articles.show', $featured->slug) }}"
                                   class="inline-flex items-center gap-2 bg-primary-container text-on-primary px-6 py-3 font-label text-label-md uppercase tracking-wider hover:bg-primary transition-colors">
                                    Baca Artikel
                                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Article Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-12">
                @foreach($articles as $index => $article)
                    @if($articles->currentPage() === 1 && $index === 0)
                        @continue
                    @endif
                    <article class="flex flex-col group border border-outline-variant bg-surface-container-lowest">
                        {{-- Image --}}
                        <div class="relative w-full aspect-[16/9] overflow-hidden border-b border-outline-variant">
                            @if($article->gambar)
                                <img src="{{ asset('storage/'.$article->gambar) }}"
                                     alt="{{ $article->judul }}"
                                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            @else
                                <div class="w-full h-full bg-surface-container flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[36px] text-outline-variant">article</span>
                                </div>
                            @endif
                        </div>
                        {{-- Content --}}
                        <div class="p-6 flex flex-col flex-1">
                            <div class="flex items-center justify-between font-label text-label-sm text-secondary uppercase tracking-wider mb-2">
                                <span>Panduan</span>
                                <span>{{ $article->created_at->format('d M Y') }}</span>
                            </div>
                            <h3 class="font-headline text-headline-sm text-primary mb-3 leading-snug group-hover:text-primary-container transition-colors">
                                {{ $article->judul }}
                            </h3>
                            <p class="font-body text-body-md text-on-surface-variant leading-relaxed mb-4 flex-1 line-clamp-3">
                                {{ Str::limit(strip_tags($article->konten), 120) }}
                            </p>
                            <div class="pt-4 border-t border-outline-variant flex items-center justify-between">
                                @if($article->author)
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 bg-primary-container text-on-primary flex items-center justify-center font-label text-label-sm font-bold">
                                            {{ strtoupper(substr($article->author->name, 0, 2)) }}
                                        </div>
                                        <span class="font-label text-label-sm text-secondary">{{ $article->author->name }}</span>
                                    </div>
                                @endif
                                <a href="{{ route('articles.show', $article->slug) }}"
                                   class="font-label text-label-sm uppercase tracking-wider text-primary underline underline-offset-4 hover:text-primary-container transition-colors">
                                    Baca →
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($articles->hasPages())
                <div class="mt-14 pt-8 border-t border-outline-variant flex items-center justify-center">
                    {{ $articles->links() }}
                </div>
            @endif
        @endif
    </div>
</section>

@endsection
