@extends('layouts.panel')

@section('title', 'Manajemen Akun')
@section('page-label', 'Manajemen Akun Admin, Staff & User')

@section('content')

<div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:24px; gap:16px; flex-wrap:wrap; padding-bottom:20px; border-bottom:1px solid #D6D5CE;">
    <div>
        <div style="font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#6D7F63; margin-bottom:4px;">
            <span style="display:inline-block; width:6px; height:6px; background:#4B6043; margin-right:8px; vertical-align:middle;"></span>
            Administrasi Pengguna
        </div>
        <h1 class="font-editorial" style="font-size:28px; font-weight:500; color:#263322; margin:0;">
            Manajemen Akun
        </h1>
    </div>

    <a href="{{ route('panel.users.create') }}" class="btn-primary">
        <span class="material-symbols-outlined" style="font-size:16px;">person_add</span>
        Tambah Akun
    </a>
</div>

{{-- Filter Tabs & Search --}}
<div style="display:flex; align-items:flex-end; justify-content:space-between; gap:16px; flex-wrap:wrap; margin-bottom:20px;">
    <div class="filter-tabs">
        <a href="{{ route('panel.users.index', array_filter(['search' => $search])) }}" class="filter-tab {{ !$role ? 'active' : '' }}">
            Semua ({{ $counts['all'] }})
        </a>
        <a href="{{ route('panel.users.index', array_filter(['role' => 'admin', 'search' => $search])) }}" class="filter-tab {{ $role === 'admin' ? 'active' : '' }}">
            Admin ({{ $counts['admin'] }})
        </a>
        <a href="{{ route('panel.users.index', array_filter(['role' => 'staff', 'search' => $search])) }}" class="filter-tab {{ $role === 'staff' ? 'active' : '' }}">
            Staff ({{ $counts['staff'] }})
        </a>
        <a href="{{ route('panel.users.index', array_filter(['role' => 'user', 'search' => $search])) }}" class="filter-tab {{ $role === 'user' ? 'active' : '' }}">
            User ({{ $counts['user'] }})
        </a>
    </div>

    <form method="GET" action="{{ route('panel.users.index') }}" style="display:flex; gap:8px; align-items:center;">
        @if($role)
            <input type="hidden" name="role" value="{{ $role }}">
        @endif
        <input type="text" name="search" class="form-input" style="width:240px; padding:8px 12px;" value="{{ $search }}" placeholder="Cari nama atau email...">
        <button type="submit" class="btn-secondary" style="padding:8px 14px;">
            <span class="material-symbols-outlined" style="font-size:16px;">search</span>
            Cari
        </button>
        @if($search || $role)
            <a href="{{ route('panel.users.index') }}" class="btn-secondary" style="padding:8px 14px; border-color:#D6D5CE; color:#5A6356;">Reset</a>
        @endif
    </form>
</div>

<div style="background:#FFFFFF; border:1px solid #D6D5CE;">
    <div style="padding:14px 20px; border-bottom:1px solid #D6D5CE;">
        <span style="font-size:12px; color:#6D7F63;">{{ $users->total() }} akun terdaftar</span>
    </div>

    <div style="overflow-x:auto;">
        <table class="panel-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th style="text-align:center;">Role</th>
                    <th>Terdaftar</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div style="font-weight:600; color:#263322; font-size:13px;">
                            {{ $user->name }}
                            @if($user->id === Auth::id())
                                <span style="font-size:10px; font-weight:600; color:#4B6043; background:#d5e9c7; padding:1px 6px; margin-left:6px; text-transform:uppercase; letter-spacing:0.06em;">Anda</span>
                            @endif
                        </div>
                    </td>
                    <td style="font-size:13px; color:#263322;">{{ $user->email }}</td>
                    <td style="font-size:12px; color:#5A6356;">{{ $user->phone ?: '—' }}</td>
                    <td style="text-align:center;">
                        <span class="badge badge-{{ $user->role }}">{{ strtoupper($user->role) }}</span>
                    </td>
                    <td style="font-size:12px; color:#5A6356; white-space:nowrap;">
                        {{ $user->created_at?->format('d M Y') ?? '—' }}
                    </td>
                    <td style="text-align:center; white-space:nowrap;">
                        <a href="{{ route('panel.users.edit', $user) }}" class="btn-secondary" style="padding:5px 12px; font-size:10px;">
                            <span class="material-symbols-outlined" style="font-size:14px;">edit</span>
                            Edit
                        </a>

                        @if($user->id !== Auth::id())
                            <form method="POST" action="{{ route('panel.users.destroy', $user) }}" style="display:inline-block; margin-left:6px;"
                                  onsubmit="return confirm('Hapus akun {{ $user->name }} secara permanen?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger" style="padding:5px 12px; font-size:10px;">
                                    <span class="material-symbols-outlined" style="font-size:14px;">delete</span>
                                    Hapus
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding:48px; color:#6D7F63;">
                        Belum ada akun yang sesuai dengan filter.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div style="padding:16px 20px; border-top:1px solid #D6D5CE;">
        {{ $users->links() }}
    </div>
    @endif
</div>

@endsection
