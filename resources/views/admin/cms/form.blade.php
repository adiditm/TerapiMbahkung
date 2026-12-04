@extends('layouts.admin')

@section('title', 'Edit Halaman: '.$page->nav_label.' — '.$labels['brand_name'])

@section('content')
<div
    x-data="cmsWysiwygEditor()"
    class="portal-card bg-white border border-[#C5E1E5] rounded-2xl p-6 shadow-sm space-y-5"
>
    <textarea x-ref="initialContent" class="hidden" aria-hidden="true">{{ old('content', $page->content ?? '') }}</textarea>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-lg font-extrabold text-[#063954]">Edit Halaman: {{ $page->nav_label }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Gunakan editor visual (WYSIWYG) untuk mengubah teks, atau beralih ke mode HTML bila diperlukan.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ $page->slug === 'beranda' ? route('home') : route('activation.form') }}" target="_blank" class="px-3.5 py-2 rounded-xl border border-[#C5E1E5] text-xs font-bold text-[#0369A1] hover:bg-[#EFFAF8] transition">
                Buka Halaman Publik
            </a>
            <a href="{{ route('admin.cms.index') }}" class="px-3.5 py-2 rounded-xl border border-[#C5E1E5] text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                &larr; Kembali
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
            <ul class="list-disc pl-4 space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('admin.cms.update', $page) }}"
        method="POST"
        enctype="multipart/form-data"
        @submit="syncBeforeSubmit()"
        class="space-y-5"
    >
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="nav_label" class="block text-xs font-bold text-[#063954] mb-1">Label Menu Navbar</label>
                <input id="nav_label" name="nav_label" type="text" required value="{{ old('nav_label', $page->nav_label) }}" class="w-full rounded-xl border border-[#C5E1E5] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#063954] mb-1">URL Publik</label>
                <input type="text" readonly value="{{ $page->slug === 'beranda' ? '/' : '/aktivasi' }}" class="w-full rounded-xl border border-[#C5E1E5] bg-[#F0FAF8] px-3 py-2 text-sm font-mono text-[#063954]">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="title" class="block text-xs font-bold text-[#063954] mb-1">Judul Halaman (H1)</label>
                <input id="title" name="title" type="text" required value="{{ old('title', $page->title) }}" class="w-full rounded-xl border border-[#C5E1E5] px-3 py-2 text-sm">
            </div>
            <div>
                <label for="subtitle" class="block text-xs font-bold text-[#063954] mb-1">Subjudul / Ringkasan</label>
                <input id="subtitle" name="subtitle" type="text" value="{{ old('subtitle', $page->subtitle) }}" class="w-full rounded-xl border border-[#C5E1E5] px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label for="meta_description" class="block text-xs font-bold text-[#063954] mb-1">Meta Description SEO (Opsional)</label>
            <input id="meta_description" name="meta_description" type="text" value="{{ old('meta_description', $page->meta_description) }}" class="w-full rounded-xl border border-[#C5E1E5] px-3 py-2 text-sm">
        </div>

        <!-- WYSIWYG Default + Optional Code Mode -->
        <div class="space-y-2">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <label class="block text-xs font-bold text-[#063954]">Konten Halaman</label>
                <div class="inline-flex rounded-xl bg-[#E3F3F7] border border-[#BCE0E5] p-1 text-xs font-bold">
                    <button
                        type="button"
                        @click="switchMode('wysiwyg')"
                        :aria-pressed="mode === 'wysiwyg'"
                        :class="mode === 'wysiwyg' ? 'bg-gradient-to-r from-[#0369A1] to-[#0F766E] text-white shadow-sm' : 'text-[#063954] hover:bg-white/60'"
                        class="px-3 py-1.5 rounded-lg cursor-pointer transition"
                    >
                        Visual (WYSIWYG)
                    </button>
                    <button
                        type="button"
                        @click="switchMode('code')"
                        :aria-pressed="mode === 'code'"
                        :class="mode === 'code' ? 'bg-gradient-to-r from-[#0369A1] to-[#0F766E] text-white shadow-sm' : 'text-[#063954] hover:bg-white/60'"
                        class="px-3 py-1.5 rounded-lg cursor-pointer transition"
                    >
                        Edit Kode HTML (Opsional)
                    </button>
                </div>
            </div>

            <div class="cms-wysiwyg-wrap border border-[#BCE0E5] rounded-2xl overflow-hidden bg-white shadow-xs">
                <div x-show="mode === 'wysiwyg'">
                    <div x-ref="quillContainer"></div>
                </div>

                <div x-show="mode === 'code'" x-cloak>
                    <div class="bg-[#F0FAF8] border-b border-[#BCE0E5] px-4 py-2 text-[11px] text-[#063954] flex items-center justify-between">
                        <span>Mode kode HTML langsung (otomatis disanitasi demi keamanan saat disimpan).</span>
                        <span class="font-mono font-bold text-[#0F766E]">HTML</span>
                    </div>
                    <textarea
                        x-model="html"
                        rows="15"
                        class="w-full p-4 text-xs sm:text-sm font-mono bg-slate-950 text-emerald-100 focus:outline-none"
                    ></textarea>
                </div>
            </div>

            <input type="hidden" name="content" :value="html">
        </div>

        <!-- PDF Attachment Manager -->
        <div class="border border-[#C5E1E5] rounded-2xl p-4 bg-gradient-to-r from-[#EBF7F5] to-[#EEF5FC] space-y-3">
            <h2 class="text-sm font-extrabold text-[#063954]">Lampiran File PDF (Opsional — Panduan Cara Pakai)</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="attachment_label" class="block text-xs font-bold text-[#063954] mb-1">Label Tombol Download</label>
                    <input id="attachment_label" name="attachment_label" type="text" value="{{ old('attachment_label', $page->attachment_label) }}" placeholder="Download Panduan Cara Pakai Lengkap (PDF)" class="w-full rounded-xl border border-[#C5E1E5] bg-white px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="attachment_pdf" class="block text-xs font-bold text-[#063954] mb-1">{{ $page->hasAttachment() ? 'Ganti File PDF (Maks 10 MB)' : 'Upload File PDF (Maks 10 MB)' }}</label>
                    <input id="attachment_pdf" name="attachment_pdf" type="file" accept="application/pdf,.pdf" class="w-full rounded-xl border border-[#C5E1E5] bg-white px-3 py-1.5 text-xs">
                </div>
            </div>

            @if($page->hasAttachment())
                <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl bg-white border border-[#C5E1E5] px-3.5 py-2.5 text-xs">
                    <div>
                        File aktif: <strong class="font-mono text-[#063954]">{{ $page->attachment_path }}</strong> ({{ $page->attachmentSizeKb() }} KB)
                        &middot; <a href="{{ route('cms.download', $page->slug) }}" target="_blank" class="text-[#0369A1] font-bold hover:underline">Test Download</a>
                    </div>
                    <button
                        type="submit"
                        form="delete-pdf-form"
                        onclick="return confirm('Hapus lampiran PDF dari halaman ini?')"
                        class="text-red-600 font-bold hover:underline cursor-pointer"
                    >
                        Hapus PDF
                    </button>
                </div>
            @endif
        </div>

        <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-[#0369A1] to-[#0F766E] hover:from-[#075985] hover:to-[#115E59] text-white text-sm font-bold shadow-sm cursor-pointer transition">
            Simpan Perubahan Halaman
        </button>
    </form>

    @if($page->hasAttachment())
        <form id="delete-pdf-form" action="{{ route('admin.cms.attachment.destroy', $page) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endif
</div>
@endsection
