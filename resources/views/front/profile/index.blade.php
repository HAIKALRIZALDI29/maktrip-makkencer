@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')

{{-- ═══ TOP UTILITY STRIP ═══ --}}
<div class="w-full border-b border-outline-variant bg-surface-container-low px-6 md:px-12 py-2.5">
    <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-3 text-on-surface-variant">
        <div class="flex items-center gap-2">
            <span class="w-1.5 h-1.5 bg-primary"></span>
            <span class="font-label text-label-sm uppercase tracking-widest text-primary font-bold">Portal Pendaki &amp; Manifest Pribadi</span>
            <span class="text-outline-variant">/</span>
            <span class="font-label text-label-sm uppercase tracking-widest text-secondary">Pos Operasional: Kaliurang &amp; Selo</span>
        </div>
        <div class="flex items-center gap-4 font-label text-label-sm text-on-surface-variant">
            <span class="inline-flex items-center gap-1 text-primary">
                <span class="material-symbols-outlined text-[13px]">shield</span>
                Terkoneksi Kredensial Lapangan
            </span>
        </div>
    </div>
</div>

{{-- ═══ PROFILE HERO ═══ --}}
<section class="w-full bg-surface-container-low px-6 md:px-12 pt-8 pb-0 border-b border-outline-variant">
    <div class="max-w-7xl mx-auto space-y-8">

        {{-- Headline --}}
        <div class="space-y-2 max-w-3xl">
            <div class="flex items-center gap-2 font-label text-label-md uppercase tracking-widest text-secondary">
                <span>Dossier Ekspedisi</span>
                <span class="h-px w-8 bg-outline-variant"></span>
                <span>Profil Anggota</span>
            </div>
            <h1 class="font-headline text-headline-lg text-primary tracking-tight">Akun Pendaki &amp; Log Ekspedisi</h1>
            <p class="font-body text-body-md text-on-surface-variant leading-relaxed">
                Kelola arsip reservasi alat, pengajuan pembatalan bergaransi proteksi, serta pembaruan data kredensial logistik pendaki Basecamp Maktrip MakKencer.
            </p>
        </div>

        {{-- Identity Strip & Metrics --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-0 border border-outline-variant bg-surface-container-lowest">
            {{-- User Badge (Left 6 Cols) --}}
            <div class="lg:col-span-6 p-6 md:p-8 flex flex-col md:flex-row items-start md:items-center gap-6 border-b lg:border-b-0 lg:border-r border-outline-variant">
                <div class="w-16 h-16 shrink-0 bg-primary-container text-on-primary font-headline text-headline-sm flex items-center justify-center font-bold tracking-widest">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div class="space-y-1.5 min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="font-title text-title-lg text-primary tracking-tight font-bold truncate">{{ $user->name }}</h2>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 border border-outline-variant bg-surface-container font-label text-label-sm uppercase tracking-wider text-primary font-bold">
                            <span class="material-symbols-outlined text-[13px] text-primary">verified</span>
                            Anggota Aktif
                        </span>
                    </div>
                    <div class="font-body text-label-sm text-on-surface-variant flex flex-wrap items-center gap-x-3 gap-y-1 pt-0.5">
                        <span class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">mail</span>
                            {{ $user->email }}
                        </span>
                        @if($user->phone)
                            <span class="text-outline-variant">•</span>
                            <span class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]">call</span>
                                {{ $user->phone }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Metrics (Right 6 Cols) --}}
            <div class="lg:col-span-6 grid grid-cols-3 divide-x divide-outline-variant">
                <div class="p-6 md:p-8 flex flex-col justify-between">
                    <span class="font-label text-label-sm uppercase tracking-wider text-secondary">Total Sewa</span>
                    <div class="my-2">
                        <span class="font-headline text-headline-lg text-primary block" style="text-shadow: 0 2px 10px rgba(75, 96, 67, 0.2);">—</span>
                        <span class="font-label text-label-sm text-on-surface-variant">Log Ekspedisi</span>
                    </div>
                    <span class="font-label text-label-sm text-secondary">Tahap 2</span>
                </div>
                <div class="p-6 md:p-8 flex flex-col justify-between bg-surface-container-low">
                    <span class="font-label text-label-sm uppercase tracking-wider text-primary font-bold">Aktif Saat Ini</span>
                    <div class="my-2">
                        <span class="font-headline text-headline-lg text-primary block" style="text-shadow: 0 2px 10px rgba(75, 96, 67, 0.25);">—</span>
                        <span class="font-label text-label-sm text-primary font-semibold">Belum Ada</span>
                    </div>
                    <span class="font-label text-label-sm text-secondary">Reservasi Aktif</span>
                </div>
                <div class="p-6 md:p-8 flex flex-col justify-between">
                    <span class="font-label text-label-sm uppercase tracking-wider text-secondary">Tunggakan</span>
                    <div class="my-2">
                        <span class="font-headline text-headline-lg text-primary block">Rp 0</span>
                        <span class="font-label text-label-sm text-on-surface-variant">Kasbon</span>
                    </div>
                    <span class="font-label text-label-sm text-primary flex items-center gap-1 font-semibold">
                        <span class="material-symbols-outlined text-[12px]">check_circle</span> Status Bersih
                    </span>
                </div>
            </div>
        </div>

        {{-- Tab Navigation --}}
        <nav aria-label="Tab Profil Pendaki" class="flex items-center gap-1 sm:gap-6 border-b border-outline-variant overflow-x-auto -mb-px">
            <button onclick="switchTab('manifest')" id="tab-btn-manifest"
                    class="px-3 py-3 border-b-2 border-transparent font-label text-label-md text-secondary hover:text-primary font-semibold uppercase tracking-wider whitespace-nowrap transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                Riwayat Sewa
            </button>
            <button onclick="switchTab('profil')" id="tab-btn-profil"
                    class="px-3 py-3 border-b-2 border-primary font-title text-title-md text-primary font-bold uppercase tracking-wider whitespace-nowrap transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">badge</span>
                Data Pribadi
            </button>
        </nav>
    </div>
</section>

{{-- ═══ TAB: RIWAYAT SEWA (Placeholder Tahap 2) ═══ --}}
<section class="w-full px-6 md:px-12 py-10 hidden" id="tab-content-manifest">
    <div class="max-w-7xl mx-auto">
        <div class="mb-6">
            <span class="font-label text-label-sm uppercase tracking-widest text-secondary font-bold block">Log Inventaris Tersewa</span>
            <h2 class="font-headline text-headline-md text-primary tracking-tight">Manifest Riwayat Reservasi</h2>
        </div>

        {{-- Placeholder Tahap 2 --}}
        <div class="border border-dashed border-outline-variant bg-surface-container-lowest py-20 text-center">
            <span class="material-symbols-outlined text-[48px] text-outline-variant block mb-4">receipt_long</span>
            <h3 class="font-headline text-headline-sm text-primary mb-2">Riwayat Reservasi</h3>
            <p class="font-body text-body-md text-on-surface-variant mb-2">Tabel riwayat sewa dan pengajuan pembatalan akan tersedia di Tahap 2.</p>
            <span class="inline-block px-3 py-1 border border-outline-variant font-label text-label-sm uppercase tracking-widest text-secondary">Coming Soon — Tahap 2</span>
        </div>
    </div>
</section>

{{-- ═══ TAB: DATA PRIBADI ═══ --}}
<section class="w-full px-6 md:px-12 py-10" id="tab-content-profil">
    <div class="max-w-7xl mx-auto space-y-8">
        <div>
            <span class="font-label text-label-sm uppercase tracking-widest text-secondary font-bold block">Kredensial Pendaki</span>
            <h2 class="font-headline text-headline-md text-primary tracking-tight">Data Pribadi &amp; Otorisasi Basecamp</h2>
            <p class="font-body text-body-md text-on-surface-variant mt-1">
                Informasi ini digunakan untuk otentikasi identitas pengambilan perlengkapan di locker otomatis Pos Kaliurang dan Pos Selo.
            </p>
        </div>

        @if($errors->any())
            <div class="p-4 border border-error bg-error-container">
                <ul class="space-y-1">
                    @foreach($errors->all() as $error)
                        <li class="font-body text-body-md text-on-error-container flex items-center gap-2">
                            <span class="material-symbols-outlined text-[14px]">error</span>
                            {{ $error }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="p-4 border border-primary-container bg-surface-container-lowest flex items-center gap-2 font-title text-title-md text-primary font-bold">
                <span class="material-symbols-outlined text-primary">check_circle</span>
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}"
              class="grid grid-cols-1 lg:grid-cols-12 gap-10 border-t border-b border-outline-variant py-8">
            @csrf
            @method('PUT')

            {{-- Left Column: Identitas & Kontak --}}
            <div class="lg:col-span-7 space-y-6 lg:pr-8">
                <div class="flex items-center gap-2 pb-2 border-b border-outline-variant">
                    <span class="material-symbols-outlined text-primary text-[20px]">person_pin</span>
                    <h3 class="font-title text-title-lg text-primary tracking-tight font-bold">Pengaturan Identitas &amp; Kontak Logistik</h3>
                </div>

                <div class="space-y-5">
                    {{-- Nama --}}
                    <div class="space-y-1">
                        <label for="name" class="block font-label text-label-md uppercase tracking-wider text-secondary font-semibold">
                            Nama Lengkap (Sesuai KTP / Paspor)
                        </label>
                        <input type="text" id="name" name="name"
                               value="{{ old('name', $user->name) }}"
                               class="w-full bg-surface-container-lowest border border-outline-variant px-4 py-2.5 font-body text-body-md text-primary focus:outline-none focus:border-primary transition-colors @error('name') border-error @enderror"
                               required>
                        @error('name')
                            <span class="font-label text-label-sm text-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Email & Phone --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label for="email" class="block font-label text-label-md uppercase tracking-wider text-secondary font-semibold">
                                Alamat Surel
                            </label>
                            <input type="email" id="email" name="email"
                                   value="{{ old('email', $user->email) }}"
                                   class="w-full bg-surface-container-lowest border border-outline-variant px-4 py-2.5 font-body text-body-md text-primary focus:outline-none focus:border-primary transition-colors @error('email') border-error @enderror"
                                   required>
                            @error('email')
                                <span class="font-label text-label-sm text-error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="space-y-1">
                            <label for="phone" class="block font-label text-label-md uppercase tracking-wider text-secondary font-semibold">
                                Nomor WhatsApp / Seluler
                            </label>
                            <input type="tel" id="phone" name="phone"
                                   value="{{ old('phone', $user->phone) }}"
                                   class="w-full bg-surface-container-lowest border border-outline-variant px-4 py-2.5 font-body text-body-md text-primary focus:outline-none focus:border-primary transition-colors @error('phone') border-error @enderror">
                            @error('phone')
                                <span class="font-label text-label-sm text-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- Info Note --}}
                    <div class="p-4 border-l-2 border-outline-variant bg-surface-container-low">
                        <p class="font-body text-body-md text-on-surface-variant leading-relaxed">
                            Data ini digunakan untuk konfirmasi booking via WhatsApp dan verifikasi identitas di loker mandiri basecamp.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Right Column: Keamanan / Password --}}
            <div class="lg:col-span-5 space-y-6 lg:pl-8 lg:border-l border-outline-variant">
                <div class="flex items-center gap-2 pb-2 border-b border-outline-variant">
                    <span class="material-symbols-outlined text-primary text-[20px]">enhanced_encryption</span>
                    <h3 class="font-title text-title-lg text-primary tracking-tight font-bold">Keamanan &amp; Kredensial</h3>
                </div>

                <div class="space-y-5">
                    {{-- Password --}}
                    <div class="space-y-1">
                        <label for="password" class="block font-label text-label-md uppercase tracking-wider text-secondary font-semibold">
                            Password Baru <span class="text-on-surface-variant normal-case tracking-normal font-normal">(opsional)</span>
                        </label>
                        <input type="password" id="password" name="password"
                               placeholder="••••••••••••"
                               class="w-full bg-surface-container-lowest border border-outline-variant px-4 py-2.5 font-body text-body-md text-primary focus:outline-none focus:border-primary transition-colors @error('password') border-error @enderror">
                        @error('password')
                            <span class="font-label text-label-sm text-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="space-y-1">
                        <label for="password_confirmation" class="block font-label text-label-md uppercase tracking-wider text-secondary font-semibold">
                            Konfirmasi Password Baru
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               placeholder="••••••••••••"
                               class="w-full bg-surface-container-lowest border border-outline-variant px-4 py-2.5 font-body text-body-md text-primary focus:outline-none focus:border-primary transition-colors">
                    </div>

                    <p class="font-label text-label-sm text-on-surface-variant">
                        Kosongkan field password jika tidak ingin mengubah kata sandi.
                    </p>

                    {{-- Submit --}}
                    <div class="pt-4">
                        <button type="submit"
                                class="w-full py-3.5 bg-primary text-on-primary font-label text-label-md uppercase tracking-widest font-bold hover:bg-primary-container transition-colors text-center flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[16px]">save</span>
                            Simpan Pembaruan Data
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

@endsection

@push('scripts')
<script>
    function switchTab(tab) {
        const tabs = ['manifest', 'profil'];
        tabs.forEach(t => {
            const btn = document.getElementById('tab-btn-' + t);
            const content = document.getElementById('tab-content-' + t);
            if (!btn || !content) return;

            if (t === tab) {
                btn.classList.add('border-primary', 'text-primary', 'font-bold');
                btn.classList.remove('border-transparent', 'text-secondary');
                content.classList.remove('hidden');
            } else {
                btn.classList.remove('border-primary', 'text-primary', 'font-bold');
                btn.classList.add('border-transparent', 'text-secondary');
                content.classList.add('hidden');
            }
        });
    }

    // Default to profil tab on load
    document.addEventListener('DOMContentLoaded', function () {
        const hasErrors = {{ $errors->any() ? 'true' : 'false' }};
        const hasSuccess = {{ session('success') ? 'true' : 'false' }};
        if (hasErrors || hasSuccess) {
            switchTab('profil');
        } else {
            switchTab('profil');
        }
    });
</script>
@endpush
