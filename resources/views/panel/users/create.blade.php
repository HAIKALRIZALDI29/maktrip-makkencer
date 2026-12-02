@extends('layouts.panel')

@section('title', 'Tambah Akun')
@section('page-label', 'Tambah Akun Pengguna')

@section('content')

<div style="margin-bottom:20px;">
    <a href="{{ route('panel.users.index') }}" style="display:inline-flex; align-items:center; gap:6px; font-size:11px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#6D7F63; text-decoration:none;">
        <span class="material-symbols-outlined" style="font-size:16px;">arrow_back</span>
        Kembali ke Manajemen Akun
    </a>
</div>

<div style="margin-bottom:24px;">
    <div style="font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#6D7F63; margin-bottom:4px;">Administrasi Pengguna</div>
    <h1 class="font-editorial" style="font-size:28px; font-weight:500; color:#263322; margin:0;">Tambah Akun Baru</h1>
</div>

<form method="POST" action="{{ route('panel.users.store') }}">
    @csrf

    <div class="grid-2-1">

        {{-- Left Column --}}
        <div>
            <div class="panel-card" style="margin-bottom:20px;">
                <div style="font-size:11px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#6D7F63; margin-bottom:16px; padding-bottom:12px; border-bottom:1px solid #D6D5CE;">
                    Identitas Akun
                </div>

                <div style="margin-bottom:16px;">
                    <label class="form-label" for="name">Nama Lengkap <span style="color:#ba1a1a;">*</span></label>
                    <input type="text" id="name" name="name" class="form-input" value="{{ old('name') }}" placeholder="Nama lengkap pengguna..." required>
                    @error('name')<div style="color:#ba1a1a; font-size:11px; margin-top:4px;">{{ $message }}</div>@enderror
                </div>

                <div class="grid-2col" style="margin-bottom:16px;">
                    <div>
                        <label class="form-label" for="email">Alamat Email <span style="color:#ba1a1a;">*</span></label>
                        <input type="email" id="email" name="email" class="form-input" value="{{ old('email') }}" placeholder="email@domain.id" required>
                        @error('email')<div style="color:#ba1a1a; font-size:11px; margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="form-label" for="phone">Nomor Telepon / WhatsApp</label>
                        <input type="text" id="phone" name="phone" class="form-input" value="{{ old('phone') }}" placeholder="0812...">
                        @error('phone')<div style="color:#ba1a1a; font-size:11px; margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="grid-2col">
                    <div>
                        <label class="form-label" for="password">Password <span style="color:#ba1a1a;">*</span></label>
                        <input type="password" id="password" name="password" class="form-input" placeholder="Minimal 8 karakter" required>
                        @error('password')<div style="color:#ba1a1a; font-size:11px; margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="form-label" for="password_confirmation">Konfirmasi Password <span style="color:#ba1a1a;">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" placeholder="Ulangi password" required>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column --}}
        <div>
            <div class="panel-card">
                <div style="font-size:11px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#6D7F63; margin-bottom:16px; padding-bottom:12px; border-bottom:1px solid #D6D5CE;">
                    Hak Akses &amp; Simpan
                </div>

                <div style="margin-bottom:20px;">
                    <label class="form-label" for="role">Role Akun <span style="color:#ba1a1a;">*</span></label>
                    <select id="role" name="role" class="form-select" required>
                        <option value="">— Pilih Role —</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin (Akses Penuh)</option>
                        <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>Staff (Operasional Panel)</option>
                        <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>User (Penyewa / Pendaki)</option>
                    </select>
                    @error('role')<div style="color:#ba1a1a; font-size:11px; margin-top:4px;">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn-primary" style="width:100%; justify-content:center; padding:12px;">
                    <span class="material-symbols-outlined" style="font-size:16px;">save</span>
                    Simpan Akun
                </button>

                <a href="{{ route('panel.users.index') }}" class="btn-secondary" style="width:100%; justify-content:center; padding:12px; margin-top:10px;">
                    Batal
                </a>
            </div>
        </div>

    </div>
</form>

@endsection
