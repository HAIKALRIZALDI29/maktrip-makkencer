@extends('layouts.panel')

@section('title', 'Edit Akun')
@section('page-label', 'Edit Akun Pengguna')

@section('content')

<div style="margin-bottom:20px;">
    <a href="{{ route('panel.users.index') }}" style="display:inline-flex; align-items:center; gap:6px; font-size:11px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#6D7F63; text-decoration:none;">
        <span class="material-symbols-outlined" style="font-size:16px;">arrow_back</span>
        Kembali ke Manajemen Akun
    </a>
</div>

<div style="margin-bottom:24px;">
    <div style="font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#6D7F63; margin-bottom:4px;">Administrasi Pengguna</div>
    <h1 class="font-editorial" style="font-size:28px; font-weight:500; color:#263322; margin:0;">
        Edit Akun: {{ $user->name }}
    </h1>
</div>

<form method="POST" action="{{ route('panel.users.update', $user) }}">
    @csrf
    @method('PUT')

    <div class="grid-2-1">

        {{-- Left Column --}}
        <div>
            <div class="panel-card" style="margin-bottom:20px;">
                <div style="font-size:11px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#6D7F63; margin-bottom:16px; padding-bottom:12px; border-bottom:1px solid #D6D5CE;">
                    Identitas Akun
                </div>

                <div style="margin-bottom:16px;">
                    <label class="form-label" for="name">Nama Lengkap <span style="color:#ba1a1a;">*</span></label>
                    <input type="text" id="name" name="name" class="form-input" value="{{ old('name', $user->name) }}" required>
                    @error('name')<div style="color:#ba1a1a; font-size:11px; margin-top:4px;">{{ $message }}</div>@enderror
                </div>

                <div class="grid-2col">
                    <div>
                        <label class="form-label" for="email">Alamat Email <span style="color:#ba1a1a;">*</span></label>
                        <input type="email" id="email" name="email" class="form-input" value="{{ old('email', $user->email) }}" required>
                        @error('email')<div style="color:#ba1a1a; font-size:11px; margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="form-label" for="phone">Nomor Telepon / WhatsApp</label>
                        <input type="text" id="phone" name="phone" class="form-input" value="{{ old('phone', $user->phone) }}">
                        @error('phone')<div style="color:#ba1a1a; font-size:11px; margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="panel-card">
                <div style="font-size:11px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#6D7F63; margin-bottom:6px;">
                    Reset Password (Opsional)
                </div>
                <div style="font-size:12px; color:#5A6356; margin-bottom:16px; padding-bottom:12px; border-bottom:1px solid #D6D5CE;">
                    Biarkan kosong jika tidak ingin mengganti password akun ini.
                </div>

                <div class="grid-2col">
                    <div>
                        <label class="form-label" for="password">Password Baru</label>
                        <input type="password" id="password" name="password" class="form-input" placeholder="Minimal 8 karakter">
                        @error('password')<div style="color:#ba1a1a; font-size:11px; margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="form-label" for="password_confirmation">Konfirmasi Password Baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" placeholder="Ulangi password baru">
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

                <div style="margin-bottom:16px;">
                    <label class="form-label" for="role">Role Akun <span style="color:#ba1a1a;">*</span></label>
                    <select id="role" name="role" class="form-select" required>
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin (Akses Penuh)</option>
                        <option value="staff" {{ old('role', $user->role) === 'staff' ? 'selected' : '' }}>Staff (Operasional Panel)</option>
                        <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>User (Penyewa / Pendaki)</option>
                    </select>
                    @if($user->id === Auth::id())
                        <div style="font-size:11px; color:#6D7F63; margin-top:6px;">
                            Anda sedang login menggunakan akun ini (role harus tetap Admin).
                        </div>
                    @endif
                    @error('role')<div style="color:#ba1a1a; font-size:11px; margin-top:4px;">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn-primary" style="width:100%; justify-content:center; padding:12px;">
                    <span class="material-symbols-outlined" style="font-size:16px;">save</span>
                    Simpan Perubahan
                </button>

                <a href="{{ route('panel.users.index') }}" class="btn-secondary" style="width:100%; justify-content:center; padding:12px; margin-top:10px;">
                    Batal
                </a>
            </div>
        </div>

    </div>
</form>

@if($user->id !== Auth::id())
<div class="panel-card" style="margin-top:24px; border-color:#ba1a1a; background:#FAF9F4; display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap;">
    <div>
        <div style="font-size:11px; font-weight:700; letter-spacing:0.08em; text-transform:uppercase; color:#93000a; margin-bottom:4px;">
            Hapus Akun
        </div>
        <div style="font-size:13px; color:#5A6356;">
            Menghapus akun <strong>{{ $user->name }}</strong> akan menghapus akses login secara permanen.
        </div>
    </div>
    <form method="POST" action="{{ route('panel.users.destroy', $user) }}"
          onsubmit="return confirm('Hapus akun {{ $user->name }} secara permanen?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-danger">
            <span class="material-symbols-outlined" style="font-size:16px;">delete_forever</span>
            Hapus Akun Ini
        </button>
    </form>
</div>
@endif

@endsection
