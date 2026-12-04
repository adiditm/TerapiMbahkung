@extends('layouts.app')

@section('title', 'Aktivasi Berhasil — '.$labels['brand_name'])

@section('body')
@php
    $replicaUrl = rtrim(config('app.url'), '/').'/'.$summary['member_code'];
@endphp
<main class="public-shell min-h-screen flex items-center justify-center px-4 py-10">
    <section x-data="{ copied: false }" class="public-card w-full max-w-xl rounded-2xl overflow-hidden">
        <div class="bg-gradient-to-r from-[#052031] via-[#093640] to-[#0D443B] text-white px-6 py-5 border-b border-[#C89B3C]/45 flex items-start gap-3.5">
            <img src="{{ asset('images/logo-tm.png') }}" alt="{{ $labels['brand_name'] }}" width="40" height="40" class="w-10 h-10 rounded-xl object-cover border border-[#C89B3C]/80 shadow shrink-0 bg-[#0D3B2E] mt-0.5">
            <div>
                <span class="inline-block text-xs font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-200 border border-emerald-400/35 mb-2">
                    Aktivasi Terverifikasi
                </span>
                <h1 class="font-display text-xl sm:text-2xl font-bold text-[#FFFDF7]">Selamat Bergabung, {{ $summary['name'] }}!</h1>
                <p class="text-sm text-teal-100/90 mt-1">Produk {{ $summary['product_name'] }} berhasil diaktifkan.</p>
            </div>
        </div>

        <div class="p-6 space-y-5">
            <div class="rounded-xl bg-[#F3F8F6] border border-[#CAD8D4] p-4 space-y-2.5 text-sm">
                <div class="flex justify-between gap-2">
                    <span class="text-slate-600">ID {{ $labels['member'] }} Anda</span>
                    <strong class="font-mono text-[#062C3C] text-base">{{ $summary['member_code'] }}</strong>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-slate-600">Kata Sandi Login</span>
                    <strong class="font-mono text-slate-900">{{ $summary['plain_password'] }}</strong>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-slate-600">{{ $labels['sponsor'] }}</span>
                    <strong class="text-slate-800">{{ $summary['sponsor_name'] }} ({{ $summary['sponsor_code'] }})</strong>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-slate-600">Status Notifikasi WA</span>
                    <span class="text-xs font-bold px-2.5 py-0.5 rounded-full {{ $summary['wa_status'] === 'failed' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                        {{ $summary['wa_status'] === 'sent' ? 'Terkirim ke WA' : ($summary['wa_status'] === 'simulated' ? 'Tercatat (Simulasi Log)' : 'Menunggu Pengiriman') }}
                    </span>
                </div>
            </div>

            <div class="rounded-xl bg-[#FBF4E4] border border-[#D8C59B] p-4">
                <div class="text-xs font-bold uppercase tracking-wide text-[#7B5D1E] mb-1">URL Website Replika Anda</div>
                <p class="text-xs text-slate-700 mb-2">Bagikan link ini untuk mengundang calon {{ strtolower($labels['member']) }} agar otomatis tercatat di referensi Anda:</p>
                <div class="flex items-center gap-2">
                    <input type="text" readonly value="{{ $replicaUrl }}" class="flex-1 rounded-lg border border-[#D8C59B] bg-white px-3 py-2 text-xs font-mono text-slate-800">
                    <button
                        type="button"
                        @click="navigator.clipboard.writeText('{{ $replicaUrl }}'); copied = true; setTimeout(() => copied = false, 2000)"
                        class="px-3 py-2 rounded-lg bg-[#0B5E56] hover:bg-[#084C45] text-white text-xs font-bold cursor-pointer transition"
                    >
                        <span x-text="copied ? 'Disalin!' : 'Salin Link'">Salin Link</span>
                    </button>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('login') }}" class="flex-1 text-center py-3 px-4 rounded-xl bg-gradient-to-r from-[#116A4B] to-[#15803D] hover:brightness-110 text-white font-bold text-sm shadow-sm transition">
                    Masuk ke Area {{ $labels['member'] }}
                </a>
                <a href="{{ route('home') }}" class="text-center py-3 px-4 rounded-xl border border-[#CAD8D4] bg-white text-[#062C3C] font-semibold text-sm hover:bg-[#F3F8F6] transition">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>
</main>
@endsection
