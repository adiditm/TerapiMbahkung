@extends('layouts.admin')

@section('title', 'Report '.$labels['sponsor_bonus'].' — '.$labels['brand_name'])

@section('content')
<div class="bg-white border border-[#DCE4F0] rounded-2xl p-5 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-extrabold text-[#002B6B]">Laporan {{ $labels['sponsor_bonus'] }}</h1>
            <p class="text-xs text-slate-500">Total nominal pada filter aktif: <strong class="font-mono text-[#002B6B]">Rp {{ number_format($totalNominal, 0, ',', '.') }}</strong></p>
        </div>
        <a href="{{ route('admin.reports.sponsor.export', request()->query()) }}" class="px-4 py-2 rounded-xl bg-[#15803D] text-white text-xs font-bold">
            Export CSV / Excel
        </a>
    </div>

    <form action="{{ route('admin.reports.sponsor') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-5 gap-2 mb-4">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari penerima..." class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
        <input type="date" name="from" value="{{ $from }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
        <input type="date" name="to" value="{{ $to }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
        <select name="status" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Status</option>
            <option value="pending" @selected($status === 'pending')>Pending</option>
            <option value="paid" @selected($status === 'paid')>Dibayar</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl bg-[#0066CC] text-white text-sm font-bold cursor-pointer">Filter</button>
    </form>

    <div class="overflow-x-auto border border-[#DCE4F0] rounded-xl">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#F4F7FB] text-xs uppercase text-slate-600 border-b border-[#DCE4F0]">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Penerima</th>
                    <th class="px-4 py-3">Pemicu Aktivasi</th>
                    <th class="px-4 py-3 text-right">Netto</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Batch</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#DCE4F0]">
                @forelse($bonuses as $b)
                    <tr>
                        <td class="px-4 py-3 text-xs">{{ $b->bonus_date?->format('d M Y') }}</td>
                        <td class="px-4 py-3">
                            <span class="font-mono font-bold text-[#0066CC]">{{ $b->recipient?->member_code }}</span>
                            <span class="text-xs text-slate-700">{{ $b->recipient?->name }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <span class="font-mono">{{ $b->sourceMember?->member_code }}</span> &middot; {{ $b->sourceMember?->name }}
                        </td>
                        <td class="px-4 py-3 text-right font-mono font-bold">Rp {{ number_format($b->net_amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $b->status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $b->status === 'paid' ? 'Dibayar' : 'Pending' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $b->payoutBatch?->batch_code ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada data komisi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $bonuses->links() }}</div>
</div>
@endsection
