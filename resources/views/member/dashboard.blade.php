@extends('layouts.member')

@section('title', 'Dashboard '.$labels['member'].' — '.$labels['brand_name'])

@section('content')
<!-- Welcome Banner -->
<div class="portal-banner rounded-2xl text-white p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-[#C89B3C]/20 text-amber-200 border border-[#C89B3C]/45 mb-2">
            Selamat Datang di Area {{ $labels['member'] }}
        </span>
        <h1 class="font-display text-2xl sm:text-[1.7rem] font-bold text-[#FFFDF7]">{{ $user->name }}</h1>
        <p class="text-xs sm:text-sm text-teal-100/90 mt-1.5">
            ID {{ $labels['member'] }}:
            <strong class="font-mono text-amber-200 bg-white/10 border border-[#C89B3C]/40 px-2 py-0.5 rounded">{{ $user->member_code }}</strong>
            &bull; Pantau komisi dan pertumbuhan jaringan Anda.
        </p>
    </div>
    <div class="flex flex-wrap gap-2 shrink-0">
        <a href="{{ route('member.network') }}" class="px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/15 border border-[#C89B3C]/40 text-xs font-bold text-amber-100 transition">
            Lihat Jaringan
        </a>
        <a href="{{ route('member.profile') }}" class="px-4 py-2 rounded-xl bg-gradient-to-r from-[#E2C275] to-[#C89B3C] hover:brightness-105 text-[#041826] text-xs font-extrabold shadow-md transition">
            Atur Rekening Bank
        </a>
    </div>
</div>

<!-- KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <div class="portal-card border border-t-[3px] border-t-[#15803D] rounded-2xl p-4">
        <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-slate-600">Total Komisi Diterima</span>
            <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
        </div>
        <div class="text-2xl font-extrabold font-mono tabular-nums text-[#062C3C] mt-2">Rp {{ number_format($totalPaid, 0, ',', '.') }}</div>
        <div class="mt-2"><span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">Sudah Ditransfer</span></div>
    </div>

    <div class="portal-card border border-t-[3px] border-t-[#C89B3C] rounded-2xl p-4">
        <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-slate-600">Komisi Menunggu Transfer</span>
            <span class="w-8 h-8 rounded-lg bg-[#FBF4E4] text-[#8B641C] border border-[#E4D3AA] flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
        </div>
        <div class="text-2xl font-extrabold font-mono tabular-nums text-[#8B641C] mt-2">Rp {{ number_format($totalPending, 0, ',', '.') }}</div>
        <div class="text-xs text-slate-600 mt-2">Menunggu jadwal rekap Admin</div>
    </div>

    <div class="portal-card border border-t-[3px] border-t-[#0F766E] rounded-2xl p-4">
        <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-slate-600">Referensi Langsung (Gen 1)</span>
            <span class="w-8 h-8 rounded-lg bg-[#E9F5F2] text-[#0B5E56] border border-[#C4DED7] flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            </span>
        </div>
        <div class="text-2xl font-extrabold font-mono tabular-nums text-[#062C3C] mt-2">{{ number_format($directCount) }}</div>
        <div class="text-xs text-slate-600 mt-2">Cabang langsung jaringan matahari</div>
    </div>

    <div class="portal-card border border-t-[3px] border-t-[#062C3C] rounded-2xl p-4">
        <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-slate-600">Total {{ $labels['network'] }}</span>
            <span class="w-8 h-8 rounded-lg bg-[#EAF0F4] text-[#062C3C] border border-[#C6D5DF] flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </span>
        </div>
        <div class="text-2xl font-extrabold font-mono tabular-nums text-[#062C3C] mt-2">{{ number_format($totalTeam) }}</div>
        <div class="text-xs text-slate-600 mt-2">Seluruh generasi ({{ count($genSummary) }} tingkat)</div>
    </div>
</div>

