@extends('layouts.panel')

@section('title', $title)
@section('page-label', $title)

@section('content')

<div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:32px; padding-bottom:20px; border-bottom:1px solid #D6D5CE;">
    <div>
        <div style="font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#6D7F63; margin-bottom:4px;">
            <span style="display:inline-block; width:6px; height:6px; background:#4B6043; margin-right:8px; vertical-align:middle;"></span>
            Fitur Mendatang
        </div>
        <h1 class="font-editorial" style="font-size:28px; font-weight:500; color:#263322; margin:0;">
            {{ $title }}
        </h1>
    </div>
</div>

<div style="max-width:580px; background:#FFFFFF; border:1px solid #D6D5CE; padding:48px 40px; text-align:center; margin:0 auto;">
    <div style="margin-bottom:20px;">
        <span class="material-symbols-outlined" style="font-size:48px; color:#D6D5CE; display:block;">construction</span>
    </div>
    <div style="font-family:'Playfair Display',serif; font-size:22px; font-weight:600; color:#263322; margin-bottom:12px; line-height:1.3;">
        Fitur Tahap 2
    </div>
    <p style="font-size:14px; color:#5A6356; line-height:1.8; margin-bottom:28px;">
        Halaman <strong>{{ $title }}</strong> sedang dalam pengembangan dan akan tersedia pada Tahap 2 proyek ini.
        Tim pengembang sedang mempersiapkan fitur ini dengan standar sistem yang sesuai.
    </p>
    <div style="background:#EFECE4; border:1px solid #D6D5CE; padding:12px 20px; display:inline-block;">
        <span style="font-size:10px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#6D7F63;">Status: Dalam Perencanaan — Tahap 2</span>
    </div>
    <div style="margin-top:28px;">
        <a href="{{ route('panel.dashboard') }}" class="btn-secondary">
            <span class="material-symbols-outlined" style="font-size:16px;">arrow_back</span>
            Kembali ke Dashboard
        </a>
    </div>
</div>

@endsection
