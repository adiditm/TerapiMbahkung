@extends('layouts.member')

@section('title', 'Dashboard '.$labels['member'].' — '.$labels['brand_name'])

@section('content')
<!-- KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <div class="bg-white border border-[#DCE4F0] rounded-2xl p-4 shadow-sm">
        <div class="text-xs font-semibold text-slate-500">Total Komisi Diterima</div>
        <div class="text-2xl font-extrabold font-mono text-slate-900 mt-1">Rp {{ number_format($totalPaid, 0, ',', '.') }}</div>
        <div class="mt-2"><span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800">Sudah Ditransfer</span></div>
    </div>

    <div class="bg-white border border-[#DCE4F0] rounded-2xl p-4 shadow-sm">
        <div class="text-xs font-semibold text-slate-500">Komisi Menunggu Transfer</div>
        <div class="text-2xl font-extrabold font-mono text-[#0066CC] mt-1">Rp {{ number_format($totalPending, 0, ',', '.') }}</div>
        <div class="text-xs text-slate-500 mt-2">Menunggu jadwal rekap Admin</div>
    </div>

    <div class="bg-white border border-[#DCE4F0] rounded-2xl p-4 shadow-sm">
        <div class="text-xs font-semibold text-slate-500">Referensi Langsung (Gen 1)</div>
        <div class="text-2xl font-extrabold font-mono text-slate-900 mt-1">{{ number_format($directCount) }}</div>
        <div class="text-xs text-slate-500 mt-2">Cabang langsung jaringan matahari</div>
    </div>

    <div class="bg-white border border-[#DCE4F0] rounded-2xl p-4 shadow-sm">
        <div class="text-xs font-semibold text-slate-500">Total {{ $labels['network'] }}</div>
        <div class="text-2xl font-extrabold font-mono text-slate-900 mt-1">{{ number_format($totalTeam) }}</div>
        <div class="text-xs text-slate-500 mt-2">Seluruh generasi ({{ count($genSummary) }} tingkat)</div>
    </div>
</div>

<!-- Copyable Replica URL Card -->
<div x-data="{ copied: false }" class="bg-white border border-[#DCE4F0] rounded-2xl p-5 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-base font-extrabold text-[#002B6B]">Link Website Replika Pribadi Anda</h1>
            <p class="text-xs text-slate-500 mt-0.5">Bagikan URL ini ke calon {{ strtolower($labels['member']) }} agar pendaftarannya otomatis terhubung sebagai referensi Anda.</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <a href="https://wa.me/?text={{ urlencode('Yuk gabung Terapi Mbahkung lewat link resmi saya: '.$replicaUrl) }}" target="_blank" rel="noopener" class="px-3.5 py-2 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white text-xs font-bold">
                Bagikan ke WhatsApp
            </a>
        </div>
    </div>
    <div class="mt-3 flex items-center gap-2">
        <input type="text" readonly value="{{ $replicaUrl }}" class="flex-1 rounded-xl border border-[#DCE4F0] bg-[#F4F7FB] px-3.5 py-2 text-xs sm:text-sm font-mono text-[#002B6B]">
        <button
            type="button"
            @click="navigator.clipboard.writeText('{{ $replicaUrl }}'); copied = true; setTimeout(() => copied = false, 2000)"
            class="px-4 py-2 rounded-xl bg-[#0066CC] hover:bg-[#0052A3] text-white text-xs sm:text-sm font-bold cursor-pointer"
        >
            <span x-text="copied ? 'Disalin!' : 'Salin Link'">Salin Link</span>
        </button>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <!-- Generation Summary -->
    <div class="bg-white border border-[#DCE4F0] rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between gap-2 mb-4">
            <h2 class="text-base font-extrabold text-[#002B6B]">Ringkasan {{ $labels['network'] }}</h2>
            <a href="{{ route('member.network') }}" class="text-xs font-bold text-[#0066CC] hover:underline">Lihat Tabel Lengkap &rarr;</a>
        </div>
        @if(empty($genSummary))
            <p class="text-sm text-slate-500">Belum ada anggota di jaringan Anda. Bagikan link replika Anda untuk mulai membangun tim.</p>
        @else
            <div class="space-y-2.5">
                @foreach($genSummary as $gen => $count)
                    <a href="{{ route('member.network', ['gen' => $gen]) }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-[#F4F7FB] hover:bg-[#EBF4FF] border border-[#DCE4F0] transition">
                        <span class="text-sm font-bold text-slate-800">Generasi {{ $gen }} {{ $gen === 1 ? '(Referensi Langsung)' : '' }}</span>
                        <span class="font-mono text-sm font-bold text-[#0066CC]">{{ number_format($count) }} {{ $labels['member'] }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Recent Bonuses -->
    <div class="bg-white border border-[#DCE4F0] rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between gap-2 mb-4">
            <h2 class="text-base font-extrabold text-[#002B6B]">Komisi Terbaru</h2>
            <a href="{{ route('member.bonus') }}" class="text-xs font-bold text-[#0066CC] hover:underline">Semua Riwayat &rarr;</a>
        </div>
        @if($recentBonuses->isEmpty())
            <p class="text-sm text-slate-500">Belum ada catatan komisi.</p>
        @else
            <div class="space-y-2.5">
                @foreach($recentBonuses as $b)
                    <div class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl bg-[#F4F7FB] border border-[#DCE4F0]">
                        <div class="min-w-0">
                            <div class="text-sm font-bold text-slate-800 truncate">
                                {{ $b->type === 'sponsor' ? $labels['sponsor_bonus'] : $labels['level_bonus'].' (Gen '.$b->generation.')' }}
                            </div>
                            <div class="text-xs text-slate-500">
                                Dari <span class="font-mono">{{ $b->sourceMember?->member_code ?? '-' }}</span> &middot; {{ $b->bonus_date?->format('d M Y') }}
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
