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
                        value="{{ old('identity') }}"
                        placeholder="TM-00001 / 0812xxx / email"
                        class="w-full rounded-xl border border-[#C4D3CE] bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-bold text-[#062C3C] mb-1">Kata Sandi</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="w-full rounded-xl border border-[#C4D3CE] bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                    >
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
