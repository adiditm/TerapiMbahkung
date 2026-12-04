@extends('layouts.member')

@section('title', $labels['network'].' — '.$labels['brand_name'])

@section('content')
<div class="bg-white border border-[#DCE4F0] rounded-2xl p-5 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-extrabold text-[#002B6B]">{{ $labels['network'] }} (Struktur Matahari)</h1>
            <p class="text-xs text-slate-500 mt-0.5">Daftar seluruh {{ strtolower($labels['member']) }} dalam garis referensi Anda berdasarkan generasi.</p>
        </div>
        @if(!empty($visualEnabled))
            <a href="{{ route('member.network.visual') }}" class="inline-flex items-center px-3.5 py-2 rounded-xl bg-[#EBF4FF] text-[#002B6B] text-xs font-bold hover:bg-blue-100">
                Buka Tampilan Pohon Visual
            </a>
        @endif
    </div>

    <!-- Generation Filter Pills -->
    <div class="flex flex-wrap gap-2 mb-4">
        <a href="{{ route('member.network', array_filter(['q' => $search])) }}" class="px-3 py-1.5 rounded-full text-xs font-bold border {{ !$selectedGen ? 'bg-[#003D99] text-white border-[#003D99]' : 'bg-slate-50 text-slate-700 border-[#DCE4F0] hover:bg-slate-100' }}">
            Semua ({{ number_format(array_sum($genSummary)) }})
        </a>
        @foreach($genSummary as $gen => $count)
            <a href="{{ route('member.network', array_filter(['gen' => $gen, 'q' => $search])) }}" class="px-3 py-1.5 rounded-full text-xs font-bold border {{ $selectedGen === $gen ? 'bg-[#003D99] text-white border-[#003D99]' : 'bg-slate-50 text-slate-700 border-[#DCE4F0] hover:bg-slate-100' }}">
                Gen {{ $gen }} ({{ number_format($count) }})
            </a>
        @endforeach
    </div>

    <form action="{{ route('member.network') }}" method="GET" class="flex flex-col sm:flex-row gap-2 mb-4">
        @if($selectedGen)
            <input type="hidden" name="gen" value="{{ $selectedGen }}">
        @endif
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari ID Mitra, nama, atau nomor WA..." class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#0066CC]">
        <button type="submit" class="px-4 py-2 rounded-xl bg-[#0066CC] hover:bg-[#0052A3] text-white text-sm font-bold cursor-pointer">Cari</button>
    </form>

    <div class="overflow-x-auto border border-[#DCE4F0] rounded-xl">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#F4F7FB] text-xs uppercase text-slate-600 border-b border-[#DCE4F0]">
                <tr>
                    <th class="px-4 py-3">Generasi</th>
                    <th class="px-4 py-3">ID {{ $labels['member'] }}</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">No. WhatsApp</th>
                    <th class="px-4 py-3">{{ $labels['sponsor'] }} Langsung</th>
                    <th class="px-4 py-3">Tanggal Gabung</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#DCE4F0]">
                @forelse($nodes as $node)
                    @php
                        $relGen = max(1, $node->level - $baseLevel);
                    @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#EBF4FF] text-[#002B6B]">
                                Gen {{ $relGen }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-mono font-bold text-[#0066CC]">{{ $node->user?->member_code }}</td>
                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $node->user?->name }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ \App\Services\PhoneNormalizer::formatLocal($node->user?->phone) }}</td>
                        <td class="px-4 py-3 text-xs text-slate-600">
                            {{ $node->sponsor?->name ?? '-' }}
                            @if($node->sponsor)
                                <span class="font-mono text-slate-500">({{ $node->sponsor->member_code }})</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $node->joined_at?->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada data anggota pada filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $nodes->links() }}
    </div>
</div>
@endsection
