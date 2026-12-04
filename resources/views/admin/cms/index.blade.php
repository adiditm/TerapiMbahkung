@extends('layouts.admin')

@section('title', 'Kelola Halaman CMS — '.$labels['brand_name'])

@section('content')
<div class="bg-white border border-[#DCE4F0] rounded-2xl p-5 shadow-sm">
    <div class="mb-4">
        <h1 class="text-lg font-extrabold text-[#002B6B]">Kelola Halaman Depan (CMS)</h1>
        <p class="text-xs text-slate-500 mt-0.5">Edit konten 2 menu utama halaman depan beserta lampiran PDF panduan cara pakai.</p>
    </div>

    <div class="overflow-x-auto border border-[#DCE4F0] rounded-xl">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#F4F7FB] text-xs uppercase text-slate-600 border-b border-[#DCE4F0]">
                <tr>
                    <th class="px-4 py-3">Menu &amp; Judul Halaman</th>
                    <th class="px-4 py-3">URL Publik</th>
                    <th class="px-4 py-3">Lampiran PDF</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#DCE4F0]">
                @foreach($pages as $p)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <div class="font-bold text-slate-900">{{ $p->title }}</div>
                            <div class="text-xs text-slate-500">Label Menu: <strong>{{ $p->nav_label }}</strong></div>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-[#0066CC]">
                            {{ $p->slug === 'beranda' ? '/' : '/aktivasi' }}
                        </td>
                        <td class="px-4 py-3 text-xs">
                            @if($p->hasAttachment())
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold">
                                    PDF ({{ $p->attachmentSizeKb() }} KB)
                                </span>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-3">
                            <a href="{{ $p->slug === 'beranda' ? route('home') : route('activation.form') }}" target="_blank" class="text-xs font-semibold text-slate-600 hover:underline">Lihat</a>
                            <a href="{{ route('admin.cms.edit', $p) }}" class="text-xs font-bold text-[#0066CC] hover:underline">Edit Konten</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
