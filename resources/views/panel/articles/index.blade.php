@extends('layouts.panel')

@section('title', 'Kelola Artikel')
@section('page-label', 'Kelola Artikel')

@section('content')

<div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:24px; gap:16px; flex-wrap:wrap;">
    <div>
        <div style="font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#6D7F63; margin-bottom:4px;">
            <span style="display:inline-block; width:6px; height:6px; background:#4B6043; margin-right:8px; vertical-align:middle;"></span>
            Konten Editorial
        </div>
        <h1 class="font-editorial" style="font-size:28px; font-weight:500; color:#263322; margin:0;">Kelola Artikel</h1>
    </div>
    <a href="{{ route('panel.articles.create') }}" class="btn-primary">
        <span class="material-symbols-outlined" style="font-size:16px;">add</span>
        Tulis Artikel
    </a>
</div>

<div style="background:#FFFFFF; border:1px solid #D6D5CE;">
    <div style="padding:14px 20px; border-bottom:1px solid #D6D5CE;">
        <span style="font-size:12px; color:#6D7F63;">{{ $articles->total() }} artikel ditemukan</span>
    </div>
    <div style="overflow-x:auto;">
        <table class="panel-table">
            <thead>
                <tr>
                    <th style="width:70px;">Gambar</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Tanggal</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($articles as $article)
                <tr>
                    <td>
                        @if($article->gambar)
                            <img src="{{ Storage::url($article->gambar) }}" alt="{{ $article->judul }}"
                                 style="width:56px; height:40px; object-fit:cover; border:1px solid #D6D5CE; display:block;">
                        @else
                            <div style="width:56px; height:40px; background:#EFECE4; border:1px solid #D6D5CE; display:flex; align-items:center; justify-content:center;">
                                <span class="material-symbols-outlined" style="font-size:18px; color:#D6D5CE;">image</span>
                            </div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight:600; color:#263322; font-size:13px; margin-bottom:2px;">{{ $article->judul }}</div>
                        <div style="font-size:11px; color:#6D7F63; letter-spacing:0.04em;">{{ $article->slug }}</div>
                    </td>
                    <td style="font-size:12px; color:#5A6356;">{{ $article->author?->name ?? '—' }}</td>
                    <td style="font-size:12px; color:#5A6356; white-space:nowrap;">
                        {{ $article->created_at->format('d M Y') }}
                    </td>
                    <td style="text-align:center; white-space:nowrap;">
                        <a href="{{ route('panel.articles.edit', $article) }}" class="btn-secondary" style="padding:5px 12px; font-size:10px;">
                            <span class="material-symbols-outlined" style="font-size:14px;">edit</span>
                            Edit
                        </a>
                        <form method="POST" action="{{ route('panel.articles.destroy', $article) }}" style="display:inline-block; margin-left:6px;"
                              onsubmit="return confirm('Hapus artikel ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-danger" style="padding:5px 12px; font-size:10px;">
                                <span class="material-symbols-outlined" style="font-size:14px;">delete</span>
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center; padding:48px; color:#6D7F63;">
                        Belum ada artikel. <a href="{{ route('panel.articles.create') }}" style="color:#4B6043; font-weight:600;">Tulis sekarang →</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($articles->hasPages())
    <div style="padding:16px 20px; border-top:1px solid #D6D5CE;">
        {{ $articles->links() }}
    </div>
    @endif
</div>

@endsection
