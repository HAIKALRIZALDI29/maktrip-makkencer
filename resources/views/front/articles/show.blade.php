@extends('layouts.app')

@section('title', $article->judul)

@section('content')

{{-- ═══ BREADCRUMB ═══ --}}
<div class="border-b border-outline-variant bg-surface-container-low">
    <div class="max-w-7xl mx-auto px-6 md:px-12 py-3 flex items-center gap-2 font-label text-label-sm uppercase tracking-widest text-secondary">
        <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda</a>
        <span class="text-outline-variant">›</span>
        <a href="{{ route('articles.index') }}" class="hover:text-primary transition-colors">Jurnal &amp; Panduan</a>
        <span class="text-outline-variant">›</span>
        <span class="text-primary font-bold truncate max-w-[200px]">{{ Str::limit($article->judul, 40) }}</span>
    </div>
</div>

{{-- ═══ ARTICLE HEADER ═══ --}}
<section class="w-full pt-12 pb-10 px-6 md:px-12 border-b border-outline-variant bg-surface-container-low">
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="flex flex-wrap items-center gap-3 font-label text-label-sm text-secondary uppercase tracking-wider">
            <span class="text-tertiary-container font-bold">Jurnal Ekspedisi</span>
            <span class="text-outline-variant">•</span>
            <span>{{ $article->created_at->format('d F Y') }}</span>
            @if($article->author)
                <span class="text-outline-variant">•</span>
                <span>Oleh {{ $article->author->name }}</span>
            @endif
        </div>

        <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-primary leading-tight" style="text-shadow: 0 2px 14px rgba(75,96,67,0.18);">
            {{ $article->judul }}
        </h1>

        {{-- Divider --}}
        <div class="flex items-center gap-4 pt-2">
            <span class="h-px flex-1 bg-outline-variant"></span>
            <span class="font-label text-label-sm uppercase tracking-widest text-secondary">MKTR-PUB-24/25</span>
            <span class="h-px flex-1 bg-outline-variant"></span>
        </div>
    </div>
</section>

{{-- ═══ HERO IMAGE ═══ --}}
@if($article->gambar)
<div class="w-full border-b border-outline-variant">
    <div class="max-w-5xl mx-auto px-6 md:px-12 py-8">
        <div class="relative border border-outline-variant overflow-hidden">
            <img src="{{ asset('storage/'.$article->gambar) }}"
                 alt="{{ $article->judul }}"
                 class="w-full max-h-[480px] object-cover">
            <div class="absolute bottom-4 right-4 bg-surface-container-low/95 px-3 py-1 font-label text-label-sm border border-outline-variant text-secondary uppercase tracking-wider">
                Dokumentasi Lapangan
            </div>
        </div>
    </div>
</div>
@endif

{{-- ═══ ARTICLE BODY ═══ --}}
<section class="w-full py-14 px-6 md:px-12 bg-surface-container-low">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12">

        {{-- Main Content --}}
        <div class="lg:col-span-8">
            <div class="prose prose-lg max-w-none
                        prose-headings:font-headline prose-headings:text-primary
                        prose-p:font-body prose-p:text-on-surface-variant prose-p:leading-relaxed prose-p:text-body-lg
                        prose-a:text-primary prose-a:underline prose-a:underline-offset-4
                        prose-strong:text-primary
                        prose-blockquote:border-l-4 prose-blockquote:border-primary-container prose-blockquote:pl-4 prose-blockquote:italic prose-blockquote:text-on-surface-variant
                        prose-li:text-on-surface-variant prose-li:text-body-md"
                 style="font-family: 'Plus Jakarta Sans', sans-serif;">
                {!! nl2br(e($article->konten)) !!}
            </div>

            {{-- Author Footer --}}
            @if($article->author)
                <div class="mt-14 pt-8 border-t border-outline-variant flex items-center gap-5">
                    <div class="w-12 h-12 bg-primary-container text-on-primary flex items-center justify-center font-headline text-headline-sm font-bold shrink-0">
                        {{ strtoupper(substr($article->author->name, 0, 2)) }}
                    </div>
                    <div>
                        <span class="font-label text-label-sm uppercase tracking-widest text-secondary block mb-0.5">Penulis</span>
                        <span class="font-title text-title-lg text-primary font-bold">{{ $article->author->name }}</span>
                        @if($article->author->email)
                            <span class="font-label text-label-sm text-on-surface-variant block">{{ $article->author->email }}</span>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Back Link --}}
            <div class="mt-10">
                <a href="{{ route('articles.index') }}"
                   class="inline-flex items-center gap-2 font-label text-label-md uppercase tracking-wider text-primary underline underline-offset-4 hover:text-primary-container transition-colors">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    Kembali ke Jurnal &amp; Panduan
                </a>
            </div>
        </div>

        {{-- Sidebar --}}
        <aside class="lg:col-span-4 space-y-8">
            {{-- Artikel Terkait --}}
            @if($relatedArticles->isNotEmpty())
                <div class="border border-outline-variant bg-surface-container-lowest">
                    <div class="p-5 border-b border-outline-variant">
                        <span class="font-label text-label-sm uppercase tracking-widest text-secondary font-bold block mb-1">Baca Juga</span>
                        <h3 class="font-headline text-headline-sm text-primary">Artikel Terkait</h3>
                    </div>
                    <div class="divide-y divide-outline-variant">
                        @foreach($relatedArticles as $related)
                            <a href="{{ route('articles.show', $related->slug) }}"
                               class="flex gap-4 p-5 hover:bg-surface-container transition-colors group">
                                @if($related->gambar)
                                    <img src="{{ asset('storage/'.$related->gambar) }}"
                                         alt="{{ $related->judul }}"
                                         class="w-16 h-14 object-cover shrink-0 border border-outline-variant">
                                @else
                                    <div class="w-16 h-14 bg-surface-container flex items-center justify-center shrink-0 border border-outline-variant">
                                        <span class="material-symbols-outlined text-[20px] text-outline-variant">article</span>
                                    </div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <span class="font-label text-label-sm text-secondary uppercase tracking-wider block mb-1">{{ $related->created_at->format('d M Y') }}</span>
                                    <h4 class="font-title text-title-md text-primary leading-snug group-hover:text-primary-container transition-colors line-clamp-2">{{ $related->judul }}</h4>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Info Box --}}
            <div class="border border-outline-variant bg-surface-container-lowest p-5 space-y-4">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-primary">info</span>
                    <span class="font-label text-label-sm uppercase tracking-widest text-primary font-bold">Info Basecamp</span>
                </div>
                <p class="font-body text-body-md text-on-surface-variant leading-relaxed">
                    Butuh panduan lebih lanjut atau ingin menyewa perlengkapan untuk ekspedisi Anda?
                </p>
                <a href="{{ route('catalog.index') }}"
                   class="block w-full text-center bg-primary-container text-on-primary px-4 py-3 font-label text-label-md uppercase tracking-wider hover:bg-primary transition-colors">
                    Lihat Katalog Alat
                </a>
            </div>
        </aside>
    </div>
</section>

@endsection
