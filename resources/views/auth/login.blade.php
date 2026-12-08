@extends('layouts.app')

@section('title', 'Masuk Portal — '.($labels['brand_name'] ?? 'Terapi Mbahkung'))

@section('body')
<main class="portal-shell min-h-screen flex items-center justify-center px-4 py-10">
    <section class="public-card w-full max-w-md rounded-2xl overflow-hidden">
        <div class="bg-gradient-to-r from-[#041826] via-[#072B3A] to-[#0D3B2E] text-white px-6 py-5 border-b border-[#C89B3C]/45">
            <div class="flex items-center gap-3.5">
                <img src="{{ asset('images/logo-tm.png') }}" alt="{{ $labels['brand_name'] ?? 'Terapi Mbahkung' }}" width="44" height="44" class="w-11 h-11 rounded-xl object-cover border border-[#C89B3C]/80 shadow-md shrink-0 bg-[#0D3B2E]">
                <div>
                    <h1 class="font-display text-xl font-bold text-[#FFFDF7]">{{ $labels['brand_name'] ?? 'Terapi Mbahkung' }}</h1>
                    <p class="text-xs text-amber-200/85 font-medium">Masuk ke Area {{ $labels['member'] ?? 'Mitra' }} atau Panel Admin</p>
                </div>
            </div>
        </div>

        <div class="p-6 sm:p-7">
            @if(session('status'))
                <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-300 px-4 py-3 text-sm font-medium text-emerald-900">
                    {{ session('status') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.attempt') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="identity" class="block text-sm font-bold text-[#062C3C] mb-1">ID Mitra / No. WhatsApp / Email</label>
                    <input
                        id="identity"
                        name="identity"
                        type="text"
                        required
                        autofocus
                        autocomplete="username"
                        spellcheck="false"
                        value="{{ old('identity') }}"
                        placeholder="TM-00001 / 0812xxx / email"
                        class="w-full rounded-xl border border-[#C4D3CE] bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                    >
                </div>

                <div x-data="{ showPassword: false }">
                    <label for="password" class="block text-sm font-bold text-[#062C3C] mb-1">Kata Sandi</label>
                    <div class="relative">
                        <input
                            id="password"
                            name="password"
                            type="password"
                            :type="showPassword ? 'text' : 'password'"
                            required
                            autocomplete="current-password"
                            class="w-full rounded-xl border border-[#C4D3CE] bg-white pl-3.5 pr-11 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                        >
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            :aria-pressed="showPassword.toString()"
                            aria-label="Lihat kata sandi"
                            :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'"
                            :title="showPassword ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-500 hover:text-[#062C3C] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] rounded-r-xl cursor-pointer transition"
                        >
                            <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <svg x-show="showPassword" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.477 10.477a3 3 0 104.243 4.243m2.212-2.212A9.956 9.956 0 0121.542 12C20.268 7.943 16.478 5 12 5c-1.563 0-3.043.357-4.354.991M6.228 6.228A10.45 10.45 0 002.458 12c1.274 4.057 5.065 7 9.542 7 1.797 0 3.49-.474 4.948-1.304"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-2">
                    <label class="inline-flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                        <input type="checkbox" name="remember" value="1" class="rounded border-[#C4D3CE] text-[#0F766E]">
                        <span>Ingat sesi saya di perangkat ini</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="text-xs font-bold text-[#0B5E56] hover:underline">
                        Lupa kata sandi?
                    </a>
                </div>

                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-[#116A4B] to-[#15803D] hover:brightness-110 text-white font-bold text-sm shadow-md transition cursor-pointer">
                    Masuk Sekarang
                </button>
            </form>

            <div class="mt-5 pt-4 border-t border-[#D8E2DE] flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-600">
                <div>
                    Belum punya akun?
                    <a href="{{ route('activation.form') }}" class="font-bold text-[#0B5E56] hover:underline">Aktivasi Kode Produk</a>
                </div>
                <a href="{{ route('home') }}" class="font-semibold text-[#8B641C] hover:underline">&larr; Kembali ke Beranda</a>
            </div>
        </div>
    </section>
</main>
@endsection
