@extends('layouts.app')

@section('body')
<div x-data="{ mobileNav: false }" class="portal-shell min-h-screen flex flex-col">
    <header class="sticky top-0 z-40 bg-gradient-to-r from-[#062F4F] via-[#0B4F6C] to-[#0F766E] text-white border-b-2 border-emerald-300/40 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <button type="button" @click="mobileNav = !mobileNav" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg bg-white/10 hover:bg-white/20 cursor-pointer" aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <img src="{{ asset('images/logo-tm.png') }}" alt="{{ $labels['brand_name'] ?? 'Terapi Mbahkung' }}" width="40" height="40" class="w-10 h-10 rounded-xl object-cover border border-amber-300/60 shadow-md shrink-0 bg-[#0D3B2E]">
                    <span>
                        <span class="block font-extrabold text-sm sm:text-base leading-tight">{{ $labels['brand_name'] ?? 'Terapi Mbahkung' }}</span>
                        <span class="block text-[11px] text-teal-100">Panel Admin Pusat</span>
                    </span>
                </a>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 transition">
                    Lihat Halaman Depan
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
                    <strong class="text-sm font-bold text-white">Admin Pusat</strong>
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-cyan-400/20 text-cyan-100 border border-cyan-300/30">Superadmin</span>
                </div>
                <div class="text-xs text-teal-100/90 mt-1 truncate">{{ auth()->user()->email }}</div>
            </div>

            <nav class="space-y-1 text-sm font-semibold">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-[#0369A1] to-[#0F766E] text-white shadow-md border border-white/15' : 'text-teal-50/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard Admin</span>
                </a>
                <a href="{{ route('admin.codes.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.codes.*') ? 'bg-gradient-to-r from-[#0369A1] to-[#0F766E] text-white shadow-md border border-white/15' : 'text-teal-50/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    <span>Kode Aktivasi Produk</span>
                </a>
                <a href="{{ route('admin.members.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.members.*') ? 'bg-gradient-to-r from-[#0369A1] to-[#0F766E] text-white shadow-md border border-white/15' : 'text-teal-50/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Data {{ $labels['member'] ?? 'Mitra' }}</span>
                </a>

                <div class="pt-3 pb-1 px-3 text-[11px] uppercase tracking-wider text-teal-200/75 font-bold">Laporan &amp; Komisi</div>
                <a href="{{ route('admin.reports.sponsor') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.reports.sponsor*') ? 'bg-gradient-to-r from-[#0369A1] to-[#0F766E] text-white shadow-md border border-white/15' : 'text-teal-50/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Report {{ $labels['sponsor_bonus'] ?? 'Bonus Sponsor' }}</span>
                </a>
                @if(!empty($levelEnabled))
                <a href="{{ route('admin.reports.level') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.reports.level*') ? 'bg-gradient-to-r from-[#0369A1] to-[#0F766E] text-white shadow-md border border-white/15' : 'text-teal-50/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    <span>Report {{ $labels['level_bonus'] ?? 'Bonus Generasi' }}</span>
                </a>
                @endif
                <a href="{{ route('admin.reports.transfer') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.reports.transfer*') ? 'bg-gradient-to-r from-[#0369A1] to-[#0F766E] text-white shadow-md border border-white/15' : 'text-teal-50/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>Report Transfer Gabungan</span>
                </a>

                <div class="pt-3 pb-1 px-3 text-[11px] uppercase tracking-wider text-teal-200/75 font-bold">Konten &amp; Sistem</div>
                <a href="{{ route('admin.cms.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.cms.*') ? 'bg-gradient-to-r from-[#0369A1] to-[#0F766E] text-white shadow-md border border-white/15' : 'text-teal-50/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    <span>Kelola Halaman (CMS)</span>
                </a>
                <a href="{{ route('admin.rules.edit') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.rules.*') ? 'bg-gradient-to-r from-[#0369A1] to-[#0F766E] text-white shadow-md border border-white/15' : 'text-teal-50/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Setting Nilai (Rules Config)</span>
                </a>
                <a href="{{ route('admin.wa-logs.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.wa-logs.*') ? 'bg-gradient-to-r from-[#0369A1] to-[#0F766E] text-white shadow-md border border-white/15' : 'text-teal-50/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    <span>Log WA Gateway</span>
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
