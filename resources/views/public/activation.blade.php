@extends('layouts.public')

@section('title', ($page?->title ?: 'Aktivasi & Kemitraan').' — '.$labels['brand_name'])

@section('content')
@php
    $waPhone = \App\Services\PhoneNormalizer::normalize((string) ($sponsor->phone ?? '628110000000'));
    $waText = urlencode("Halo {$sponsor->name} ({$sponsor->member_code}), saya ingin bertanya mengenai aktivasi produk dan kemitraan Terapi Mbahkung.");
    $waUrl = "https://wa.me/{$waPhone}?text={$waText}";
@endphp

<!-- Editorial Header Banner -->
<section class="public-hero text-white border-b border-[#C89B3C]/35">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-9 sm:py-11 flex flex-col md:flex-row md:items-end md:justify-between gap-5">
        <div class="space-y-3 max-w-2xl">
            <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider px-3.5 py-1.5 rounded-full bg-[#C89B3C]/15 text-amber-200 border border-[#C89B3C]/45">
                <span class="w-1.5 h-1.5 rounded-full bg-[#E5C77B]" aria-hidden="true"></span>
                <span>Program {{ $labels['member'] }} Resmi</span>
            </span>
            <h1 class="font-display text-2xl sm:text-4xl font-bold tracking-tight leading-tight text-[#FFFDF7]">
                {{ $page?->title ?: 'Aktivasi Produk & Program Kemitraan' }}
            </h1>
            @if($page?->subtitle)
                <p class="text-sm sm:text-base text-slate-200/95 leading-relaxed">{{ $page->subtitle }}</p>
            @endif
        </div>
        <div class="shrink-0">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/15 border border-[#C89B3C]/40 text-amber-100 text-xs font-bold transition">
                &larr; Lihat Produk &amp; Cara Pakai
            </a>
        </div>
    </div>
</section>

<main class="max-w-6xl mx-auto px-4 sm:px-6 py-9">
    <div class="grid grid-cols-1 lg:grid-cols-[1.05fr_0.95fr] gap-7 items-start">
        <!-- Left Partnership CMS Info -->
        <section class="public-card rounded-2xl p-6 sm:p-8 overflow-hidden min-w-0 space-y-5">
            @if($page && $page->hasAttachment())
                <div class="public-dark-card rounded-xl p-4 flex flex-wrap items-center justify-between gap-3 text-white">
                    <div>
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-amber-200/90">Lampiran Resmi Kemitraan</span>
                        <div class="text-xs sm:text-sm font-bold text-[#FFFDF7] mt-0.5">
                            {{ $page->attachment_label ?: 'Download Dokumen Kemitraan (PDF)' }} ({{ $page->attachmentSizeKb() }} KB)
                        </div>
                    </div>
                    <a href="{{ route('cms.download', $page->slug) }}" class="px-3.5 py-2 rounded-lg bg-gradient-to-r from-[#E2C275] to-[#C89B3C] hover:brightness-105 text-[#041826] text-xs font-extrabold shadow transition">
                        Download PDF
                    </a>
                </div>
            @endif

            <div class="flex items-center gap-3 pb-3 border-b border-[#E3DCC8]">
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#8B641C]">Informasi Program Kemitraan</span>
                <span class="flex-1 h-px bg-gradient-to-r from-[#C89B3C]/50 to-transparent" aria-hidden="true"></span>
            </div>

            <div class="cms-prose">
                {!! $safeContent !!}
            </div>

            <div class="pt-4 border-t border-[#D8E2DE] flex flex-wrap gap-3">
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#116A4B] to-[#15803D] hover:brightness-110 text-white text-xs font-bold shadow-sm transition">
                    Konsultasi via WA ({{ $sponsor->member_code }})
                </a>
                <a href="{{ route('home') }}" class="px-4 py-2.5 rounded-xl border border-[#CAD8D4] bg-white text-[#062C3C] hover:bg-[#F3F8F6] text-xs font-bold transition">
                    &larr; Lihat Produk &amp; Cara Pakai
                </a>
            </div>
        </section>

        <!-- Right Simple Activation Form -->
        <section id="aktivasi" x-data="{ editingRef: false }" class="public-card rounded-2xl overflow-hidden lg:sticky lg:top-24">
            <div class="bg-gradient-to-r from-[#052031] via-[#093640] to-[#0D443B] text-white px-6 py-5 border-b border-[#C89B3C]/40">
                <span class="inline-block text-[11px] font-bold uppercase tracking-wide px-2.5 py-1 rounded-full bg-[#C89B3C]/20 text-amber-200 border border-[#C89B3C]/45 mb-2">
                    Langkah Mudah &bull; 30 Detik
                </span>
                <h2 class="font-display text-xl font-bold text-[#FFFDF7]">Aktivasi Kode Produk &amp; Daftar {{ $labels['member'] }}</h2>
                <p class="text-xs sm:text-sm text-teal-100/90 mt-1">
                    Masukkan kode yang tertempel pada kemasan untuk verifikasi keaslian sekaligus mengaktifkan akun {{ $labels['member'] }} Anda.
                </p>
            </div>

            <div class="p-6 sm:p-7">
                <!-- Active Sponsor / Replica Banner -->
                <div class="rounded-xl bg-[#F6EFE0] border border-[#D8C59B] px-4 py-3 mb-5 flex items-center justify-between gap-3">
                    <div class="text-sm">
                        <span class="block text-[11px] font-semibold uppercase tracking-wide text-[#7B5D1E]">{{ $labels['sponsor'] }} Anda:</span>
                        <strong class="text-[#062C3C]">{{ $sponsor->name }}</strong>
                        <span class="font-mono font-bold text-[#0B5E56]">({{ $sponsor->member_code }})</span>
                    </div>
                    <button type="button" @click="editingRef = !editingRef" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-white border border-[#D8C59B] text-[#062C3C] hover:bg-[#FCFBF7] cursor-pointer">
                        <span x-text="editingRef ? 'Tutup' : 'Ubah'">Ubah</span>
                    </button>
                </div>

                @if($errors->any())
                    <div class="mb-5 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('activation.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div x-show="editingRef" x-cloak class="rounded-xl bg-[#F3F8F6] border border-[#CAD8D4] p-3">
                        <label for="sponsor_code" class="block text-xs font-bold text-[#062C3C] mb-1">ID {{ $labels['sponsor'] }} (Opsional)</label>
                        <input
                            id="sponsor_code"
                            name="sponsor_code"
                            type="text"
                            value="{{ old('sponsor_code', $sponsor->member_code) }}"
                            placeholder="{{ $labels['company_root_code'] ?? 'MBAHKUNG' }}"
                            class="w-full rounded-xl border border-[#C4D3CE] bg-white px-3.5 py-2 text-sm font-mono uppercase focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                        >
                        <p class="text-[11px] text-slate-600 mt-1">Kosongkan untuk mendaftar langsung di bawah {{ $labels['company_root_code'] ?? 'MBAHKUNG' }}.</p>
                    </div>
                    <template x-if="!editingRef">
                        <input type="hidden" name="sponsor_code" value="{{ old('sponsor_code', $sponsor->member_code) }}">
                    </template>

                    <div>
                        <label for="activation_code" class="block text-sm font-bold text-[#062C3C] mb-1">
                            Kode Aktivasi Kemasan <span class="text-red-600">*</span>
                        </label>
                        <input
                            id="activation_code"
                            name="activation_code"
                            type="text"
                            required
                            value="{{ old('activation_code', $prefillCode) }}"
                            placeholder="Contoh: TMK-DEMO-0001"
                            class="w-full rounded-xl border border-[#C4D3CE] bg-white px-3.5 py-2.5 text-sm font-mono uppercase focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                        >
                        <p class="text-xs text-slate-500 mt-1">Tertera pada stiker segel kemasan produk.</p>
                    </div>

                    <div>
                        <label for="name" class="block text-sm font-bold text-[#062C3C] mb-1">
                            Nama Lengkap <span class="text-red-600">*</span>
                        </label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            required
                            autocomplete="name"
                            value="{{ old('name') }}"
                            placeholder="Sesuai nama rekening pencairan"
                            class="w-full rounded-xl border border-[#C4D3CE] bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                        >
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-bold text-[#062C3C] mb-1">
                            Nomor WhatsApp Aktif <span class="text-red-600">*</span>
                        </label>
                        <input
                            id="phone"
                            name="phone"
                            type="tel"
                            required
                            autocomplete="tel"
                            value="{{ old('phone') }}"
                            placeholder="081234567890"
                            class="w-full rounded-xl border border-[#C4D3CE] bg-white px-3.5 py-2.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                        >
                        <p class="text-xs text-slate-500 mt-1">Notifikasi berhasil, ID {{ $labels['member'] }}, &amp; link replika dikirim ke nomor ini.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="email" class="block text-sm font-bold text-[#062C3C] mb-1">
                                Email <span class="text-xs font-normal text-slate-500">(Opsional)</span>
                            </label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                autocomplete="email"
                                value="{{ old('email') }}"
                                placeholder="nama@email.com"
                                class="w-full rounded-xl border border-[#C4D3CE] bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                            >
                        </div>
                        <div>
                            <label for="password" class="block text-sm font-bold text-[#062C3C] mb-1">
                                Kata Sandi <span class="text-xs font-normal text-slate-500">(Opsional)</span>
                            </label>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                autocomplete="new-password"
                                placeholder="Otomatis jika kosong"
                                class="w-full rounded-xl border border-[#C4D3CE] bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                            >
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-[#116A4B] to-[#15803D] hover:brightness-110 text-white font-bold text-sm sm:text-base shadow-md transition cursor-pointer">
                        Aktifkan Produk &amp; Daftar {{ $labels['member'] }} &rarr;
                    </button>
                </form>

                <p class="mt-4 text-center text-xs text-slate-600">
                    Sudah punya akun {{ $labels['member'] }}?
                    <a href="{{ route('login') }}" class="font-bold text-[#0B5E56] hover:underline">Masuk ke Area {{ $labels['member'] }}</a>
                </p>
            </div>
        </section>
    </div>
</main>
@endsection
