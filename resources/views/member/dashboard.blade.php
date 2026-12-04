@extends('layouts.member')

@section('title', 'Dashboard '.$labels['member'].' — '.$labels['brand_name'])

@section('content')
<!-- Welcome Banner -->
<div class="rounded-2xl bg-gradient-to-r from-[#073352] via-[#0B5A6E] to-[#0F766E] text-white p-5 sm:p-6 shadow-md border border-teal-400/20 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <div class="text-xs font-bold uppercase tracking-wider text-teal-200">Selamat Datang di Area {{ $labels['member'] }}</div>
        <h1 class="text-xl sm:text-2xl font-extrabold mt-0.5">{{ $user->name }}</h1>
        <p class="text-xs text-teal-100 mt-1">ID {{ $labels['member'] }}: <strong class="font-mono text-white">{{ $user->member_code }}</strong> &bull; Pantau komisi dan pertumbuhan jaringan Anda.</p>
    </div>
    <div class="flex flex-wrap gap-2 shrink-0">
        <a href="{{ route('member.network') }}" class="px-3.5 py-2 rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-xs font-bold text-white transition">
            Lihat Jaringan
        </a>
        <a href="{{ route('member.profile') }}" class="px-3.5 py-2 rounded-xl bg-white text-[#062F4F] hover:bg-teal-50 text-xs font-bold shadow-sm transition">
            Atur Rekening Bank
        </a>
    </div>
</div>

<!-- KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <div class="portal-card bg-white border border-[#C5E1E5] border-t-4 border-t-emerald-600 rounded-2xl p-4 shadow-sm">
        <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-slate-600">Total Komisi Diterima</span>
            <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
        </div>
        <div class="text-2xl font-extrabold font-mono text-[#063954] mt-2">Rp {{ number_format($totalPaid, 0, ',', '.') }}</div>
        <div class="mt-2"><span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">Sudah Ditransfer</span></div>
    </div>

    <div class="portal-card bg-white border border-[#C5E1E5] border-t-4 border-t-sky-600 rounded-2xl p-4 shadow-sm">
        <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-slate-600">Komisi Menunggu Transfer</span>
            <span class="w-8 h-8 rounded-lg bg-sky-50 text-sky-700 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
        </div>
        <div class="text-2xl font-extrabold font-mono text-[#0369A1] mt-2">Rp {{ number_format($totalPending, 0, ',', '.') }}</div>
        <div class="text-xs text-slate-500 mt-2">Menunggu jadwal rekap Admin</div>
    </div>

    <div class="portal-card bg-white border border-[#C5E1E5] border-t-4 border-t-teal-600 rounded-2xl p-4 shadow-sm">
        <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-slate-600">Referensi Langsung (Gen 1)</span>
            <span class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            </span>
        </div>
        <div class="text-2xl font-extrabold font-mono text-[#063954] mt-2">{{ number_format($directCount) }}</div>
        <div class="text-xs text-slate-500 mt-2">Cabang langsung jaringan matahari</div>
    </div>

    <div class="portal-card bg-white border border-[#C5E1E5] border-t-4 border-t-blue-700 rounded-2xl p-4 shadow-sm">
        <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-slate-600">Total {{ $labels['network'] }}</span>
            <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </span>
        </div>
        <div class="text-2xl font-extrabold font-mono text-[#063954] mt-2">{{ number_format($totalTeam) }}</div>
        <div class="text-xs text-slate-500 mt-2">Seluruh generasi ({{ count($genSummary) }} tingkat)</div>
    </div>
</div>

