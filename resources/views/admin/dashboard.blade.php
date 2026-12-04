@extends('layouts.admin')

@section('title', 'Dashboard Admin — '.$labels['brand_name'])

@section('content')
<!-- Admin Overview Banner -->
<div class="rounded-2xl bg-gradient-to-r from-[#073352] via-[#0B5A6E] to-[#0F766E] text-white p-5 sm:p-6 shadow-md border border-teal-400/20 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <div class="text-xs font-bold uppercase tracking-wider text-teal-200">Ringkasan Operasional</div>
        <h1 class="text-xl sm:text-2xl font-extrabold mt-0.5">Panel Kontrol {{ $labels['brand_name'] }}</h1>
        <p class="text-xs text-teal-100 mt-1">Kelola stok kode aktivasi, jaringan {{ strtolower($labels['member']) }}, komisi, dan konten CMS.</p>
    </div>
    <div class="flex flex-wrap gap-2 shrink-0">
        <a href="{{ route('admin.codes.index') }}" class="px-3.5 py-2 rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-xs font-bold text-white transition">
            Generate Kode
        </a>
        <a href="{{ route('admin.cms.index') }}" class="px-3.5 py-2 rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-xs font-bold text-white transition">
            Kelola CMS
        </a>
        <a href="{{ route('admin.reports.transfer') }}" class="px-3.5 py-2 rounded-xl bg-white text-[#062F4F] hover:bg-teal-50 text-xs font-bold shadow-sm transition">
            Rekap Transfer
        </a>
    </div>
</div>

