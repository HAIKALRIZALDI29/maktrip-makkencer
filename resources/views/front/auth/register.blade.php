@extends('layouts.app')

@section('title', 'Daftar — Maktrip MakKencer')

@section('content')
<div class="min-h-[calc(100vh-72px)] flex items-center justify-center px-6 py-16 bg-surface-container-low">
    <div class="w-full max-w-lg">

        {{-- Header --}}
        <div class="mb-10 text-center space-y-3">
            <div class="flex items-center justify-center mb-6">
                <img src="{{ asset('images/maktrip-logo.png') }}" alt="Maktrip" class="h-12 w-auto">
            </div>
            <span class="font-label text-label-sm uppercase tracking-widest text-secondary font-semibold block">Registrasi Anggota Baru</span>
            <h1 class="font-headline text-headline-md text-primary">Daftar Akun Ekspedisi</h1>
            <p class="font-body text-body-md text-on-surface-variant">Buat akun untuk mulai menyewa perlengkapan gunung &amp; glamping.</p>
        </div>

        {{-- Card --}}
        <div class="border border-outline-variant bg-surface-container-lowest p-8 md:p-10">
            @if($errors->any())
                <div class="mb-6 p-4 border border-error bg-error-container">
                    @foreach($errors->all() as $error)
                        <p class="font-body text-body-md text-on-error-container flex items-center gap-2">
                            <span class="material-symbols-outlined text-[14px]">error</span>
                            {{ $error }}
                        </p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div class="space-y-1.5">
                    <label for="name" class="block font-label text-label-md uppercase tracking-wider text-secondary font-semibold">
                        Nama Lengkap
                    </label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name') }}"
                           class="w-full bg-surface-container-lowest border border-outline-variant px-4 py-3 font-body text-body-md text-primary focus:outline-none focus:border-primary transition-colors @error('name') border-error @enderror"
                           autocomplete="name" required autofocus
                           placeholder="Sesuai KTP / Paspor">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="email" class="block font-label text-label-md uppercase tracking-wider text-secondary font-semibold">
                            Alamat Surel
                        </label>
                        <input type="email" id="email" name="email"
                               value="{{ old('email') }}"
                               class="w-full bg-surface-container-lowest border border-outline-variant px-4 py-3 font-body text-body-md text-primary focus:outline-none focus:border-primary transition-colors @error('email') border-error @enderror"
                               autocomplete="email" required>
                    </div>
                    <div class="space-y-1.5">
                        <label for="phone" class="block font-label text-label-md uppercase tracking-wider text-secondary font-semibold">
                            Nomor WhatsApp
                        </label>
                        <input type="tel" id="phone" name="phone"
                               value="{{ old('phone') }}"
                               class="w-full bg-surface-container-lowest border border-outline-variant px-4 py-3 font-body text-body-md text-primary focus:outline-none focus:border-primary transition-colors @error('phone') border-error @enderror"
                               placeholder="+62 8XX-XXXX-XXXX">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="password" class="block font-label text-label-md uppercase tracking-wider text-secondary font-semibold">
                            Password
                        </label>
                        <input type="password" id="password" name="password"
                               class="w-full bg-surface-container-lowest border border-outline-variant px-4 py-3 font-body text-body-md text-primary focus:outline-none focus:border-primary transition-colors @error('password') border-error @enderror"
                               autocomplete="new-password" required
                               placeholder="Min. 8 karakter">
                    </div>
                    <div class="space-y-1.5">
                        <label for="password_confirmation" class="block font-label text-label-md uppercase tracking-wider text-secondary font-semibold">
                            Konfirmasi Password
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="w-full bg-surface-container-lowest border border-outline-variant px-4 py-3 font-body text-body-md text-primary focus:outline-none focus:border-primary transition-colors"
                               autocomplete="new-password" required>
                    </div>
                </div>

                {{-- Policy note --}}
                <div class="p-4 border-l-2 border-primary-container bg-surface-container-low">
                    <p class="font-body text-body-md text-on-surface-variant leading-relaxed">
                        Dengan mendaftar, Anda menyetujui ketentuan layanan Maktrip MakKencer dan kebijakan perlindungan data penyewa.
                    </p>
                </div>

                <button type="submit"
                        class="w-full py-3.5 bg-primary-container text-on-primary font-label text-label-md uppercase tracking-widest font-bold hover:bg-primary transition-colors text-center">
                    Buat Akun Ekspedisi
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-outline-variant text-center">
                <p class="font-body text-body-md text-on-surface-variant">
                    Sudah punya akun?
                    <a href="{{ route('login') }}"
                       class="text-primary font-semibold underline underline-offset-4 hover:text-primary-container transition-colors">
                        Masuk sekarang
                    </a>
                </p>
            </div>
        </div>

        <div class="mt-6 text-center">
            <a href="{{ route('home') }}" class="font-label text-label-sm uppercase tracking-wider text-secondary hover:text-primary transition-colors">
                ← Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection
