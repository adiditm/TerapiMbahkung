@extends('layouts.public')

@section('title', ($page?->title ?: $labels['brand_name']).' — '.$labels['brand_name'])

@section('content')
@php
    $waPhone = \App\Services\PhoneNormalizer::normalize((string) ($sponsor->phone ?? '628110000000'));
    $waText = urlencode("Halo {$sponsor->name} ({$sponsor->member_code}), saya ingin memesan atau berkonsultasi mengenai produk Terapi Mbahkung.");
    $waUrl = "https://wa.me/{$waPhone}?text={$waText}";
@endphp

<!-- Hero Product Banner -->
<section class="public-hero text-white border-b border-[#C89B3C]/35">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-14 grid grid-cols-1 lg:grid-cols-[1.15fr_0.85fr] gap-8 lg:gap-10 items-center">
        <div class="space-y-5">
            <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider px-3.5 py-1.5 rounded-full bg-[#C89B3C]/15 text-amber-200 border border-[#C89B3C]/45 shadow-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-[#E5C77B]" aria-hidden="true"></span>
                <span>{{ $labels['brand_tagline'] }}</span>
            </span>

            <h1 class="font-display text-3xl sm:text-4xl lg:text-[2.65rem] font-bold tracking-tight leading-[1.15] text-[#FFFDF7]">
                {{ $page?->title ?: $labels['brand_name'].' — Minyak Herbal Perawatan Pria Dewasa' }}
            </h1>

            <p class="text-sm sm:text-base text-slate-200/95 leading-relaxed max-w-2xl">
                {{ $page?->subtitle ?: 'Racikan herbal tradisional alami untuk kebugaran, kelancaran sirkulasi lokal, dan keharmonisan rumah tangga dengan privasi terjaga.' }}
            </p>

            <div class="flex flex-wrap gap-3 pt-1">
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-gradient-to-r from-[#116A4B] to-[#15803D] hover:brightness-110 text-white text-sm font-bold shadow-lg border border-emerald-300/30 transition">
                    <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.81 14.01c-.25.7-1.45 1.34-2.01 1.42-.51.08-1.15.11-1.85-.11-.43-.14-.98-.32-1.69-.63-2.97-1.28-4.91-4.27-5.06-4.47-.15-.2-1.21-1.61-1.21-3.07 0-1.46.77-2.18 1.04-2.48.27-.3.59-.38.79-.38.2 0 .4 0 .57.01.18.01.43-.07.67.51.25.6.85 2.07.92 2.22.07.15.12.33.02.53-.1.2-.15.33-.3.5-.15.18-.32.4-.45.54-.15.15-.31.31-.13.61.18.3.8 1.32 1.72 2.14 1.18 1.05 2.18 1.38 2.48 1.53.3.15.48.13.66-.08.18-.2.76-.88.96-1.18.2-.3.4-.25.67-.15.27.1 1.73.82 2.03.97.3.15.5.22.57.35.08.13.08.74-.17 1.44z"/></svg>
                    <span>Pesan / Konsultasi via WA ({{ $sponsor->member_code }})</span>
                </a>
                <a href="{{ route('activation.form') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-gradient-to-r from-[#E2C275] via-[#D4AF50] to-[#C89B3C] text-[#041826] hover:brightness-105 text-sm font-extrabold shadow-lg transition">
                    <span>Aktivasi Kode &amp; Daftar Mitra &rarr;</span>
                </a>
            </div>

            <div class="grid grid-cols-3 gap-3 pt-2 text-center text-xs max-w-xl">
                <div class="rounded-xl bg-white/[0.07] backdrop-blur-sm border border-[#C89B3C]/30 p-3 space-y-1">
                    <svg class="w-4 h-4 mx-auto text-[#E5C77B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <div class="font-bold text-amber-200">Bahan Alami</div>
                    <div class="text-slate-200/90">Pemakaian Luar</div>
                </div>
                <div class="rounded-xl bg-white/[0.07] backdrop-blur-sm border border-[#C89B3C]/30 p-3 space-y-1">
                    <svg class="w-4 h-4 mx-auto text-[#E5C77B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    <div class="font-bold text-amber-200">Privasi Aman</div>
                    <div class="text-slate-200/90">Kemasan Polos</div>
                </div>
                <div class="rounded-xl bg-white/[0.07] backdrop-blur-sm border border-[#C89B3C]/30 p-3 space-y-1">
                    <svg class="w-4 h-4 mx-auto text-[#E5C77B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <div class="font-bold text-amber-200">Kode Segel</div>
                    <div class="text-slate-200/90">Cek Keaslian</div>
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-gradient-to-b from-[#072638]/85 to-[#041826]/95 border border-[#C89B3C]/40 p-5 sm:p-6 shadow-2xl flex flex-col items-center">
            <img
                src="{{ asset('images/produk-utama.png') }}"
                alt="Produk Resmi {{ $labels['brand_name'] }}"
                fetchpriority="high"
                width="600"
                height="450"
                class="max-h-80 w-auto object-contain rounded-xl drop-shadow-[0_18px_28px_rgba(0,0,0,0.55)]"
            >
            <div class="mt-4 w-full pt-3 border-t border-[#C89B3C]/25 flex items-center justify-center gap-2 text-[11px] font-semibold uppercase tracking-wider text-amber-200/90">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400" aria-hidden="true"></span>
                <span>Racikan Herbal Nusantara &bull; Segel Hologram Asli</span>
            </div>
        </div>
    </div>
</section>

<!-- Signature Trust Strip -->
<div class="bg-[#062436] text-slate-200 border-b border-[#C89B3C]/30">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-3 text-xs font-semibold">
        <div class="inline-flex items-center gap-2 text-amber-100">
            <svg class="w-4 h-4 text-[#E5C77B] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            <span>100% Minyak Nabati Tradisional</span>
        </div>
        <div class="inline-flex items-center gap-2 text-amber-100">
            <svg class="w-4 h-4 text-[#E5C77B] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            <span>Pengiriman Paket Polos Rahasia</span>
        </div>
        <div class="inline-flex items-center gap-2 text-amber-100">
            <svg class="w-4 h-4 text-[#E5C77B] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>Verifikasi Keaslian Stiker Segel</span>
        </div>
    </div>
</div>

<!-- Main Content + PDF Download + Replica Sidebar -->
<main class="max-w-6xl mx-auto px-4 sm:px-6 py-10 grid grid-cols-1 lg:grid-cols-[1fr_340px] gap-7 items-start">
    <div class="space-y-6 min-w-0">
        @if($page && $page->hasAttachment())
            <div class="public-dark-card rounded-2xl p-5 sm:p-6 text-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <span class="inline-block text-[11px] font-bold uppercase tracking-wide px-2.5 py-0.5 rounded-full bg-[#C89B3C]/20 text-amber-200 border border-[#C89B3C]/45 mb-2">
                        Dokumen Panduan Resmi (PDF &bull; {{ $page->attachmentSizeKb() }} KB)
                    </span>
                    <h2 class="font-display text-lg font-bold text-[#FFFDF7]">{{ $page->attachment_label ?: 'Download Panduan Cara Pakai Lengkap (PDF)' }}</h2>
                    <p class="text-xs text-teal-100/85 mt-1">Simpan dokumen panduan ini di HP Anda agar mudah dibaca ulang kapan saja.</p>
                </div>
                <div class="flex flex-wrap gap-2 shrink-0">
                    <a href="{{ route('pdf.guide') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#E2C275] to-[#C89B3C] hover:brightness-105 text-[#041826] text-xs sm:text-sm font-extrabold shadow-md transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V3"/></svg>
                        <span>Download PDF</span>
                    </a>
                    <a href="{{ route('pdf.guide', ['inline' => 1]) }}" target="_blank" rel="noopener" class="inline-flex items-center px-3.5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-amber-100 text-xs font-bold border border-[#C89B3C]/45 transition">
                        Baca di Browser
                    </a>
                </div>
            </div>
        @endif

        <article class="public-card rounded-2xl p-6 sm:p-9 overflow-hidden min-w-0">
            <div class="flex items-center gap-3 mb-5 pb-3 border-b border-[#E3DCC8]">
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#8B641C]">Panduan &amp; Informasi Resmi</span>
                <span class="flex-1 h-px bg-gradient-to-r from-[#C89B3C]/50 to-transparent" aria-hidden="true"></span>
            </div>
            <div class="cms-prose">
                {!! $safeContent !!}
            </div>
        </article>
    </div>

    <aside class="space-y-5 lg:sticky lg:top-24">
        <div class="public-dark-card rounded-2xl p-6 text-white space-y-4">
            <div>
                <div class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-amber-300/90">
                    <span class="w-2 h-2 rounded-full bg-emerald-400" aria-hidden="true"></span>
                    <span>Layanan {{ $labels['sponsor'] }}</span>
                </div>
                <div class="font-display text-xl font-bold text-white mt-1">{{ $sponsor->name }}</div>
                <div class="mt-2 inline-block font-mono text-xs font-bold text-amber-200 bg-white/10 border border-[#C89B3C]/40 px-2.5 py-1 rounded-lg">
                    ID: {{ $sponsor->member_code }}
                </div>
            </div>

            <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="flex items-center justify-center gap-2 w-full text-center py-3 px-4 rounded-xl bg-gradient-to-r from-[#116A4B] to-[#15803D] hover:brightness-110 text-white text-xs sm:text-sm font-bold shadow-md border border-emerald-300/30 transition">
                <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.81 14.01c-.25.7-1.45 1.34-2.01 1.42-.51.08-1.15.11-1.85-.11-.43-.14-.98-.32-1.69-.63-2.97-1.28-4.91-4.27-5.06-4.47-.15-.2-1.21-1.61-1.21-3.07 0-1.46.77-2.18 1.04-2.48.27-.3.59-.38.79-.38.2 0 .4 0 .57.01.18.01.43-.07.67.51.25.6.85 2.07.92 2.22.07.15.12.33.02.53-.1.2-.15.33-.3.5-.15.18-.32.4-.45.54-.15.15-.31.31-.13.61.18.3.8 1.32 1.72 2.14 1.18 1.05 2.18 1.38 2.48 1.53.3.15.48.13.66-.08.18-.2.76-.88.96-1.18.2-.3.4-.25.67-.15.27.1 1.73.82 2.03.97.3.15.5.22.57.35.08.13.08.74-.17 1.44z"/></svg>
                <span>Konsultasi / Order via WhatsApp</span>
            </a>

            <div class="pt-4 border-t border-white/15">
                <p class="text-xs text-slate-200/90 mb-2.5 leading-relaxed">Sudah memiliki botol dengan stiker kode aktivasi kemasan?</p>
                <a href="{{ route('activation.form') }}" class="block w-full text-center py-2.5 px-4 rounded-xl bg-gradient-to-r from-[#E2C275] via-[#D4AF50] to-[#C89B3C] hover:brightness-105 text-[#041826] text-xs sm:text-sm font-extrabold shadow-md transition">
                    Aktivasi Kode Produk Sekarang &rarr;
                </a>
            </div>
        </div>

        <div class="public-warm-card rounded-2xl p-5 space-y-3 shadow-sm">
            <h2 class="font-display text-base font-bold text-[#062C3C]">Jaminan Privasi &amp; Keaslian</h2>
            <ul class="space-y-2.5 text-xs text-slate-700">
                <li class="flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-[#0F766E] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span><strong>Kemasan Polos Tanpa Nama Produk</strong> &mdash; menjaga kenyamanan dan privasi pengiriman.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-[#0F766E] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <span><strong>Stiker Segel Kode Aktivasi Unik</strong> &mdash; verifikasi resmi di portal Terapi Mbahkung.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-[#0F766E] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    <span><strong>Konsultasi Langsung dengan Mitra Resmi</strong> &mdash; pendampingan cara pakai yang tepat.</span>
                </li>
            </ul>
        </div>
    </aside>
</main>
@endsection
