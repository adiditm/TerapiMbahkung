@extends('layouts.admin')

@section('title', 'Dashboard Admin — '.$labels['brand_name'])

@section('content')
<!-- Admin Overview Banner -->
<div class="portal-banner rounded-2xl text-white p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-[#C89B3C]/20 text-amber-200 border border-[#C89B3C]/45 mb-2">
            Ringkasan Operasional
        </span>
        <h1 class="font-display text-2xl sm:text-[1.7rem] font-bold text-[#FFFDF7]">Panel Kontrol {{ $labels['brand_name'] }}</h1>
        <p class="text-xs sm:text-sm text-teal-100/90 mt-1">Kelola stok kode aktivasi, jaringan {{ strtolower($labels['member']) }}, komisi, dan konten CMS.</p>
    </div>
    <div class="flex flex-wrap gap-2 shrink-0">
        <a href="{{ route('admin.codes.index') }}" class="px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/15 border border-[#C89B3C]/40 text-xs font-bold text-amber-100 transition">
            Generate Kode
        </a>
        <a href="{{ route('admin.cms.index') }}" class="px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/15 border border-[#C89B3C]/40 text-xs font-bold text-amber-100 transition">
            Kelola CMS
        </a>
        <a href="{{ route('admin.reports.transfer') }}" class="px-4 py-2 rounded-xl bg-gradient-to-r from-[#E2C275] to-[#C89B3C] hover:brightness-105 text-[#041826] text-xs font-extrabold shadow-md transition">
            Rekap Transfer
        </a>
    </div>
</div>

<!-- KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <div class="portal-card border border-t-[3px] border-t-[#C89B3C] rounded-2xl p-4">
        <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-slate-600">Total {{ $labels['member'] }} Aktif</span>
            <span class="w-8 h-8 rounded-lg bg-[#FBF4E4] text-[#8B641C] border border-[#E4D3AA] flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </span>
        </div>
        <div class="text-2xl font-extrabold font-mono tabular-nums text-[#062C3C] mt-2">{{ number_format($totalMembers) }}</div>
        <div class="text-xs text-[#0B5E56] font-semibold mt-2">+{{ $todayMembers }} aktivasi hari ini</div>
    </div>

    <div class="portal-card border border-t-[3px] border-t-[#0F766E] rounded-2xl p-4">
        <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-slate-600">Stok Kode Produk</span>
            <span class="w-8 h-8 rounded-lg bg-[#E9F5F2] text-[#0B5E56] border border-[#C4DED7] flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            </span>
        </div>
        <div class="text-2xl font-extrabold font-mono tabular-nums text-[#0B5E56] mt-2">{{ number_format($codesAvailable) }}</div>
        <div class="text-xs text-slate-600 mt-2">{{ number_format($codesUsed) }} kode sudah terpakai</div>
    </div>

    <div class="portal-card border border-t-[3px] border-t-[#15803D] rounded-2xl p-4">
        <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-slate-600">Komisi Siap Transfer</span>
            <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
        </div>
        <div class="text-2xl font-extrabold font-mono tabular-nums text-emerald-700 mt-2">Rp {{ number_format($pendingTransfer, 0, ',', '.') }}</div>
        <div class="text-xs text-slate-600 mt-2">{{ $pendingRecipients }} {{ strtolower($labels['member']) }} menunggu</div>
    </div>

    <div class="portal-card border border-t-[3px] border-t-[#062C3C] rounded-2xl p-4">
        <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-slate-600">Total Sudah Ditransfer</span>
            <span class="w-8 h-8 rounded-lg bg-[#EAF0F4] text-[#062C3C] border border-[#C6D5DF] flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
        </div>
        <div class="text-2xl font-extrabold font-mono tabular-nums text-[#062C3C] mt-2">Rp {{ number_format($totalPaid, 0, ',', '.') }}</div>
        <div class="text-xs text-slate-600 mt-2">Akumulasi payout batch</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <div class="portal-card border rounded-2xl p-5">
        <div class="flex items-center justify-between pb-3 mb-3 border-b border-[#E3DCC8]">
            <div>
                <h2 class="text-base font-bold text-[#062C3C]">Status Layanan WA Gateway</h2>
                <p class="text-xs text-slate-600">Notifikasi otomatis pasca aktivasi produk</p>
            </div>
            <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">{{ $waProvider }}</span>
        </div>
        <div class="text-sm space-y-2.5">
            <div class="flex justify-between px-3 py-2 rounded-xl bg-[#F3F8F6] border border-[#DCE8E4]"><span>Terkirim / Tercatat Hari Ini</span><strong class="font-mono text-[#062C3C]">{{ $waToday }} pesan</strong></div>
            <div class="flex justify-between px-3 py-2 rounded-xl bg-[#FBF6EA] border border-[#E8DEC4]"><span>Gagal Hari Ini</span><strong class="font-mono {{ $waFailedToday > 0 ? 'text-red-600' : 'text-emerald-700' }}">{{ $waFailedToday }}</strong></div>
        </div>
        <div class="mt-4">
            <a href="{{ route('admin.wa-logs.index') }}" class="text-xs font-bold text-[#0B5E56] hover:underline">Lihat Log Notifikasi WA &rarr;</a>
        </div>
    </div>

    <div class="portal-card border rounded-2xl p-5">
        <div class="flex items-center justify-between pb-3 mb-3 border-b border-[#E3DCC8]">
            <h2 class="text-base font-bold text-[#062C3C]">Ringkasan Rules Aktif</h2>
            <a href="{{ route('admin.rules.edit') }}" class="text-xs font-bold text-[#0B5E56] hover:underline">Ubah Setting &rarr;</a>
        </div>
        <div class="text-sm space-y-2">
            <div class="flex justify-between px-3 py-1.5 rounded-lg bg-[#F3F8F6] border border-[#DCE8E4]"><span>Top ID Perusahaan</span><strong class="font-mono text-[#0B5E56]">{{ $labels['company_root_code'] }}</strong></div>
            <div class="flex justify-between px-3 py-1.5 rounded-lg bg-[#FBF6EA] border border-[#E8DEC4]"><span>{{ $labels['sponsor_bonus'] }}</span><strong class="font-mono text-emerald-700">Rp {{ number_format($sponsorBonusAmount, 0, ',', '.') }}</strong></div>
            <div class="flex justify-between px-3 py-1.5 rounded-lg bg-[#F3F8F6] border border-[#DCE8E4]"><span>Bonus Level / Generasi</span><span class="font-bold {{ $levelEnabled ? 'text-emerald-700' : 'text-slate-500' }}">{{ $levelEnabled ? 'Aktif' : 'Disembunyikan' }}</span></div>
            <div class="flex justify-between px-3 py-1.5 rounded-lg bg-[#FBF6EA] border border-[#E8DEC4]"><span>Visual Pohon Matahari</span><span class="font-bold {{ $visualEnabled ? 'text-emerald-700' : 'text-slate-500' }}">{{ $visualEnabled ? 'Aktif' : 'Disembunyikan (Tabel Saja)' }}</span></div>
        </div>
    </div>
