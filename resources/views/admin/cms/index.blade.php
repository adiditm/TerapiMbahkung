@extends('layouts.admin')

@section('title', 'Kelola Halaman CMS — '.$labels['brand_name'])

@section('content')
<div class="bg-white border border-[#DCE4F0] rounded-2xl p-5 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-lg font-extrabold text-[#002B6B]">Kelola Halaman Depan (CMS)</h1>
            <p class="text-xs text-slate-500 mt-0.5">Edit konten setiap halaman publik beserta lampiran file PDF (seperti Panduan Cara Pakai).</p>
        </div>
        <a href="{{ route('admin.cms.create') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white text-xs font-bold">
            + Tambah Halaman Baru
        </a>
    </div>

    <div class="overflow-x-auto border border-[#DCE4F0] rounded-xl">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#F4F7FB] text-xs uppercase text-slate-600 border-b border-[#DCE4F0]">
                <tr>
                    <th class="px-4 py-3">Urutan</th>
                    <th class="px-4 py-3">Menu &amp; Judul Halaman</th>
                    <th class="px-4 py-3">Slug URL</th>
                    <th class="px-4 py-3">Lampiran PDF</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#DCE4F0]">
                @foreach($pages as $p)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $p->sort_order }}</td>
                        <td class="px-4 py-3">
                            <div class="font-bold text-slate-900">{{ $p->title }}</div>
                            <div class="text-xs text-slate-500">Menu: <strong>{{ $p->nav_label }}</strong> {{ $p->show_in_nav ? '(Tampil di Navbar)' : '(Halaman Utama / Tersembunyi)' }}</div>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-[#0066CC]">
                            {{ $p->slug === 'beranda' ? '/' : '/halaman/'.$p->slug }}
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
                        <td class="px-4 py-3">
                            <span class="text-xs font-bold px-2.5 py-0.5 rounded-full {{ $p->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                {{ $p->is_published ? 'Tayang' : 'Draft' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                            <a href="{{ $p->slug === 'beranda' ? route('home') : route('cms.show', $p->slug) }}" target="_blank" class="text-xs font-semibold text-slate-600 hover:underline">Lihat</a>
                            <a href="{{ route('admin.cms.edit', $p) }}" class="text-xs font-bold text-[#0066CC] hover:underline">Edit</a>
                            @if(!$p->isCorePage())
                                <form action="{{ route('admin.cms.destroy', $p) }}" method="POST" class="inline" onsubmit="return confirm('Hapus halaman ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-red-600 hover:underline cursor-pointer">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
