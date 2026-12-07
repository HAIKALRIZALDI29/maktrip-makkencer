@extends('layouts.panel')

@section('title', 'Catatan Tindakan Staff')
@section('page-label', 'Audit Log Tindakan Staff & Admin')

@section('content')

{{-- Header --}}
<div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:24px; gap:16px; flex-wrap:wrap; padding-bottom:20px; border-bottom:1px solid #D6D5CE;">
    <div>
        <div style="font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#6D7F63; margin-bottom:4px;">
            <span style="display:inline-block; width:6px; height:6px; background:#4B6043; margin-right:8px; vertical-align:middle;"></span>
            Audit Trail Sistem
        </div>
        <h1 class="font-editorial" style="font-size:28px; font-weight:500; color:#263322; margin:0;">
            Catatan Tindakan Staff &amp; Admin
        </h1>
    </div>
    <div style="font-size:11px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#6D7F63; background:#EFECE4; padding:8px 14px; border:1px solid #D6D5CE;">
        Total {{ $logs->total() }} Log Tercatat
    </div>
</div>

{{-- Filter Bar --}}
<div style="background:#FFFFFF; border:1px solid #D6D5CE; padding:16px 20px; margin-bottom:20px;">
    <form method="GET" action="{{ route('panel.logs.index') }}" style="display:grid; grid-template-columns:1fr 1fr 2fr auto; gap:12px; align-items:end;" class="log-filter-grid">
        <div>
            <label class="form-label" for="user_id">Pelaku</label>
            <select id="user_id" name="user_id" class="form-select">
                <option value="">Semua Staff &amp; Admin</option>
                @foreach($actors as $actor)
                    <option value="{{ $actor->id }}" {{ (string) $userId === (string) $actor->id ? 'selected' : '' }}>
                        {{ $actor->name }} ({{ ucfirst($actor->role) }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="form-label" for="aksi">Jenis Aksi</label>
            <select id="aksi" name="aksi" class="form-select">
                <option value="">Semua Aksi</option>
                @foreach($actions as $act)
                    <option value="{{ $act }}" {{ $aksi === $act ? 'selected' : '' }}>
                        {{ strtoupper(str_replace('_', ' ', $act)) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="form-label" for="search">Cari Deskripsi / Aksi</label>
            <input type="text" id="search" name="search" class="form-input" value="{{ $search }}" placeholder="Kata kunci aktivitas...">
        </div>

        <div style="display:flex; gap:8px;">
            <button type="submit" class="btn-primary" style="height:41px;">
                <span class="material-symbols-outlined" style="font-size:16px;">filter_list</span>
                Filter
            </button>
            @if($userId || $aksi || $search)
                <a href="{{ route('panel.logs.index') }}" class="btn-secondary" style="height:41px;">Reset</a>
            @endif
        </div>
    </form>
</div>

{{-- Logs Table --}}
<div style="background:#FFFFFF; border:1px solid #D6D5CE;">
    <div style="overflow-x:auto;">
        <table class="panel-table">
            <thead>
                <tr>
                    <th style="width:170px;">Waktu</th>
                    <th style="width:200px;">Pelaku</th>
                    <th style="width:190px;">Aksi</th>
                    <th>Deskripsi Perubahan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td style="white-space:nowrap; font-size:12px;">
                        <div style="font-weight:600; color:#263322;">{{ $log->created_at->format('d M Y, H:i:s') }}</div>
                        <div style="font-size:11px; color:#6D7F63;">{{ $log->created_at->diffForHumans() }}</div>
                    </td>
                    <td>
                        @if($log->user)
                            <div style="font-weight:600; color:#263322; font-size:13px;">{{ $log->user->name }}</div>
                            <span class="badge badge-{{ $log->user->role }}" style="margin-top:3px; font-size:9px;">
                                {{ strtoupper($log->user->role) }}
                            </span>
                        @else
                            <span style="color:#6D7F63; font-size:12px;">User #{{ $log->user_id }}</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge" style="background:#EFECE4; color:#263322; border-color:#D6D5CE;">
                            {{ strtoupper(str_replace('_', ' ', $log->aksi)) }}
                        </span>
                    </td>
                    <td style="font-size:13px; color:#263322; line-height:1.5;">
                        {{ $log->deskripsi }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center; padding:48px; color:#6D7F63;">
                        Belum ada catatan tindakan staff yang terekam.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($logs->hasPages())
    <div style="padding:16px 20px; border-top:1px solid #D6D5CE;">
        {{ $logs->links() }}
    </div>
    @endif
</div>

<style>
@media (max-width: 900px) {
    .log-filter-grid { grid-template-columns: 1fr !important; }
}
</style>

@endsection
