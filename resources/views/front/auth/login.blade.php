@extends('layouts.app')

@section('title', 'Masuk — Maktrip MakKencer')

@section('content')
<div class="min-h-[calc(100vh-72px)] flex items-center justify-center px-6 py-16 bg-surface-container-low">
    <div class="w-full max-w-md">

        {{-- Header --}}
        <div class="mb-10 text-center space-y-3">
            <div class="flex items-center justify-center mb-6">
                <img src="{{ asset('images/maktrip-logo.png') }}" alt="Maktrip" class="h-12 w-auto">
            </div>
            <span class="font-label text-label-sm uppercase tracking-widest text-secondary font-semibold block">Portal Pendaki</span>
            <h1 class="font-headline text-headline-md text-primary">Masuk ke Akun</h1>
            <p class="font-body text-body-md text-on-surface-variant">Gunakan email dan password yang terdaftar.</p>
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

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div class="space-y-1.5">
                    <label for="email" class="block font-label text-label-md uppercase tracking-wider text-secondary font-semibold">
                        Alamat Surel
                    </label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}"
                           class="w-full bg-surface-container-lowest border border-outline-variant px-4 py-3 font-body text-body-md text-primary focus:outline-none focus:border-primary transition-colors @error('email') border-error @enderror"
                           autocomplete="email" required autofocus>
                </div>

                <div class="space-y-1.5">
                    <label for="password" class="block font-label text-label-md uppercase tracking-wider text-secondary font-semibold">
                        Password
                    </label>
                    <input type="password" id="password" name="password"
                           class="w-full bg-surface-container-lowest border border-outline-variant px-4 py-3 font-body text-body-md text-primary focus:outline-none focus:border-primary transition-colors"
                           autocomplete="current-password" required>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" id="remember" name="remember"
                           class="w-4 h-4 accent-primary border border-outline cursor-pointer">
                    <label for="remember" class="font-body text-body-md text-on-surface-variant cursor-pointer select-none">
                        Ingat saya
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-3.5 bg-primary-container text-on-primary font-label text-label-md uppercase tracking-widest font-bold hover:bg-primary transition-colors text-center">
                    Masuk ke Basecamp
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-outline-variant text-center">
                <p class="font-body text-body-md text-on-surface-variant">
                    Belum punya akun?
                    <a href="{{ route('register') }}"
                       class="text-primary font-semibold underline underline-offset-4 hover:text-primary-container transition-colors">
                        Daftar sekarang
                    </a>
                </p>
            </div>
        </div>

        {{-- Footer note --}}
        <div class="mt-6 text-center">
            <a href="{{ route('home') }}" class="font-label text-label-sm uppercase tracking-wider text-secondary hover:text-primary transition-colors">
                ← Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection
