@extends('layouts.admin')

@section('title', 'Report Transfer Gabungan — '.$labels['brand_name'])

@section('content')
<div x-data="{ selectAll: true }" class="bg-white border border-[#DCE4F0] rounded-2xl p-5 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-extrabold text-[#002B6B]">Rekap Transfer Komisi Gabungan (Pending)</h1>
            <p class="text-xs text-slate-500">Total siap transfer saat ini: <strong class="font-mono text-emerald-700">Rp {{ number_format($totalPendingAmount, 0, ',', '.') }}</strong></p>
        </div>
        <a href="{{ route('admin.reports.transfer.export') }}" class="px-4 py-2 rounded-xl border border-[#DCE4F0] bg-slate-50 hover:bg-slate-100 text-xs font-bold text-[#002B6B]">
            Export CSV Rekap Transfer
        </a>
    </div>

    @if($rows->isEmpty())
        <p class="text-sm text-slate-500 py-6 text-center">Semua komisi sudah ditransfer (tidak ada saldo pending).</p>
    @else
        <form action="{{ route('admin.reports.transfer.mark-paid') }}" method="POST" class="space-y-4">
            @csrf
            <div class="overflow-x-auto border border-[#DCE4F0] rounded-xl">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#F4F7FB] text-xs uppercase text-slate-600 border-b border-[#DCE4F0]">
                        <tr>
                            <th class="px-4 py-3 w-10">
                                <input type="checkbox" x-model="selectAll" class="rounded border-slate-300">
                            </th>
                            <th class="px-4 py-3">{{ $labels['member'] }}</th>
                            <th class="px-4 py-3">Rekening Bank</th>
                            <th class="px-4 py-3 text-right">{{ $labels['sponsor_bonus'] }}</th>
                            @if($levelEnabled)
                                <th class="px-4 py-3 text-right">{{ $labels['level_bonus'] }}</th>
                            @endif
                            <th class="px-4 py-3 text-right">Total Transfer</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#DCE4F0]">
                        @foreach($rows as $row)
                            <tr>
                                <td class="px-4 py-3">
                                    <input type="checkbox" name="user_ids[]" value="{{ $row->user_id }}" :checked="selectAll" class="rounded border-slate-300">
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-mono font-bold text-[#0066CC]">{{ $row->member?->member_code }}</div>
                                    <div class="text-xs font-semibold text-slate-800">{{ $row->member?->name }}</div>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    @if($row->member?->bank_name)
                                        <strong>{{ $row->member->bank_name }}</strong> &middot; <span class="font-mono">{{ $row->member->bank_account_no }}</span>
                                        <div class="text-slate-500">a.n. {{ $row->member->bank_account_name }}</div>
                                    @else
                                        <span class="text-amber-700 font-semibold">Rekening belum diisi</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right font-mono text-xs">Rp {{ number_format((int) $row->sponsor_total, 0, ',', '.') }}</td>
                                @if($levelEnabled)
                                    <td class="px-4 py-3 text-right font-mono text-xs">Rp {{ number_format((int) $row->level_total, 0, ',', '.') }}</td>
                                @endif
                                <td class="px-4 py-3 text-right font-mono font-bold text-emerald-700">Rp {{ number_format((int) $row->grand_total, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center justify-between bg-[#F4F7FB] border border-[#DCE4F0] rounded-xl p-4">
                <input type="text" name="notes" placeholder="Catatan batch transfer (opsional, misal: Transfer Jumat 04 Des)" class="flex-1 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white text-sm font-bold cursor-pointer">
                    Tandai Sudah Ditransfer (Buat Batch)
                </button>
            </div>
        </form>
    @endif
</div>

<!-- Riwayat Batch Transfer -->
<div class="bg-white border border-[#DCE4F0] rounded-2xl p-5 shadow-sm">
    <h2 class="text-base font-extrabold text-[#002B6B] mb-3">Riwayat Batch Transfer</h2>
    <div class="overflow-x-auto border border-[#DCE4F0] rounded-xl">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#F4F7FB] text-xs uppercase text-slate-600 border-b border-[#DCE4F0]">
                <tr>
                    <th class="px-4 py-3">Kode Batch</th>
                    <th class="px-4 py-3">Tanggal Bayar</th>
                    <th class="px-4 py-3">Jumlah Penerima</th>
                    <th class="px-4 py-3 text-right">Total Nominal</th>
                    <th class="px-4 py-3">Catatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#DCE4F0]">
                @forelse($batches as $batch)
                    <tr>
                        <td class="px-4 py-3 font-mono font-bold text-[#002B6B]">{{ $batch->batch_code }}</td>
                        <td class="px-4 py-3 text-xs">{{ $batch->paid_at?->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3 text-xs">{{ $batch->total_members }} {{ strtolower($labels['member']) }}</td>
                        <td class="px-4 py-3 text-right font-mono font-bold">Rp {{ number_format($batch->total_amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-xs text-slate-600">{{ $batch->notes ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada riwayat batch transfer.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
