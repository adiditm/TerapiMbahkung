@extends('layouts.public')

@section('title', ($page?->title ?: 'Aktivasi & Kemitraan').' — '.$labels['brand_name'])

@section('content')
@php
    $waPhone = \App\Services\PhoneNormalizer::normalize((string) ($sponsor->phone ?? '628110000000'));
    $waText = urlencode("Halo {$sponsor->name} ({$sponsor->member_code}), saya ingin bertanya mengenai aktivasi produk dan kemitraan Terapi Mbahkung.");
    $waUrl = "https://wa.me/{$waPhone}?text={$waText}";
@endphp

<main class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-[1.05fr_0.95fr] gap-6 items-start">
        <!-- Left Partnership CMS Info -->
        <section class="bg-white border border-[#DCE4F0] rounded-2xl overflow-hidden shadow-sm">
            <div class="bg-gradient-to-br from-[#002B6B] via-[#003D99] to-[#0052A3] text-white p-6 sm:p-7">
                <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-[#C89B3C]/20 text-amber-200 border border-[#C89B3C]/40 mb-3">
                    Program {{ $labels['member'] }} Resmi
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight">
                    {{ $page?->title ?: 'Aktivasi Produk & Program Kemitraan' }}
                </h1>
                @if($page?->subtitle)
                    <p class="text-sm text-slate-200 mt-2">{{ $page->subtitle }}</p>
                @endif
            </div>

            <div class="p-6 sm:p-7 space-y-5">
                @if($page && $page->hasAttachment())
                    <div class="rounded-xl bg-[#EBF4FF] border border-[#0066CC]/30 p-4 flex flex-wrap items-center justify-between gap-3">
                        <div class="text-xs font-bold text-[#002B6B]">
                            {{ $page->attachment_label ?: 'Download Dokumen Kemitraan (PDF)' }} ({{ $page->attachmentSizeKb() }} KB)
                        </div>
                        <a href="{{ route('cms.download', $page->slug) }}" class="px-3.5 py-2 rounded-lg bg-[#15803D] text-white text-xs font-bold">
                            Download PDF
                        </a>
                    </div>
                @endif

                <div class="cms-prose">
                    {!! $safeContent !!}
                </div>

                <div class="pt-3 border-t border-[#DCE4F0] flex flex-wrap gap-3">
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="px-4 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white text-xs font-bold">
                        Konsultasi via WA ({{ $sponsor->member_code }})
                    </a>
                    <a href="{{ route('home') }}" class="px-4 py-2.5 rounded-xl border border-[#DCE4F0] text-slate-700 hover:bg-slate-50 text-xs font-bold">
                        &larr; Lihat Produk &amp; Cara Pakai
                    </a>
                </div>
            </div>
        </section>

        <!-- Right Simple Activation Form -->
        <section id="aktivasi" x-data="{ editingRef: false }" class="bg-white border border-[#DCE4F0] rounded-2xl p-6 sm:p-7 shadow-md lg:sticky lg:top-20">
            <div class="mb-5">
                <span class="inline-block text-[11px] font-bold uppercase tracking-wide px-2.5 py-1 rounded-full bg-[#FEF7E6] text-[#926815] border border-[#C89B3C]/40 mb-2">
                    Langkah Mudah &bull; 30 Detik
                </span>
                <h2 class="text-xl font-extrabold text-[#002B6B]">Aktivasi Kode Produk &amp; Daftar {{ $labels['member'] }}</h2>
                <p class="text-sm text-slate-600 mt-1">
                    Masukkan kode yang tertempel pada kemasan untuk verifikasi keaslian sekaligus mengaktifkan akun {{ $labels['member'] }} Anda.
                </p>
            </div>

            <!-- Active Sponsor / Replica Banner -->
            <div class="rounded-xl bg-[#EBF4FF] border border-[#0066CC]/25 px-4 py-3 mb-5 flex items-center justify-between gap-3">
                <div class="text-sm">
                    <span class="block text-[11px] font-semibold uppercase tracking-wide text-slate-500">{{ $labels['sponsor'] }} Anda:</span>
                    <strong class="text-[#002B6B]">{{ $sponsor->name }}</strong>
                    <span class="font-mono font-bold text-[#0066CC]">({{ $sponsor->member_code }})</span>
                </div>
                <button type="button" @click="editingRef = !editingRef" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-white border border-[#DCE4F0] text-[#002B6B] hover:bg-slate-50 cursor-pointer">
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

                <div x-show="editingRef" x-cloak class="rounded-xl bg-slate-50 border border-[#DCE4F0] p-3">
                    <label for="sponsor_code" class="block text-xs font-bold text-slate-700 mb-1">ID {{ $labels['sponsor'] }} (Opsional)</label>
                    <input
                        id="sponsor_code"
                        name="sponsor_code"
                        type="text"
                        value="{{ old('sponsor_code', $sponsor->member_code) }}"
                        placeholder="{{ $labels['company_root_code'] ?? 'MBAHKUNG' }}"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm font-mono uppercase focus:outline-none focus:ring-2 focus:ring-[#0066CC]"
                    >
                    <p class="text-[11px] text-slate-500 mt-1">Kosongkan untuk mendaftar langsung di bawah {{ $labels['company_root_code'] ?? 'MBAHKUNG' }}.</p>
                </div>
                <template x-if="!editingRef">
                    <input type="hidden" name="sponsor_code" value="{{ old('sponsor_code', $sponsor->member_code) }}">
                </template>

                <div>
                    <label for="activation_code" class="block text-sm font-bold text-slate-800 mb-1">
                        Kode Aktivasi Kemasan <span class="text-red-600">*</span>
                    </label>
                    <input
                        id="activation_code"
                        name="activation_code"
                        type="text"
                        required
                        value="{{ old('activation_code', $prefillCode) }}"
                        placeholder="Contoh: TMK-DEMO-0001"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-mono uppercase focus:outline-none focus:ring-2 focus:ring-[#0066CC]"
                    >
                    <p class="text-xs text-slate-500 mt-1">Tertera pada stiker segel kemasan produk.</p>
                </div>

                <div>
                    <label for="name" class="block text-sm font-bold text-slate-800 mb-1">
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
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0066CC]"
                    >
                </div>

                <div>
                    <label for="phone" class="block text-sm font-bold text-slate-800 mb-1">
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
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#0066CC]"
                    >
                    <p class="text-xs text-slate-500 mt-1">Notifikasi berhasil, ID {{ $labels['member'] }}, &amp; link replika dikirim ke nomor ini.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="email" class="block text-sm font-bold text-slate-800 mb-1">
                            Email <span class="text-xs font-normal text-slate-500">(Opsional)</span>
                        </label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            autocomplete="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0066CC]"
                        >
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-bold text-slate-800 mb-1">
                            Kata Sandi <span class="text-xs font-normal text-slate-500">(Opsional)</span>
                        </label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            autocomplete="new-password"
                            placeholder="Otomatis jika kosong"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0066CC]"
                        >
                    </div>
                </div>

                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white font-bold text-sm sm:text-base shadow-sm transition cursor-pointer">
                    Aktifkan Produk &amp; Daftar {{ $labels['member'] }} &rarr;
                </button>
            </form>

            <p class="mt-4 text-center text-xs text-slate-500">
                Sudah punya akun {{ $labels['member'] }}?
                <a href="{{ route('login') }}" class="font-bold text-[#0066CC] hover:underline">Masuk ke Area {{ $labels['member'] }}</a>
            </p>
        </section>
    </div>
</main>
@endsection
