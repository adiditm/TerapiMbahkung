@extends('layouts.admin')

@section('title', 'Dashboard Admin — '.$labels['brand_name'])

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <div class="bg-white border border-[#DCE4F0] rounded-2xl p-4 shadow-sm">
        <div class="text-xs font-semibold text-slate-500">Total {{ $labels['member'] }} Aktif</div>
        <div class="text-2xl font-extrabold font-mono text-slate-900 mt-1">{{ number_format($totalMembers) }}</div>
        <div class="text-xs text-slate-500 mt-2">+{{ $todayMembers }} aktivasi hari ini</div>
    </div>

    <div class="bg-white border border-[#DCE4F0] rounded-2xl p-4 shadow-sm">
        <div class="text-xs font-semibold text-slate-500">Stok Kode Produk</div>
        <div class="text-2xl font-extrabold font-mono text-[#0066CC] mt-1">{{ number_format($codesAvailable) }}</div>
        <div class="text-xs text-slate-500 mt-2">{{ number_format($codesUsed) }} kode sudah terpakai</div>
    </div>

    <div class="bg-white border border-[#DCE4F0] rounded-2xl p-4 shadow-sm">
        <div class="text-xs font-semibold text-slate-500">Komisi Siap Transfer</div>
        <div class="text-2xl font-extrabold font-mono text-emerald-700 mt-1">Rp {{ number_format($pendingTransfer, 0, ',', '.') }}</div>
        <div class="text-xs text-slate-500 mt-2">{{ $pendingRecipients }} {{ strtolower($labels['member']) }} menunggu</div>
    </div>

    <div class="bg-white border border-[#DCE4F0] rounded-2xl p-4 shadow-sm">
        <div class="text-xs font-semibold text-slate-500">Total Sudah Ditransfer</div>
        <div class="text-2xl font-extrabold font-mono text-slate-900 mt-1">Rp {{ number_format($totalPaid, 0, ',', '.') }}</div>
        <div class="text-xs text-slate-500 mt-2">Akumulasi payout batch</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <div class="bg-white border border-[#DCE4F0] rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h2 class="text-base font-extrabold text-[#002B6B]">Status Layanan WA Gateway</h2>
                <p class="text-xs text-slate-500">Notifikasi otomatis pasca aktivasi produk</p>
            </div>
            <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800">{{ $waProvider }}</span>
        </div>
        <div class="text-sm space-y-2">
            <div class="flex justify-between"><span>Terkirim / Tercatat Hari Ini</span><strong class="font-mono">{{ $waToday }} pesan</strong></div>
            <div class="flex justify-between"><span>Gagal Hari Ini</span><strong class="font-mono {{ $waFailedToday > 0 ? 'text-red-600' : 'text-emerald-700' }}">{{ $waFailedToday }}</strong></div>
        </div>
        <div class="mt-4">
            <a href="{{ route('admin.wa-logs.index') }}" class="text-xs font-bold text-[#0066CC] hover:underline">Lihat Log Notifikasi WA &rarr;</a>
        </div>
    </div>

    <div class="bg-white border border-[#DCE4F0] rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-base font-extrabold text-[#002B6B]">Ringkasan Rules Aktif</h2>
            <a href="{{ route('admin.rules.edit') }}" class="text-xs font-bold text-[#0066CC] hover:underline">Ubah Setting &rarr;</a>
        </div>
        <div class="text-sm space-y-2">
            <div class="flex justify-between"><span>Top ID Perusahaan</span><strong class="font-mono">{{ $labels['company_root_code'] }}</strong></div>
            <div class="flex justify-between"><span>{{ $labels['sponsor_bonus'] }}</span><strong class="font-mono">Rp {{ number_format($sponsorBonusAmount, 0, ',', '.') }}</strong></div>
            <div class="flex justify-between"><span>Bonus Level / Generasi</span><span class="font-bold {{ $levelEnabled ? 'text-emerald-700' : 'text-slate-500' }}">{{ $levelEnabled ? 'Aktif' : 'Disembunyikan' }}</span></div>
            <div class="flex justify-between"><span>Visual Pohon Matahari</span><span class="font-bold {{ $visualEnabled ? 'text-emerald-700' : 'text-slate-500' }}">{{ $visualEnabled ? 'Aktif' : 'Disembunyikan (Tabel Saja)' }}</span></div>
        </div>
    </div>
</div>

<div class="bg-white border border-[#DCE4F0] rounded-2xl p-5 shadow-sm">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-base font-extrabold text-[#002B6B]">Aktivasi {{ $labels['member'] }} Terbaru</h2>
        <a href="{{ route('admin.members.index') }}" class="text-xs font-bold text-[#0066CC] hover:underline">Semua {{ $labels['member'] }} &rarr;</a>
    </div>
    <div class="overflow-x-auto border border-[#DCE4F0] rounded-xl">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#F4F7FB] text-xs uppercase text-slate-600 border-b border-[#DCE4F0]">
                <tr>
                    <th class="px-4 py-3">ID {{ $labels['member'] }}</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">{{ $labels['sponsor'] }}</th>
                    <th class="px-4 py-3">Tanggal Aktivasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#DCE4F0]">
                @foreach($recentMembers as $m)
                    <tr>
                        <td class="px-4 py-3 font-mono font-bold text-[#0066CC]">
                            <a href="{{ route('admin.members.show', $m) }}" class="hover:underline">{{ $m->member_code }}</a>
                        </td>
                        <td class="px-4 py-3 font-semibold">{{ $m->name }}</td>
                        <td class="px-4 py-3 text-xs text-slate-600">
                            {{ $m->networkNode?->sponsor?->name ?? '-' }}
                            <span class="font-mono">({{ $m->networkNode?->sponsor?->member_code ?? '-' }})</span>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $m->activated_at?->format('d M Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