<!-- Copyable Replica URL Card -->
<div x-data="{ copied: false }" class="public-dark-card rounded-2xl p-5 sm:p-6 text-white">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="inline-block text-[11px] font-bold uppercase tracking-wider text-amber-300/90 mb-1">Promosi &amp; Undangan Resmi</span>
            <h2 class="font-display text-lg font-bold text-[#FFFDF7]">Link Website Replika Pribadi Anda</h2>
            <p class="text-xs text-teal-100/85 mt-1">Bagikan URL ini ke calon {{ strtolower($labels['member']) }} agar pendaftarannya otomatis terhubung sebagai referensi Anda.</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap shrink-0">
            <a href="https://wa.me/?text={{ urlencode('Yuk gabung Terapi Mbahkung lewat link resmi saya: '.$replicaUrl) }}" target="_blank" rel="noopener" class="px-4 py-2 rounded-xl bg-gradient-to-r from-[#116A4B] to-[#15803D] hover:brightness-110 text-white text-xs font-bold shadow-md border border-emerald-300/30 transition">
                Bagikan ke WhatsApp
            </a>
        </div>
    </div>
    <div class="mt-4 flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
        <input type="text" readonly value="{{ $replicaUrl }}" class="flex-1 rounded-xl border border-[#C89B3C]/45 bg-[#FCFBF7] px-3.5 py-2.5 text-xs sm:text-sm font-mono font-semibold text-[#062C3C]">
        <button
            type="button"
            @click="navigator.clipboard.writeText('{{ $replicaUrl }}'); copied = true; setTimeout(() => copied = false, 2000)"
            class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#E2C275] to-[#C89B3C] hover:brightness-105 text-[#041826] text-xs sm:text-sm font-extrabold cursor-pointer shadow-md transition shrink-0"
        >
            <span x-text="copied ? 'Disalin!' : 'Salin Link'">Salin Link</span>
        </button>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <!-- Generation Summary -->
    <div class="portal-card border rounded-2xl p-5">
        <div class="flex items-center justify-between gap-2 pb-3 mb-4 border-b border-[#E3DCC8]">
            <h2 class="text-base font-bold text-[#062C3C]">Ringkasan {{ $labels['network'] }}</h2>
            <a href="{{ route('member.network') }}" class="text-xs font-bold text-[#0B5E56] hover:underline">Lihat Tabel Lengkap &rarr;</a>
        </div>
        @if(empty($genSummary))
            <p class="text-sm text-slate-600">Belum ada anggota di jaringan Anda. Bagikan link replika Anda untuk mulai membangun tim.</p>
        @else
            <div class="space-y-2.5">
                @foreach($genSummary as $gen => $count)
                    <a href="{{ route('member.network', ['gen' => $gen]) }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-[#F3F8F6] hover:bg-[#E7F2EE] border border-[#CAD8D4] transition">
                        <span class="text-sm font-bold text-[#062C3C]">Generasi {{ $gen }} {{ $gen === 1 ? '(Referensi Langsung)' : '' }}</span>
                        <span class="font-mono text-sm font-bold text-[#0B5E56]">{{ number_format($count) }} {{ $labels['member'] }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Recent Bonuses -->
    <div class="portal-card border rounded-2xl p-5">
        <div class="flex items-center justify-between gap-2 pb-3 mb-4 border-b border-[#E3DCC8]">
            <h2 class="text-base font-bold text-[#062C3C]">Komisi Terbaru</h2>
            <a href="{{ route('member.bonus') }}" class="text-xs font-bold text-[#0B5E56] hover:underline">Semua Riwayat &rarr;</a>
        </div>
        @if($recentBonuses->isEmpty())
            <p class="text-sm text-slate-600">Belum ada catatan komisi.</p>
        @else
            <div class="space-y-2.5">
                @foreach($recentBonuses as $b)
                    <div class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl bg-[#FBF6EA] border border-[#E4D9BD]">
                        <div class="min-w-0">
                            <div class="text-sm font-bold text-[#062C3C] truncate">
                                {{ $b->type === 'sponsor' ? $labels['sponsor_bonus'] : $labels['level_bonus'].' (Gen '.$b->generation.')' }}
                            </div>
                            <div class="text-xs text-slate-600">
                                Dari <span class="font-mono text-[#0B5E56]">{{ $b->sourceMember?->member_code ?? '-' }}</span> &middot; {{ $b->bonus_date?->format('d M Y') }}
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <div class="font-mono text-sm font-bold text-slate-900">Rp {{ number_format($b->net_amount, 0, ',', '.') }}</div>
                            <span class="inline-block text-[10px] font-bold px-2 py-0.5 rounded-full {{ $b->status === 'paid' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-amber-100 text-amber-800 border border-amber-200' }}">
                                {{ $b->status === 'paid' ? 'Dibayar' : 'Pending' }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
