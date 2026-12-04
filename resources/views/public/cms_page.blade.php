@extends('layouts.public')

@section('title', $page->title.' — '.$labels['brand_name'])

@section('content')
@php
    $waPhone = \App\Services\PhoneNormalizer::normalize((string) ($sponsor->phone ?? '628110000000'));
    $waText = urlencode("Halo {$sponsor->name} ({$sponsor->member_code}), saya sudah membaca halaman {$page->nav_label} dan ingin berkonsultasi mengenai Terapi Mbahkung.");
    $waUrl = "https://wa.me/{$waPhone}?text={$waText}";
@endphp

<!-- Page Header Banner -->
<section class="bg-gradient-to-r from-[#002B6B] via-[#003D99] to-[#0052A3] text-white border-b border-white/10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
        <div class="text-xs font-semibold text-amber-200 mb-2">
            <a href="{{ route('home') }}" class="hover:underline">Beranda</a> / <span>{{ $page->nav_label }}</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">{{ $page->title }}</h1>
        @if($page->subtitle)
            <p class="text-sm sm:text-base text-slate-200 mt-2 max-w-3xl">{{ $page->subtitle }}</p>
        @endif
    </div>
</section>

<main class="max-w-6xl mx-auto px-4 sm:px-6 py-8 grid grid-cols-1 lg:grid-cols-[1fr_320px] gap-6 items-start">
    <div class="space-y-5 min-w-0">
        @if($page->hasAttachment())
            <div class="rounded-2xl bg-[#EBF4FF] border border-[#0066CC]/30 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-sm">
                <div>
                    <span class="inline-block text-[11px] font-bold uppercase tracking-wide px-2.5 py-0.5 rounded-full bg-white text-[#002B6B] border border-[#0066CC]/20 mb-1.5">
                        Dokumen Panduan Resmi (PDF &bull; {{ $page->attachmentSizeKb() }} KB)
                    </span>
                    <h2 class="text-base font-extrabold text-[#002B6B]">{{ $page->attachment_label ?: 'Download Panduan Lengkap (PDF)' }}</h2>
                    <p class="text-xs text-slate-600 mt-0.5">Simpan dokumen ini di HP Anda agar mudah dibaca ulang kapan saja.</p>
                </div>
                <div class="flex flex-wrap gap-2 shrink-0">
                    <a href="{{ route('cms.download', $page->slug) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white text-xs sm:text-sm font-bold shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V3"/></svg>
                        <span>Download PDF</span>
                    </a>
                    <a href="{{ route('cms.download', ['slug' => $page->slug, 'inline' => 1]) }}" target="_blank" rel="noopener" class="inline-flex items-center px-3.5 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-[#002B6B] text-xs font-bold border border-[#DCE4F0]">
                        Baca di Browser
                    </a>
                </div>
            </div>
        @endif

        <article class="bg-white border border-[#DCE4F0] rounded-2xl p-6 sm:p-8 shadow-sm">
            <div class="cms-prose">
                {!! $safeContent !!}
            </div>
        </article>
    </div>

    <!-- Sticky Sidebar -->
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

            <a href="{{ route('home') }}#aktivasi" class="block w-full text-center py-2.5 px-4 rounded-xl bg-[#003D99] hover:bg-[#002B6B] text-white text-xs sm:text-sm font-bold">
                Aktivasi Kode Produk Sekarang
            </a>
        </div>

        <div class="bg-white border border-[#DCE4F0] rounded-2xl p-5 shadow-sm">
            <div class="text-xs font-extrabold uppercase tracking-wider text-[#002B6B] mb-3">Halaman Informasi Lainnya</div>
            <nav class="space-y-1.5 text-sm font-semibold">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-xl text-slate-700 hover:bg-[#F4F7FB]">
                    Beranda Produk &amp; Aktivasi
                </a>
                @foreach($navPages as $nav)
                    <a href="{{ route('cms.show', $nav->slug) }}" class="flex items-center justify-between px-3 py-2 rounded-xl {{ $nav->slug === $page->slug ? 'bg-[#EBF4FF] text-[#002B6B]' : 'text-slate-700 hover:bg-[#F4F7FB]' }}">
                        <span>{{ $nav->nav_label }}</span>
                        @if($nav->hasAttachment())
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800">PDF</span>
                        @endif
                    </a>
                @endforeach
            </nav>
        </div>
    </aside>
</main>
@endsection