<!-- KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <div class="portal-card bg-white border border-[#C5E1E5] border-t-4 border-t-teal-600 rounded-2xl p-4 shadow-sm">
        <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-slate-600">Total {{ $labels['member'] }} Aktif</span>
            <span class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </span>
        </div>
        <div class="text-2xl font-extrabold font-mono text-[#063954] mt-2">{{ number_format($totalMembers) }}</div>
        <div class="text-xs text-teal-700 font-semibold mt-2">+{{ $todayMembers }} aktivasi hari ini</div>
    </div>

    <div class="portal-card bg-white border border-[#C5E1E5] border-t-4 border-t-sky-600 rounded-2xl p-4 shadow-sm">
        <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-slate-600">Stok Kode Produk</span>
            <span class="w-8 h-8 rounded-lg bg-sky-50 text-sky-700 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            </span>
        </div>
        <div class="text-2xl font-extrabold font-mono text-[#0369A1] mt-2">{{ number_format($codesAvailable) }}</div>
        <div class="text-xs text-slate-500 mt-2">{{ number_format($codesUsed) }} kode sudah terpakai</div>
    </div>

    <div class="portal-card bg-white border border-[#C5E1E5] border-t-4 border-t-emerald-600 rounded-2xl p-4 shadow-sm">
        <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-slate-600">Komisi Siap Transfer</span>
            <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
        </div>
        <div class="text-2xl font-extrabold font-mono text-emerald-700 mt-2">Rp {{ number_format($pendingTransfer, 0, ',', '.') }}</div>
        <div class="text-xs text-slate-500 mt-2">{{ $pendingRecipients }} {{ strtolower($labels['member']) }} menunggu</div>
    </div>

    <div class="portal-card bg-white border border-[#C5E1E5] border-t-4 border-t-blue-700 rounded-2xl p-4 shadow-sm">
        <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-slate-600">Total Sudah Ditransfer</span>
            <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
        </div>
        <div class="text-2xl font-extrabold font-mono text-[#063954] mt-2">Rp {{ number_format($totalPaid, 0, ',', '.') }}</div>
        <div class="text-xs text-slate-500 mt-2">Akumulasi payout batch</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <div class="portal-card bg-white border border-[#C5E1E5] rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h2 class="text-base font-extrabold text-[#063954]">Status Layanan WA Gateway</h2>
                <p class="text-xs text-slate-500">Notifikasi otomatis pasca aktivasi produk</p>
            </div>
            <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">{{ $waProvider }}</span>
        </div>
        <div class="text-sm space-y-2.5">
            <div class="flex justify-between px-3 py-2 rounded-xl bg-[#F0FAF8]"><span>Terkirim / Tercatat Hari Ini</span><strong class="font-mono text-[#063954]">{{ $waToday }} pesan</strong></div>
            <div class="flex justify-between px-3 py-2 rounded-xl bg-[#F3F9FC]"><span>Gagal Hari Ini</span><strong class="font-mono {{ $waFailedToday > 0 ? 'text-red-600' : 'text-emerald-700' }}">{{ $waFailedToday }}</strong></div>
        </div>
        <div class="mt-4">
            <a href="{{ route('admin.wa-logs.index') }}" class="text-xs font-bold text-[#0F766E] hover:underline">Lihat Log Notifikasi WA &rarr;</a>
        </div>
    </div>

    <div class="portal-card bg-white border border-[#C5E1E5] rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-base font-extrabold text-[#063954]">Ringkasan Rules Aktif</h2>
            <a href="{{ route('admin.rules.edit') }}" class="text-xs font-bold text-[#0F766E] hover:underline">Ubah Setting &rarr;</a>
        </div>
        <div class="text-sm space-y-2">
            <div class="flex justify-between px-3 py-1.5 rounded-lg bg-[#F0FAF8]"><span>Top ID Perusahaan</span><strong class="font-mono text-[#0369A1]">{{ $labels['company_root_code'] }}</strong></div>
            <div class="flex justify-between px-3 py-1.5 rounded-lg bg-[#F3F9FC]"><span>{{ $labels['sponsor_bonus'] }}</span><strong class="font-mono text-emerald-700">Rp {{ number_format($sponsorBonusAmount, 0, ',', '.') }}</strong></div>
            <div class="flex justify-between px-3 py-1.5 rounded-lg bg-[#F0FAF8]"><span>Bonus Level / Generasi</span><span class="font-bold {{ $levelEnabled ? 'text-emerald-700' : 'text-slate-500' }}">{{ $levelEnabled ? 'Aktif' : 'Disembunyikan' }}</span></div>
            <div class="flex justify-between px-3 py-1.5 rounded-lg bg-[#F3F9FC]"><span>Visual Pohon Matahari</span><span class="font-bold {{ $visualEnabled ? 'text-emerald-700' : 'text-slate-500' }}">{{ $visualEnabled ? 'Aktif' : 'Disembunyikan (Tabel Saja)' }}</span></div>
        </div>
    </div>
</div>

<div class="portal-card bg-white border border-[#C5E1E5] rounded-2xl p-5 shadow-sm">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-base font-extrabold text-[#063954]">Aktivasi {{ $labels['member'] }} Terbaru</h2>
        <a href="{{ route('admin.members.index') }}" class="text-xs font-bold text-[#0F766E] hover:underline">Semua {{ $labels['member'] }} &rarr;</a>
    </div>
    <div class="overflow-x-auto border border-[#C5E1E5] rounded-xl">
        <table class="w-full text-sm text-left">
            <thead class="text-xs uppercase border-b">
                <tr>
                    <th class="px-4 py-3">ID {{ $labels['member'] }}</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">{{ $labels['sponsor'] }}</th>
                    <th class="px-4 py-3">Tanggal Aktivasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#DCEFF2]">
                @foreach($recentMembers as $m)
                    <tr>
                        <td class="px-4 py-3 font-mono font-bold text-[#0369A1]">
                            <a href="{{ route('admin.members.show', $m) }}" class="hover:underline">{{ $m->member_code }}</a>
                        </td>
                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $m->name }}</td>
                        <td class="px-4 py-3 text-xs text-slate-600">
                            {{ $m->networkNode?->sponsor?->name ?? '-' }}
                            <span class="font-mono text-[#0F766E]">({{ $m->networkNode?->sponsor?->member_code ?? '-' }})</span>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $m->activated_at?->format('d M Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
