@extends('layouts.admin')

@section('title', 'Kode Aktivasi Produk — '.$labels['brand_name'])

@section('content')
<!-- Batch Generator -->
<div class="bg-white border border-[#DCE4F0] rounded-2xl p-5 shadow-sm">
    <h1 class="text-lg font-extrabold text-[#002B6B]">Generator Kode Stiker Produk</h1>
    <p class="text-xs text-slate-500 mt-0.5 mb-4">Generate batch kode unik untuk dicetak di kemasan lalu export ke CSV.</p>

    <form action="{{ route('admin.codes.generate') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
        @csrf
        <div>
            <label for="quantity" class="block text-xs font-bold text-slate-700 mb-1">Jumlah Kode</label>
            <input id="quantity" name="quantity" type="number" min="1" max="1000" value="50" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
        </div>
        <div>
            <label for="batch_name" class="block text-xs font-bold text-slate-700 mb-1">Nama Batch</label>
            <input id="batch_name" name="batch_name" type="text" value="BATCH-{{ now()->format('ym') }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label for="product_name" class="block text-xs font-bold text-slate-700 mb-1">Nama Produk</label>
            <input id="product_name" name="product_name" type="text" value="Minyak Terapi Mbahkung 60ml" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label for="omzet_value" class="block text-xs font-bold text-slate-700 mb-1">Nilai Omzet (Rp)</label>
            <input id="omzet_value" name="omzet_value" type="number" min="0" value="350000" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
        </div>
        <button type="submit" class="py-2.5 px-4 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white text-sm font-bold cursor-pointer">
            + Generate Batch
        </button>
    </form>
</div>

<!-- Code List -->
<div class="bg-white border border-[#DCE4F0] rounded-2xl p-5 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <form action="{{ route('admin.codes.index') }}" method="GET" class="flex flex-wrap gap-2 flex-1">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari kode atau batch..." class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <select name="status" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua Status</option>
                <option value="available" @selected($status === 'available')>Tersedia</option>
                <option value="used" @selected($status === 'used')>Terpakai</option>
                <option value="revoked" @selected($status === 'revoked')>Nonaktif</option>
            </select>
            <select name="batch" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua Batch</option>
                @foreach($batches as $b)
                    <option value="{{ $b }}" @selected($batch === $b)>{{ $b }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#0066CC] text-white text-sm font-bold cursor-pointer">Filter</button>
        </form>

        <a href="{{ route('admin.codes.export', ['status' => $status ?: 'available', 'batch' => $batch]) }}" class="px-4 py-2 rounded-xl border border-[#DCE4F0] bg-slate-50 hover:bg-slate-100 text-xs font-bold text-[#002B6B]">
            Export CSV Stiker
        </a>
    </div>

    <div class="overflow-x-auto border border-[#DCE4F0] rounded-xl">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#F4F7FB] text-xs uppercase text-slate-600 border-b border-[#DCE4F0]">
                <tr>
                    <th class="px-4 py-3">Kode Produk</th>
                    <th class="px-4 py-3">Batch</th>
                    <th class="px-4 py-3 text-right">Omzet</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Dipakai Oleh</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#DCE4F0]">
                @forelse($codes as $c)
                    <tr>
                        <td class="px-4 py-3 font-mono font-bold text-[#002B6B]">{{ $c->code }}</td>
                        <td class="px-4 py-3 text-xs">{{ $c->batch_name }}</td>
                        <td class="px-4 py-3 text-right font-mono text-xs">Rp {{ number_format($c->omzet_value, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <span class="text-xs font-bold px-2.5 py-0.5 rounded-full {{ $c->status === 'available' ? 'bg-emerald-100 text-emerald-800' : ($c->status === 'used' ? 'bg-slate-100 text-slate-700' : 'bg-red-100 text-red-700') }}">
                                {{ $c->status === 'available' ? 'Tersedia' : ($c->status === 'used' ? 'Terpakai' : 'Nonaktif') }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            @if($c->usedBy)
                                <span class="font-mono font-bold">{{ $c->usedBy->member_code }}</span> &middot; {{ $c->usedBy->name }}
                            @else
                                —
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            @if($c->status !== 'used')
                                <form action="{{ route('admin.codes.revoke', $c) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs font-bold {{ $c->status === 'revoked' ? 'text-emerald-700' : 'text-red-600' }} hover:underline cursor-pointer">
                                        {{ $c->status === 'revoked' ? 'Aktifkan' : 'Nonaktifkan' }}
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada kode aktivasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $codes->links() }}</div>
</div>
@endsection
