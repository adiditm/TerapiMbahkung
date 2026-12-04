@extends('layouts.public')

@section('title', ($homePage?->title ?: $labels['brand_name']).' — Aktivasi Kode Produk & Pendaftaran '.$labels['member'])

@section('content')
@php
    $waPhone = \App\Services\PhoneNormalizer::normalize((string) ($sponsor->phone ?? '628110000000'));
    $waText = urlencode("Halo {$sponsor->name} ({$sponsor->member_code}), saya ingin memesan atau berkonsultasi mengenai produk Terapi Mbahkung.");
    $waUrl = "https://wa.me/{$waPhone}?text={$waText}";
@endphp
<main class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-8">
    <div class="grid grid-cols-1 lg:grid-cols-[1.05fr_0.95fr] gap-6 items-start">
        <!-- Left Hero Product Panel -->
        <section class="rounded-2xl bg-gradient-to-br from-[#002B6B] via-[#003D99] to-[#0052A3] text-white p-6 sm:p-8 shadow-lg border border-white/10 flex flex-col justify-between gap-6">
            <div>
                <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-[#C89B3C]/20 text-amber-200 border border-[#C89B3C]/40 mb-4">
                    {{ $labels['brand_tagline'] }}
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight mb-3">
                    {{ $homePage?->title ?: $labels['brand_name'].' — Minyak Herbal Perawatan Pria Dewasa' }}
                </h1>
                <p class="text-sm sm:text-base text-slate-200 leading-relaxed">
                    {{ $homePage?->subtitle ?: 'Racikan herbal tradisional alami untuk kebugaran, kelancaran sirkulasi lokal, dan keharmonisan rumah tangga dengan privasi terjaga.' }}
                </p>

                <div class="mt-6 rounded-2xl bg-[#001B44]/55 border border-white/15 p-4 flex items-center justify-center">
                    <img
                        src="{{ asset('images/produk-utama.png') }}"
                        alt="Produk Resmi {{ $labels['brand_name'] }} dengan stiker kode aktivasi"
                        class="max-h-72 w-auto object-contain rounded-xl drop-shadow-xl"
                    >
                </div>

                @if(!empty($homeSafeContent))
                    <div class="mt-4 text-xs sm:text-sm text-slate-200 leading-relaxed opacity-95">
                        {!! $homeSafeContent !!}
                    </div>
                @endif
            </div>

            <div class="space-y-4">
                <div class="flex flex-wrap gap-2.5">
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white text-xs sm:text-sm font-bold shadow">
                        Pesan / Konsultasi via WA ({{ $sponsor->member_code }})
                    </a>
                    <a href="{{ route('cms.show', 'cara-pakai') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs sm:text-sm font-semibold border border-white/20">
                        Panduan Cara Pakai + PDF
                    </a>
                </div>

                <div class="grid grid-cols-3 gap-3 text-center text-xs">
                    <div class="rounded-xl bg-white/10 border border-white/10 p-3">
                        <div class="font-bold text-amber-200 mb-0.5">Bahan Alami</div>
                        <div class="text-slate-200">Pemakaian Luar</div>
                    </div>
                    <div class="rounded-xl bg-white/10 border border-white/10 p-3">
                        <div class="font-bold text-amber-200 mb-0.5">Privasi Aman</div>
                        <div class="text-slate-200">Kemasan Polos</div>
                    </div>
                    <div class="rounded-xl bg-white/10 border border-white/10 p-3">
                        <div class="font-bold text-amber-200 mb-0.5">Kode Segel</div>
                        <div class="text-slate-200">Cek Keaslian</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Right Simple Activation Form -->
        <section id="aktivasi" x-data="{ editingRef: false }" class="bg-white border border-[#DCE4F0] rounded-2xl p-6 sm:p-7 shadow-md scroll-mt-24">
            <div class="mb-5">
                <span class="inline-block text-[11px] font-bold uppercase tracking-wide px-2.5 py-1 rounded-full bg-[#FEF7E6] text-[#926815] border border-[#C89B3C]/40 mb-2">
                    Langkah Mudah &bull; 30 Detik
                </span>
                <h2 class="text-xl font-extrabold text-[#002B6B]">Aktivasi Kode Produk &amp; Daftar {{ $labels['member'] }}</h2>
                <p class="text-sm text-slate-600 mt-1">
                    Masukkan kode yang tertempel pada kemasan untuk verifikasi keaslian sekaligus aktivasi akun {{ $labels['member'] }} Anda.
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

    <!-- Quick Navigation Cards to CMS Information Pages -->
    @if($navPages->isNotEmpty())
        <section class="pt-2">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-[#002B6B] mb-3">Informasi Lengkap Produk &amp; Kemitraan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($navPages as $nav)
                    <a href="{{ route('cms.show', $nav->slug) }}" class="group bg-white border border-[#DCE4F0] hover:border-[#0066CC] rounded-2xl p-5 shadow-sm transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-[#EBF4FF] text-[#002B6B]">{{ $nav->nav_label }}</span>
                                @if($nav->hasAttachment())
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800">PDF</span>
                                @endif
                            </div>
                            <h3 class="text-sm font-extrabold text-slate-900 group-hover:text-[#0066CC]">{{ $nav->title }}</h3>
                            @if($nav->subtitle)
                                <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $nav->subtitle }}</p>
                            @endif
                        </div>
                        <span class="mt-3 text-xs font-bold text-[#0066CC] group-hover:underline">Baca selengkapnya &rarr;</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</main>
@endsection
