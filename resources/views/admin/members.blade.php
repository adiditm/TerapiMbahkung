@extends('layouts.admin')

@section('title', 'Data '.$labels['member'].' — '.$labels['brand_name'])

@section('content')
<div class="bg-white border border-[#DCE4F0] rounded-2xl p-5 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <h1 class="text-lg font-extrabold text-[#002B6B]">Daftar {{ $labels['member'] }} Terdaftar</h1>
        <form action="{{ route('admin.members.index') }}" method="GET" class="flex gap-2">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari ID, nama, atau WA..." class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#0066CC] text-white text-sm font-bold cursor-pointer">Cari</button>
        </form>
    </div>

    <div class="overflow-x-auto border border-[#DCE4F0] rounded-xl">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#F4F7FB] text-xs uppercase text-slate-600 border-b border-[#DCE4F0]">
                <tr>
                    <th class="px-4 py-3">ID {{ $labels['member'] }}</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">No. WhatsApp</th>
                    <th class="px-4 py-3">{{ $labels['sponsor'] }}</th>
                    <th class="px-4 py-3">Rekening Bank</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#DCE4F0]">
                @forelse($members as $m)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-mono font-bold text-[#0066CC]">
                            <a href="{{ route('admin.members.show', $m) }}" class="hover:underline">{{ $m->member_code }}</a>
                            @if($m->is_company_root)
                                <span class="ml-1 text-[10px] font-sans px-1.5 py-0.5 rounded bg-amber-100 text-amber-800">Pusat</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-semibold">{{ $m->name }}</td>
                        <td class="px-4 py-3 font-mono text-xs">{{ \App\Services\PhoneNormalizer::formatLocal($m->phone) }}</td>
                        <td class="px-4 py-3 text-xs text-slate-600">{{ $m->networkNode?->sponsor?->member_code ?? '—' }}</td>
                        <td class="px-4 py-3 text-xs">{{ $m->bank_name ? "{$m->bank_name} ({$m->bank_account_no})" : '—' }}</td>
                        <td class="px-4 py-3">
                            <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $m->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">
                                {{ $m->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">Data tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $members->links() }}</div>
</div>
@endsection
