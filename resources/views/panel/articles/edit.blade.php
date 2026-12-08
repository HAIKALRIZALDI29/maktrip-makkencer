@extends('layouts.panel')

@section('title', 'Edit Artikel')
@section('page-label', 'Edit Artikel')

@section('content')

<div style="margin-bottom:20px;">
    <a href="{{ route('panel.articles.index') }}" style="display:inline-flex; align-items:center; gap:6px; font-size:11px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#6D7F63; text-decoration:none;">
        <span class="material-symbols-outlined" style="font-size:16px;">arrow_back</span>
        Kembali ke Daftar Artikel
    </a>
</div>

<div style="margin-bottom:24px;">
    <div style="font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#6D7F63; margin-bottom:4px;">Konten Editorial</div>
    <h1 class="font-editorial" style="font-size:28px; font-weight:500; color:#263322; margin:0; max-width:700px;">
        Edit: {{ Str::limit($article->judul, 60) }}
    </h1>
</div>

<form method="POST" action="{{ route('panel.articles.update', $article) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div style="display:grid; grid-template-columns:2fr 1fr; gap:24px; align-items:start;">

        {{-- Left Column --}}
        <div>
            <div class="panel-card" style="margin-bottom:20px;">
                <div style="font-size:11px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#6D7F63; margin-bottom:16px; padding-bottom:12px; border-bottom:1px solid #D6D5CE;">Konten Artikel</div>

                <div style="margin-bottom:16px;">
                    <label class="form-label" for="judul">Judul Artikel <span style="color:#ba1a1a;">*</span></label>
                    <input type="text" id="judul" name="judul" class="form-input" value="{{ old('judul', $article->judul) }}" required>
                    @error('judul')<div style="color:#ba1a1a; font-size:11px; margin-top:4px;">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label class="form-label" for="konten">Konten <span style="color:#ba1a1a;">*</span></label>
                    <textarea id="konten" name="konten" class="form-textarea" style="min-height:300px;" required>{{ old('konten', $article->konten) }}</textarea>
                    @error('konten')<div style="color:#ba1a1a; font-size:11px; margin-top:4px;">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- Right Column --}}
        <div>
            <div class="panel-card" style="margin-bottom:20px;">
                <div style="font-size:11px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#6D7F63; margin-bottom:16px; padding-bottom:12px; border-bottom:1px solid #D6D5CE;">Gambar Cover</div>

                <div style="margin-bottom:14px;">
                    <div style="font-size:11px; color:#6D7F63; margin-bottom:6px; text-transform:uppercase; letter-spacing:0.06em;">
                        {{ $article->gambar ? 'Gambar Saat Ini' : 'Placeholder Default' }}
                    </div>
                    <img src="{{ $article->gambar_url }}" alt="{{ $article->judul }}"
                         style="width:100%; max-height:120px; {{ $article->gambar ? 'object-fit:cover;' : 'object-fit:contain; padding:14px; background:#EFECE4; opacity:0.6;' }} border:1px solid #D6D5CE; display:block;">
                </div>

                <label class="form-label" for="gambar">Ganti Gambar (opsional, JPG/PNG, maks. 2MB)</label>
                <input type="file" id="gambar" name="gambar" accept="image/*"
                       style="width:100%; border:1px solid #D6D5CE; padding:10px; font-size:13px; background:#FFFFFF; border-radius:0; cursor:pointer;">
                @error('gambar')<div style="color:#ba1a1a; font-size:11px; margin-top:4px;">{{ $message }}</div>@enderror
            </div>

            <div class="panel-card">
                <div style="font-size:11px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#6D7F63; margin-bottom:16px; padding-bottom:12px; border-bottom:1px solid #D6D5CE;">Informasi</div>

                <div style="background:#EFECE4; border:1px solid #D6D5CE; padding:12px; margin-bottom:16px;">
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                        <div>
                            <div style="font-size:10px; color:#6D7F63; margin-bottom:2px; text-transform:uppercase; letter-spacing:0.06em;">Penulis</div>
                            <div style="font-weight:600; color:#263322; font-size:12px;">{{ $article->author?->name ?? '—' }}</div>
                        </div>
                        <div>
                            <div style="font-size:10px; color:#6D7F63; margin-bottom:2px; text-transform:uppercase; letter-spacing:0.06em;">Dibuat</div>
                            <div style="font-weight:600; color:#263322; font-size:12px;">{{ $article->created_at->format('d M Y') }}</div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-primary" style="width:100%; justify-content:center; padding:12px;">
                    <span class="material-symbols-outlined" style="font-size:16px;">save</span>
                    Simpan Perubahan
                </button>

                <a href="{{ route('panel.articles.index') }}" class="btn-secondary" style="width:100%; justify-content:center; padding:12px; margin-top:10px;">
                    Batal
                </a>
            </div>
        </div>

    </div>
</form>

<div class="panel-card" style="margin-top:24px; border-color:#ba1a1a; background:#FAF9F4; display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap;">
    <div>
        <div style="font-size:11px; font-weight:700; letter-spacing:0.08em; text-transform:uppercase; color:#93000a; margin-bottom:4px;">Hapus Artikel</div>
        <div style="font-size:13px; color:#5A6356;">Menghapus artikel ini secara permanen.</div>
    </div>
    <form method="POST" action="{{ route('panel.articles.destroy', $article) }}"
          onsubmit="return confirm('Hapus artikel ini secara permanen?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn-danger">
            <span class="material-symbols-outlined" style="font-size:14px;">delete_forever</span>
            Hapus Artikel Ini
        </button>
    </form>
</div>

@endsection
