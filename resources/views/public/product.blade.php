@extends('layouts.public')

@section('title', ($page?->title ?: $labels['brand_name']).' — '.$labels['brand_name'])

@section('content')
@php
    $waPhone = \App\Services\PhoneNormalizer::normalize((string) ($sponsor->phone ?? '628110000000'));
    $waText = urlencode("Halo {$sponsor->name} ({$sponsor->member_code}), saya ingin memesan atau berkonsultasi mengenai produk Terapi Mbahkung.");
    $waUrl = "https://wa.me/{$waPhone}?text={$waText}";
@endphp

<!-- Hero Product Banner -->
<section class="bg-gradient-to-br from-[#002B6B] via-[#003D99] to-[#0052A3] text-white border-b border-white/10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-10 grid grid-cols-1 lg:grid-cols-[1.15fr_0.85fr] gap-8 items-center">
        <div class="space-y-4">
            <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-[#C89B3C]/20 text-amber-200 border border-[#C89B3C]/40">
                {{ $labels['brand_tagline'] }}
            </span>
            <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                {{ $page?->title ?: $labels['brand_name'].' — Minyak Herbal Perawatan Pria Dewasa' }}
            </h1>
            <p class="text-sm sm:text-base text-slate-200 leading-relaxed max-w-2xl">
                {{ $page?->subtitle ?: 'Racikan herbal tradisional alami untuk kebugaran, kelancaran sirkulasi lokal, dan keharmonisan rumah tangga dengan privasi terjaga.' }}
            </p>

            <div class="flex flex-wrap gap-3 pt-1">
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white text-sm font-bold shadow-md">
                    Pesan / Konsultasi via WA ({{ $sponsor->member_code }})
                </a>
                <a href="{{ route('activation.form') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white text-[#002B6B] hover:bg-slate-100 text-sm font-bold shadow-sm">
                    Aktivasi Kode &amp; Daftar Mitra &rarr;
                </a>
            </div>

            <div class="grid grid-cols-3 gap-3 pt-2 text-center text-xs max-w-lg">
                <div class="rounded-xl bg-white/10 border border-white/10 p-2.5">
                    <div class="font-bold text-amber-200">Bahan Alami</div>
                    <div class="text-slate-200">Pemakaian Luar</div>
                </div>
                <div class="rounded-xl bg-white/10 border border-white/10 p-2.5">
                    <div class="font-bold text-amber-200">Privasi Aman</div>
                    <div class="text-slate-200">Kemasan Polos</div>
                </div>
                <div class="rounded-xl bg-white/10 border border-white/10 p-2.5">
                    <div class="font-bold text-amber-200">Kode Segel</div>
                    <div class="text-slate-200">Cek Keaslian</div>
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-[#001B44]/55 border border-white/15 p-5 flex items-center justify-center">
            <img
                src="{{ asset('images/produk-utama.png') }}"
                alt="Produk Resmi {{ $labels['brand_name'] }}"
                class="max-h-72 w-auto object-contain rounded-xl drop-shadow-xl"
            >
        </div>
    </div>
</section>

<!-- Main Content + PDF Download + Replica Sidebar -->
<main class="max-w-6xl mx-auto px-4 sm:px-6 py-8 grid grid-cols-1 lg:grid-cols-[1fr_330px] gap-6 items-start">
    <div class="space-y-5 min-w-0">
        @if($page && $page->hasAttachment())
            <div class="rounded-2xl bg-[#EBF4FF] border border-[#0066CC]/30 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-sm">
                <div>
                    <span class="inline-block text-[11px] font-bold uppercase tracking-wide px-2.5 py-0.5 rounded-full bg-white text-[#002B6B] border border-[#0066CC]/20 mb-1.5">
                        Dokumen Panduan Resmi (PDF &bull; {{ $page->attachmentSizeKb() }} KB)
                    </span>
                    <h2 class="text-base font-extrabold text-[#002B6B]">{{ $page->attachment_label ?: 'Download Panduan Cara Pakai Lengkap (PDF)' }}</h2>
                    <p class="text-xs text-slate-600 mt-0.5">Simpan dokumen panduan ini di HP Anda agar mudah dibaca ulang kapan saja.</p>
                </div>
                <div class="flex flex-wrap gap-2 shrink-0">
                    <a href="{{ route('pdf.guide') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white text-xs sm:text-sm font-bold shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V3"/></svg>
                        <span>Download PDF</span>
                    </a>
                    <a href="{{ route('pdf.guide', ['inline' => 1]) }}" target="_blank" rel="noopener" class="inline-flex items-center px-3.5 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-[#002B6B] text-xs font-bold border border-[#DCE4F0]">
                        Baca di Browser
                    </a>
                </div>
            </div>
        @endif

        <article class="bg-white border border-[#DCE4F0] rounded-2xl p-6 sm:p-8 shadow-sm overflow-hidden min-w-0">
            <div class="cms-prose">
                {!! $safeContent !!}
            </div>
        </article>
    </div>

    <aside class="space-y-4 lg:sticky lg:top-20">
        <div class="bg-white border border-[#DCE4F0] rounded-2xl p-5 shadow-sm space-y-4">
            <div>
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Layanan {{ $labels['sponsor'] }}</div>
                <div class="text-base font-extrabold text-[#002B6B] mt-0.5">{{ $sponsor->name }}</div>
                <div class="font-mono text-xs font-bold text-[#0066CC]">ID: {{ $sponsor->member_code }}</div>
            </div>

            <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="block w-full text-center py-2.5 px-4 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white text-xs sm:text-sm font-bold shadow-sm">
                Konsultasi / Order via WhatsApp
            </a>

            <div class="pt-3 border-t border-[#DCE4F0]">
                <p class="text-xs text-slate-600 mb-2.5">Sudah memiliki botol dengan stiker kode aktivasi kemasan?</p>
                <a href="{{ route('activation.form') }}" class="block w-full text-center py-2.5 px-4 rounded-xl bg-[#003D99] hover:bg-[#002B6B] text-white text-xs sm:text-sm font-bold">
                    Aktivasi Kode Produk Sekarang &rarr;
                </a>
            </div>
        </div>
    </aside>
</main>
@endsection