<!-- Copyable Replica URL Card -->
<div x-data="{ copied: false }" class="rounded-2xl bg-gradient-to-r from-[#E6F7F4] to-[#EBF5FF] border border-teal-300/70 p-5 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-base font-extrabold text-[#063954]">Link Website Replika Pribadi Anda</h2>
            <p class="text-xs text-slate-600 mt-0.5">Bagikan URL ini ke calon {{ strtolower($labels['member']) }} agar pendaftarannya otomatis terhubung sebagai referensi Anda.</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <a href="https://wa.me/?text={{ urlencode('Yuk gabung Terapi Mbahkung lewat link resmi saya: '.$replicaUrl) }}" target="_blank" rel="noopener" class="px-3.5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow-sm transition">
                Bagikan ke WhatsApp
            </a>
        </div>
    </div>
    <div class="mt-3 flex items-center gap-2">
        <input type="text" readonly value="{{ $replicaUrl }}" class="flex-1 rounded-xl border border-teal-300/80 bg-white px-3.5 py-2 text-xs sm:text-sm font-mono font-semibold text-[#063954]">
        <button
            type="button"
            @click="navigator.clipboard.writeText('{{ $replicaUrl }}'); copied = true; setTimeout(() => copied = false, 2000)"
            class="px-4 py-2 rounded-xl bg-gradient-to-r from-[#0369A1] to-[#0F766E] hover:from-[#075985] hover:to-[#115E59] text-white text-xs sm:text-sm font-bold cursor-pointer shadow-sm transition"
        >
            <span x-text="copied ? 'Disalin!' : 'Salin Link'">Salin Link</span>
        </button>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <!-- Generation Summary -->
    <div class="portal-card bg-white border border-[#C5E1E5] rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between gap-2 mb-4">
            <h2 class="text-base font-extrabold text-[#063954]">Ringkasan {{ $labels['network'] }}</h2>
            <a href="{{ route('member.network') }}" class="text-xs font-bold text-[#0F766E] hover:underline">Lihat Tabel Lengkap &rarr;</a>
        </div>
        @if(empty($genSummary))
            <p class="text-sm text-slate-500">Belum ada anggota di jaringan Anda. Bagikan link replika Anda untuk mulai membangun tim.</p>
        @else
            <div class="space-y-2.5">
                @foreach($genSummary as $gen => $count)
                    <a href="{{ route('member.network', ['gen' => $gen]) }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-[#F0FAF8] hover:bg-[#E0F5F2] border border-[#C5E1E5] transition">
                        <span class="text-sm font-bold text-[#063954]">Generasi {{ $gen }} {{ $gen === 1 ? '(Referensi Langsung)' : '' }}</span>
                        <span class="font-mono text-sm font-bold text-[#0F766E]">{{ number_format($count) }} {{ $labels['member'] }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Recent Bonuses -->
    <div class="portal-card bg-white border border-[#C5E1E5] rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between gap-2 mb-4">
            <h2 class="text-base font-extrabold text-[#063954]">Komisi Terbaru</h2>
            <a href="{{ route('member.bonus') }}" class="text-xs font-bold text-[#0F766E] hover:underline">Semua Riwayat &rarr;</a>
        </div>
        @if($recentBonuses->isEmpty())
            <p class="text-sm text-slate-500">Belum ada catatan komisi.</p>
        @else
            <div class="space-y-2.5">
                @foreach($recentBonuses as $b)
                    <div class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl bg-[#F3F9FC] border border-[#C5E1E5]">
                        <div class="min-w-0">
                            <div class="text-sm font-bold text-[#063954] truncate">
                                {{ $b->type === 'sponsor' ? $labels['sponsor_bonus'] : $labels['level_bonus'].' (Gen '.$b->generation.')' }}
                            </div>
                            <div class="text-xs text-slate-500">
                                Dari <span class="font-mono text-[#0369A1]">{{ $b->sourceMember?->member_code ?? '-' }}</span> &middot; {{ $b->bonus_date?->format('d M Y') }}
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <div class="font-mono text-sm font-bold text-slate-900">Rp {{ number_format($b->net_amount, 0, ',', '.') }}</div>
                            <span class="inline-block text-[10px] font-bold px-2 py-0.5 rounded-full {{ $b->status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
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