</div>

<div class="portal-card border rounded-2xl p-5">
    <div class="flex items-center justify-between pb-3 mb-4 border-b border-[#E3DCC8]">
        <h2 class="text-base font-bold text-[#062C3C]">Aktivasi {{ $labels['member'] }} Terbaru</h2>
        <a href="{{ route('admin.members.index') }}" class="text-xs font-bold text-[#0B5E56] hover:underline">Semua {{ $labels['member'] }} &rarr;</a>
    </div>
    <div tabindex="0" role="region" aria-label="Aktivasi Mitra Terbaru" class="overflow-x-auto border border-[#CAD8D4] rounded-xl">
        <table class="w-full text-sm text-left">
            <thead class="text-xs uppercase border-b">
                <tr>
                    <th class="px-4 py-3">ID {{ $labels['member'] }}</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">{{ $labels['sponsor'] }}</th>
                    <th class="px-4 py-3">Tanggal Aktivasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E3ECE8]">
                @foreach($recentMembers as $m)
                    <tr>
                        <td class="px-4 py-3 font-mono font-bold text-[#0B5E56]">
                            <a href="{{ route('admin.members.show', $m) }}" class="hover:underline">{{ $m->member_code }}</a>
                        </td>
                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $m->name }}</td>
                        <td class="px-4 py-3 text-xs text-slate-600">
                            {{ $m->networkNode?->sponsor?->name ?? '-' }}
                            <span class="font-mono text-[#8B641C]">({{ $m->networkNode?->sponsor?->member_code ?? '-' }})</span>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600">{{ $m->activated_at?->format('d M Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
