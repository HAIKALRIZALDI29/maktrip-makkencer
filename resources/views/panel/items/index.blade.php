@extends('layouts.panel')

@section('title', 'Kelola Alat & Glamping')
@section('page-label', 'Kelola Alat & Glamping')

@section('content')

<div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:24px; gap:16px; flex-wrap:wrap;">
    <div>
        <div style="font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#6D7F63; margin-bottom:4px;">
            <span style="display:inline-block; width:6px; height:6px; background:#4B6043; margin-right:8px; vertical-align:middle;"></span>
            Inventaris
        </div>
        <h1 class="font-editorial" style="font-size:28px; font-weight:500; color:#263322; margin:0;">
            Alat Camping &amp; Kamar Glamping
        </h1>
    </div>
    <a href="{{ route('panel.items.create') }}" class="btn-primary">
        <span class="material-symbols-outlined" style="font-size:16px;">add</span>
        Tambah Item
    </a>
</div>

<div style="background:#FFFFFF; border:1px solid #D6D5CE;">
    <div style="padding:14px 20px; border-bottom:1px solid #D6D5CE; display:flex; align-items:center; justify-content:space-between;">
        <span style="font-size:12px; color:#6D7F63;">{{ $items->total() }} item ditemukan</span>
    </div>
    <div style="overflow-x:auto;">
        <table class="panel-table">
            <thead>
                <tr>
                    <th style="width:60px;">Gambar</th>
                    <th>Nama Item</th>
                    <th>Kategori</th>
                    <th>Jenis</th>
                    <th style="text-align:center;">Stok</th>
                    <th style="text-align:right;">Tarif / Hari</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td>
                        @if($item->gambar)
                            <img src="{{ Storage::url($item->gambar) }}" alt="{{ $item->nama }}"
                                 style="width:48px; height:48px; object-fit:cover; border:1px solid #D6D5CE; display:block;">
                        @else
                            <div style="width:48px; height:48px; background:#EFECE4; border:1px solid #D6D5CE; display:flex; align-items:center; justify-content:center;">
                                <span class="material-symbols-outlined" style="font-size:20px; color:#D6D5CE;">image</span>
                            </div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight:600; color:#263322; font-size:13px;">{{ $item->nama }}</div>
                        <div style="font-size:11px; color:#6D7F63; margin-top:2px;">{{ Str::limit($item->deskripsi, 60) }}</div>
                    </td>
                    <td style="font-size:12px; color:#5A6356;">{{ $item->kategori }}</td>
                    <td>
                        <span class="badge" style="{{ $item->jenis === 'glamping' ? 'background:#ffddb5;color:#2a1800;border-color:#705531;' : 'background:#d5e9c7;color:#263322;border-color:#6D7F63;' }}">
                            {{ ucfirst($item->jenis) }}
                        </span>
                    </td>
                    <td style="text-align:center; font-weight:600; color:#263322;">{{ $item->stok_total }}</td>
                    <td style="text-align:right; font-weight:600; color:#263322; white-space:nowrap;">
                        Rp {{ number_format($item->tarif_harian, 0, ',', '.') }}
                    </td>
                    <td style="text-align:center; white-space:nowrap;">
                        <a href="{{ route('panel.items.edit', $item) }}" class="btn-secondary" style="padding:5px 12px; font-size:10px;">
                            <span class="material-symbols-outlined" style="font-size:14px;">edit</span>
                            Edit
                        </a>
                        <form method="POST" action="{{ route('panel.items.destroy', $item) }}" style="display:inline-block; margin-left:6px;"
                              onsubmit="return confirm('Hapus item ini?')">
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
                    <td colspan="7" style="text-align:center; padding:48px; color:#6D7F63;">
                        Belum ada item. <a href="{{ route('panel.items.create') }}" style="color:#4B6043; font-weight:600;">Tambah sekarang →</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($items->hasPages())
    <div style="padding:16px 20px; border-top:1px solid #D6D5CE;">
        {{ $items->links() }}
    </div>
    @endif
</div>

@endsection
