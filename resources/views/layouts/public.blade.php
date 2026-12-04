@extends('layouts.app')

@section('body')
@php
    $waPhone = \App\Services\PhoneNormalizer::normalize((string) ($sponsor->phone ?? '628110000000'));
    $waText = urlencode("Halo {$sponsor->name} ({$sponsor->member_code}), saya ingin konsultasi / memesan produk Terapi Mbahkung.");
    $waUrl = "https://wa.me/{$waPhone}?text={$waText}";
    $berandaNavLabel = $navPages->firstWhere('slug', 'beranda')?->nav_label ?? 'Produk & Cara Pakai';
    $kemitraanNavLabel = $navPages->firstWhere('slug', 'kemitraan')?->nav_label ?? 'Aktivasi & Kemitraan';
@endphp
<div x-data="{ mobileOpen: false }" class="public-shell min-h-screen flex flex-col">
    <header class="sticky top-0 z-40 bg-[#041B2B]/95 backdrop-blur-md text-white border-b border-[#C89B3C]/45 shadow-lg">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 group">
                <img src="{{ asset('images/logo-tm.png') }}" alt="{{ $labels['brand_name'] }}" width="40" height="40" class="w-10 h-10 rounded-xl object-cover border border-[#C89B3C]/85 shadow-md shrink-0 bg-[#0D3B2E]">
                <span>
                    <span class="block font-extrabold text-sm sm:text-base tracking-tight leading-tight text-[#FFFDF7] group-hover:text-amber-200 transition">{{ $labels['brand_name'] }}</span>
                    <span class="hidden sm:block text-[11px] text-amber-200/85 font-medium">{{ $labels['brand_tagline'] }}</span>
                </span>
            </a>

            <!-- Desktop 2-Menu Navigation -->
            <nav class="hidden md:flex items-center gap-1.5 text-sm font-semibold" aria-label="Menu Utama">
                <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-xl transition border {{ request()->routeIs('home', 'replica.*') ? 'bg-[#C89B3C]/20 text-amber-100 border-[#C89B3C]/45 shadow-sm' : 'border-transparent text-slate-200 hover:text-amber-100 hover:bg-white/10' }}">
                    {{ $berandaNavLabel }}
                </a>
                <a href="{{ route('activation.form') }}" class="px-3.5 py-2 rounded-xl transition border {{ request()->routeIs('activation.*') ? 'bg-[#C89B3C]/20 text-amber-100 border-[#C89B3C]/45 shadow-sm' : 'border-transparent text-slate-200 hover:text-amber-100 hover:bg-white/10' }}">
                    {{ $kemitraanNavLabel }}
                </a>
            </nav>

            <!-- Desktop Action -->
            <div class="hidden md:flex items-center gap-2 shrink-0">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('member.dashboard') }}" class="text-xs font-extrabold px-4 py-2 rounded-xl bg-gradient-to-r from-[#D4AF50] to-[#B88B2E] text-[#041826] hover:brightness-105 shadow-md transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-semibold px-4 py-2 rounded-xl bg-white/10 hover:bg-white/15 text-amber-100 border border-[#C89B3C]/45 transition">
                        Masuk {{ $labels['member'] }}
                    </a>
                @endauth
            </div>

            <!-- Mobile Hamburger -->
            <button type="button" @click="mobileOpen = !mobileOpen" class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg bg-white/10 hover:bg-white/20 border border-[#C89B3C]/35 text-amber-100 cursor-pointer" aria-label="Toggle Menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>

        <!-- Mobile Drawer -->
        <div x-show="mobileOpen" x-cloak class="md:hidden border-t border-[#C89B3C]/30 bg-[#041522] px-4 py-3 space-y-1.5 text-sm font-semibold">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('home', 'replica.*') ? 'bg-[#C89B3C]/20 text-amber-100 border border-[#C89B3C]/40' : 'text-slate-200 hover:bg-white/5' }}">
                {{ $berandaNavLabel }}
            </a>
            <a href="{{ route('activation.form') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('activation.*') ? 'bg-[#C89B3C]/20 text-amber-100 border border-[#C89B3C]/40' : 'text-slate-200 hover:bg-white/5' }}">
                {{ $kemitraanNavLabel }}
            </a>
            <div class="pt-2">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('member.dashboard') }}" class="block text-center text-xs font-extrabold py-2.5 rounded-xl bg-gradient-to-r from-[#D4AF50] to-[#B88B2E] text-[#041826]">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="block text-center text-xs font-bold py-2.5 rounded-xl bg-white/10 text-amber-100 border border-[#C89B3C]/40">
                        Masuk {{ $labels['member'] }}
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <div class="flex-1">
        @yield('content')
    </div>

    <footer class="bg-gradient-to-b from-[#041826] to-[#02101A] text-slate-300 border-t-2 border-[#C89B3C]/45 mt-14">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-5 text-xs">
            <div class="flex items-start gap-3">
                <img src="{{ asset('images/logo-tm.png') }}" alt="{{ $labels['brand_name'] }}" width="36" height="36" loading="lazy" class="w-9 h-9 rounded-lg object-cover border border-[#C89B3C]/65 shadow shrink-0 bg-[#0D3B2E] mt-0.5">
                <div>
                    <div class="font-extrabold text-[#FFFDF7] text-sm">{{ $labels['brand_name'] }}</div>
                    <p class="text-slate-300/85 mt-1">
                        {{ $labels['brand_tagline'] }} &bull; Dilayani melalui {{ $labels['sponsor'] }}:
                        <strong class="text-amber-200">{{ $sponsor->name }} ({{ $sponsor->member_code }})</strong>
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap gap-4 font-semibold">
                <a href="{{ route('home') }}" class="text-slate-200 hover:text-amber-200 transition">{{ $berandaNavLabel }}</a>
                <a href="{{ route('activation.form') }}" class="text-slate-200 hover:text-amber-200 transition">{{ $kemitraanNavLabel }}</a>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="text-emerald-300 hover:text-emerald-200 transition">Konsultasi WA</a>
            </div>
        </div>
        <div class="border-t border-white/10 py-3.5 text-center text-[11px] text-slate-400">
            &copy; {{ date('Y') }} {{ $labels['brand_name'] }}. Seluruh hak cipta dilindungi.
        </div>
    </footer>

    <!-- Floating WhatsApp Consultation Button (Dynamic Replica Sponsor Phone) -->
    <a
        href="{{ $waUrl }}"
        target="_blank"
        rel="noopener"
        class="fixed bottom-5 right-5 z-40 inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#116A4B] to-[#15803D] hover:brightness-110 text-white px-4 py-3 text-xs sm:text-sm font-bold shadow-xl border border-emerald-300/35 transition"
    >
        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.81 14.01c-.25.7-1.45 1.34-2.01 1.42-.51.08-1.15.11-1.85-.11-.43-.14-.98-.32-1.69-.63-2.97-1.28-4.91-4.27-5.06-4.47-.15-.2-1.21-1.61-1.21-3.07 0-1.46.77-2.18 1.04-2.48.27-.3.59-.38.79-.38.2 0 .4 0 .57.01.18.01.43-.07.67.51.25.6.85 2.07.92 2.22.07.15.12.33.02.53-.1.2-.15.33-.3.5-.15.18-.32.4-.45.54-.15.15-.31.31-.13.61.18.3.8 1.32 1.72 2.14 1.18 1.05 2.18 1.38 2.48 1.53.3.15.48.13.66-.08.18-.2.76-.88.96-1.18.2-.3.4-.25.67-.15.27.1 1.73.82 2.03.97.3.15.5.22.57.35.08.13.08.74-.17 1.44z"/></svg>
        <span>Konsultasi / Order WA</span>
    </a>
</div>
@endsection
