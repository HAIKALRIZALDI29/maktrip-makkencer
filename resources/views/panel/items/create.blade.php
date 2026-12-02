@extends('layouts.panel')

@section('title', 'Tambah Item')
@section('page-label', 'Tambah Item Baru')

@section('content')

<div style="margin-bottom:20px;">
    <a href="{{ route('panel.items.index') }}" style="display:inline-flex; align-items:center; gap:6px; font-size:11px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#6D7F63; text-decoration:none;">
        <span class="material-symbols-outlined" style="font-size:16px;">arrow_back</span>
        Kembali ke Daftar Item
    </a>
</div>

<div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:24px;">
    <div>
        <div style="font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#6D7F63; margin-bottom:4px;">Inventaris</div>
        <h1 class="font-editorial" style="font-size:28px; font-weight:500; color:#263322; margin:0;">Tambah Item Baru</h1>
    </div>
</div>

<form method="POST" action="{{ route('panel.items.store') }}" enctype="multipart/form-data">
    @csrf

    <div style="display:grid; grid-template-columns:2fr 1fr; gap:24px; align-items:start;">

        {{-- Left Column --}}
        <div>
            {{-- Main Info --}}
            <div class="panel-card" style="margin-bottom:20px;">
                <div style="font-size:11px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#6D7F63; margin-bottom:16px; padding-bottom:12px; border-bottom:1px solid #D6D5CE;">Informasi Utama</div>

                <div style="margin-bottom:16px;">
                    <label class="form-label" for="nama">Nama Item <span style="color:#ba1a1a;">*</span></label>
                    <input type="text" id="nama" name="nama" class="form-input" value="{{ old('nama') }}" placeholder="mis. Tenda Dome 4P Alpine" required>
                    @error('nama')<div style="color:#ba1a1a; font-size:11px; margin-top:4px;">{{ $message }}</div>@enderror
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px;">
                    <div>
                        <label class="form-label" for="kategori">Kategori <span style="color:#ba1a1a;">*</span></label>
                        <input type="text" id="kategori" name="kategori" class="form-input" value="{{ old('kategori') }}" placeholder="mis. Tenda, Carrier, Kompor..." required>
                        @error('kategori')<div style="color:#ba1a1a; font-size:11px; margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="form-label" for="jenis">Jenis <span style="color:#ba1a1a;">*</span></label>
                        <select id="jenis" name="jenis" class="form-select" required>
                            <option value="">— Pilih Jenis —</option>
                            <option value="alat" {{ old('jenis') === 'alat' ? 'selected' : '' }}>Alat Camping</option>
                            <option value="glamping" {{ old('jenis') === 'glamping' ? 'selected' : '' }}>Kamar Glamping</option>
                        </select>
                        @error('jenis')<div style="color:#ba1a1a; font-size:11px; margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div>
                    <label class="form-label" for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" class="form-textarea" placeholder="Deskripsi singkat item, spesifikasi teknis, dsb.">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')<div style="color:#ba1a1a; font-size:11px; margin-top:4px;">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Gambar --}}
            <div class="panel-card">
                <div style="font-size:11px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#6D7F63; margin-bottom:16px; padding-bottom:12px; border-bottom:1px solid #D6D5CE;">Gambar Item</div>
                <label class="form-label" for="gambar">Upload Gambar (JPG/PNG, maks. 2MB)</label>
                <input type="file" id="gambar" name="gambar" accept="image/*"
                       style="width:100%; border:1px solid #D6D5CE; padding:10px; font-size:13px; background:#FFFFFF; border-radius:0; cursor:pointer;">
                @error('gambar')<div style="color:#ba1a1a; font-size:11px; margin-top:4px;">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Right Column --}}
        <div>
            <div class="panel-card">
                <div style="font-size:11px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#6D7F63; margin-bottom:16px; padding-bottom:12px; border-bottom:1px solid #D6D5CE;">Stok &amp; Tarif</div>

                <div style="margin-bottom:16px;">
                    <label class="form-label" for="stok_total">Stok Total (unit) <span style="color:#ba1a1a;">*</span></label>
                    <input type="number" id="stok_total" name="stok_total" class="form-input" value="{{ old('stok_total', 0) }}" min="0" required>
                    @error('stok_total')<div style="color:#ba1a1a; font-size:11px; margin-top:4px;">{{ $message }}</div>@enderror
                </div>

                <div style="margin-bottom:24px;">
                    <label class="form-label" for="tarif_harian">Tarif Harian (Rp) <span style="color:#ba1a1a;">*</span></label>
                    <input type="number" id="tarif_harian" name="tarif_harian" class="form-input" value="{{ old('tarif_harian', 0) }}" min="0" required>
                    @error('tarif_harian')<div style="color:#ba1a1a; font-size:11px; margin-top:4px;">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn-primary" style="width:100%; justify-content:center; padding:12px;">
                    <span class="material-symbols-outlined" style="font-size:16px;">save</span>
                    Simpan Item
                </button>

                <a href="{{ route('panel.items.index') }}" class="btn-secondary" style="width:100%; justify-content:center; padding:12px; margin-top:10px;">
                    Batal
                </a>
            </div>
        </div>

    </div>
</form>

@endsection
