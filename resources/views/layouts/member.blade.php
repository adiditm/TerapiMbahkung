@extends('layouts.app')

@section('body')
<div x-data="{ mobileNav: false }" class="portal-shell min-h-screen flex flex-col">
    <header class="sticky top-0 z-40 bg-gradient-to-r from-[#062F4F] via-[#0B4F6C] to-[#0F766E] text-white border-b-2 border-emerald-300/40 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <button type="button" @click="mobileNav = !mobileNav" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg bg-white/10 hover:bg-white/20 cursor-pointer" aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <a href="{{ route('member.dashboard') }}" class="flex items-center gap-2.5">
                    <img src="{{ asset('images/logo-tm.png') }}" alt="{{ $labels['brand_name'] ?? 'Terapi Mbahkung' }}" width="40" height="40" class="w-10 h-10 rounded-xl object-cover border border-amber-300/60 shadow-md shrink-0 bg-[#0D3B2E]">
                    <span>
                        <span class="block font-extrabold text-sm sm:text-base leading-tight">{{ $labels['brand_name'] ?? 'Terapi Mbahkung' }}</span>
                        <span class="block text-[11px] text-teal-100">Area {{ $labels['member'] ?? 'Mitra' }}</span>
                    </span>
                </a>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('replica.short', ['member_code' => auth()->user()->member_code]) }}" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 transition">
                    Lihat Web Replika
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs font-bold px-3.5 py-1.5 rounded-xl bg-white text-[#062F4F] hover:bg-teal-50 shadow-sm cursor-pointer transition">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <div class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-6 grid grid-cols-1 lg:grid-cols-[256px_1fr] gap-6 items-start">
        <aside :class="mobileNav ? 'block' : 'hidden lg:block'" class="bg-gradient-to-b from-[#072B47] via-[#0A425B] to-[#0D5E58] text-white rounded-2xl p-4 shadow-lg border border-teal-400/20 lg:sticky lg:top-20">
            <div class="rounded-xl bg-white/10 border border-white/15 p-3.5 mb-4">
                <div class="flex items-center justify-between gap-2">
                    <strong class="text-sm font-bold text-white truncate">{{ auth()->user()->name }}</strong>
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-emerald-400/20 text-emerald-200 border border-emerald-300/30 shrink-0">Aktif</span>
                </div>
                <div class="font-mono text-xs font-semibold text-cyan-200 mt-1">ID: {{ auth()->user()->member_code }}</div>
                @if(auth()->user()->bank_name)
                    <div class="text-xs text-teal-100/90 mt-1">{{ auth()->user()->bank_name }} &middot; {{ auth()->user()->bank_account_no }}</div>
                @else
                    <div class="text-xs text-amber-200 mt-1">Rekening bank belum diisi</div>
                @endif
            </div>

            <nav class="space-y-1 text-sm font-semibold">
                <a href="{{ route('member.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('member.dashboard') ? 'bg-gradient-to-r from-[#0369A1] to-[#0F766E] text-white shadow-md border border-white/15' : 'text-teal-50/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard {{ $labels['member'] ?? 'Mitra' }}</span>
                </a>
                <a href="{{ route('member.network') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('member.network') ? 'bg-gradient-to-r from-[#0369A1] to-[#0F766E] text-white shadow-md border border-white/15' : 'text-teal-50/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>{{ $labels['network'] ?? 'Jaringan Kemitraan' }}</span>
                </a>
                @if(!empty($visualEnabled))
                <a href="{{ route('member.network.visual') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('member.network.visual') ? 'bg-gradient-to-r from-[#0369A1] to-[#0F766E] text-white shadow-md border border-white/15' : 'text-teal-50/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v3m0 0V11"/></svg>
                    <span>Visual Pohon Matahari</span>
                </a>
                @endif
                <a href="{{ route('member.bonus') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('member.bonus') ? 'bg-gradient-to-r from-[#0369A1] to-[#0F766E] text-white shadow-md border border-white/15' : 'text-teal-50/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Riwayat Komisi &amp; Transfer</span>
                </a>
                <a href="{{ route('member.profile') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('member.profile') ? 'bg-gradient-to-r from-[#0369A1] to-[#0F766E] text-white shadow-md border border-white/15' : 'text-teal-50/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>Profil &amp; Rekening Bank</span>
                </a>
            </nav>
        </aside>

        <main class="min-w-0 space-y-5">
            @if(session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-300 px-4 py-3 text-sm font-medium text-emerald-900 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="rounded-xl bg-red-50 border border-red-300 px-4 py-3 text-sm font-medium text-red-900 shadow-sm">
                    {{ session('error') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
@endsection
