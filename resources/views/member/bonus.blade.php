@extends('layouts.member')

@section('title', 'Riwayat Komisi — '.$labels['brand_name'])

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div class="bg-white border border-[#DCE4F0] rounded-2xl p-4 shadow-sm">
        <div class="text-xs font-semibold text-slate-500">Total Sudah Ditransfer</div>
        <div class="text-2xl font-extrabold font-mono text-emerald-700 mt-1">Rp {{ number_format($totalPaid, 0, ',', '.') }}</div>
    </div>
    <div class="bg-white border border-[#DCE4F0] rounded-2xl p-4 shadow-sm">
        <div class="text-xs font-semibold text-slate-500">Menunggu Transfer</div>
        <div class="text-2xl font-extrabold font-mono text-[#0066CC] mt-1">Rp {{ number_format($totalPending, 0, ',', '.') }}</div>
    </div>
</div>

<div class="bg-white border border-[#DCE4F0] rounded-2xl p-5 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <h1 class="text-lg font-extrabold text-[#002B6B]">Riwayat Komisi &amp; Pencairan</h1>
        <div class="flex gap-2 text-xs font-bold">
            <a href="{{ route('member.bonus') }}" class="px-3 py-1.5 rounded-full border {{ $status === '' ? 'bg-[#003D99] text-white border-[#003D99]' : 'bg-slate-50 text-slate-700 border-[#DCE4F0]' }}">Semua</a>
            <a href="{{ route('member.bonus', ['status' => 'pending']) }}" class="px-3 py-1.5 rounded-full border {{ $status === 'pending' ? 'bg-[#003D99] text-white border-[#003D99]' : 'bg-slate-50 text-slate-700 border-[#DCE4F0]' }}">Pending</a>
            <a href="{{ route('member.bonus', ['status' => 'paid']) }}" class="px-3 py-1.5 rounded-full border {{ $status === 'paid' ? 'bg-[#003D99] text-white border-[#003D99]' : 'bg-slate-50 text-slate-700 border-[#DCE4F0]' }}">Dibayar</a>
        </div>
    </div>

    <div class="overflow-x-auto border border-[#DCE4F0] rounded-xl">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#F4F7FB] text-xs uppercase text-slate-600 border-b border-[#DCE4F0]">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Jenis Komisi</th>
                    <th class="px-4 py-3">Dari {{ $labels['member'] }}</th>
                    <th class="px-4 py-3 text-right">Nominal Netto</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Batch Transfer</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#DCE4F0]">
                @forelse($bonuses as $b)
                    <tr>
                        <td class="px-4 py-3 text-xs text-slate-600">{{ $b->bonus_date?->format('d M Y') }}</td>
                        <td class="px-4 py-3 font-semibold text-slate-800">
                            {{ $b->type === 'sponsor' ? $labels['sponsor_bonus'] : $labels['level_bonus'].' (Gen '.$b->generation.')' }}
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <span class="font-mono font-bold text-[#0066CC]">{{ $b->sourceMember?->member_code ?? '-' }}</span>
                            <span class="text-slate-600">{{ $b->sourceMember?->name }}</span>
                        </td>
                        <td class="px-4 py-3 text-right font-mono font-bold text-slate-900">Rp {{ number_format($b->net_amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-block text-xs font-bold px-2.5 py-0.5 rounded-full {{ $b->status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $b->status === 'paid' ? 'Dibayar' : 'Pending' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $b->payoutBatch?->batch_code ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada riwayat komisi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $bonuses->links() }}
    </div>
</div>
@endsection
