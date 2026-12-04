@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit Halaman: '.$page->title : 'Tambah Halaman CMS').' — '.$labels['brand_name'])

@section('content')
<div
    x-data="{
        tab: 'edit',
        rawHtml: @js(old('content', $page->content ?? '')),
        wrapTag(openTag, closeTag) {
            const el = this.$refs.editor;
            const start = el.selectionStart;
            const end = el.selectionEnd;
            const selected = this.rawHtml.substring(start, end) || 'Teks di sini';
            this.rawHtml = this.rawHtml.substring(0, start) + openTag + selected + closeTag + this.rawHtml.substring(end);
            this.$nextTick(() => { el.focus(); });
        }
    }"
    class="bg-white border border-[#DCE4F0] rounded-2xl p-6 shadow-sm space-y-5"
>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-lg font-extrabold text-[#002B6B]">{{ $isEdit ? 'Edit Halaman: '.$page->nav_label : 'Tambah Halaman CMS Baru' }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Ubah teks, format HTML ringan, serta upload atau ganti dokumen PDF lampiran.</p>
        </div>
        <div class="flex items-center gap-2">
            @if($isEdit)
                <a href="{{ $page->slug === 'beranda' ? route('home') : route('cms.show', $page->slug) }}" target="_blank" class="px-3.5 py-2 rounded-xl border border-[#DCE4F0] text-xs font-bold text-[#0066CC] hover:bg-slate-50">
                    Buka Halaman Publik
                </a>
            @endif
            <a href="{{ route('admin.cms.index') }}" class="px-3.5 py-2 rounded-xl border border-[#DCE4F0] text-xs font-semibold text-slate-600 hover:bg-slate-50">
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
        action="{{ $isEdit ? route('admin.cms.update', $page) : route('admin.cms.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-5"
    >
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Label Menu Navbar</label>
                <input name="nav_label" type="text" required value="{{ old('nav_label', $page->nav_label) }}" placeholder="Misal: Cara Pakai" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Slug URL</label>
                @if($isEdit && $page->isCorePage())
                    <input type="text" readonly value="{{ $page->slug }}" class="w-full rounded-xl border border-[#DCE4F0] bg-slate-100 px-3 py-2 text-sm font-mono text-slate-600">
                    <p class="text-[11px] text-slate-400 mt-0.5">Slug halaman inti terkunci.</p>
                @else
                    <input name="slug" type="text" required value="{{ old('slug', $page->slug) }}" placeholder="contoh-halaman" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                @endif
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Urutan Menu</label>
                <input name="sort_order" type="number" min="0" max="999" required value="{{ old('sort_order', $page->sort_order ?? 10) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Judul Halaman (H1)</label>
                <input name="title" type="text" required value="{{ old('title', $page->title) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Subjudul / Ringkasan</label>
                <input name="subtitle" type="text" value="{{ old('subtitle', $page->subtitle) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Meta Description SEO (Opsional)</label>
            <input name="meta_description" type="text" value="{{ old('meta_description', $page->meta_description) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>

        <!-- Content Editor + Live Preview -->
        <div class="border border-[#DCE4F0] rounded-2xl overflow-hidden">
            <div class="bg-[#F4F7FB] border-b border-[#DCE4F0] px-3 py-2 flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-wrap gap-1">
                    <button type="button" @click="wrapTag('<h2>', '</h2>')" class="px-2.5 py-1 rounded bg-white border border-[#DCE4F0] text-xs font-bold hover:bg-slate-50 cursor-pointer">H2</button>
                    <button type="button" @click="wrapTag('<h3>', '</h3>')" class="px-2.5 py-1 rounded bg-white border border-[#DCE4F0] text-xs font-bold hover:bg-slate-50 cursor-pointer">H3</button>
                    <button type="button" @click="wrapTag('<p>', '</p>')" class="px-2.5 py-1 rounded bg-white border border-[#DCE4F0] text-xs font-bold hover:bg-slate-50 cursor-pointer">Paragraf</button>
                    <button type="button" @click="wrapTag('<strong>', '</strong>')" class="px-2.5 py-1 rounded bg-white border border-[#DCE4F0] text-xs font-bold hover:bg-slate-50 cursor-pointer">Bold</button>
                    <button type="button" @click="wrapTag('<ul>\n  <li>', '</li>\n</ul>')" class="px-2.5 py-1 rounded bg-white border border-[#DCE4F0] text-xs font-bold hover:bg-slate-50 cursor-pointer">Bullet List</button>
                    <button type="button" @click="wrapTag('<ol>\n  <li>', '</li>\n</ol>')" class="px-2.5 py-1 rounded bg-white border border-[#DCE4F0] text-xs font-bold hover:bg-slate-50 cursor-pointer">Number List</button>
                    <button type="button" @click="wrapTag('<blockquote>', '</blockquote>')" class="px-2.5 py-1 rounded bg-white border border-[#DCE4F0] text-xs font-bold hover:bg-slate-50 cursor-pointer">Kotak Catatan</button>
                </div>

                <div class="inline-flex rounded-lg bg-slate-200/70 p-0.5 text-xs font-bold">
                    <button type="button" @click="tab = 'edit'" :class="tab === 'edit' ? 'bg-white text-[#002B6B] shadow-sm' : 'text-slate-600'" class="px-3 py-1 rounded-md cursor-pointer">Editor</button>
                    <button type="button" @click="tab = 'preview'" :class="tab === 'preview' ? 'bg-white text-[#002B6B] shadow-sm' : 'text-slate-600'" class="px-3 py-1 rounded-md cursor-pointer">Preview</button>
                </div>
            </div>

            <div x-show="tab === 'edit'">
                <textarea
                    x-ref="editor"
                    x-model="rawHtml"
                    name="content"
                    rows="14"
                    required
                    class="w-full p-4 text-xs sm:text-sm font-mono focus:outline-none"
                ></textarea>
            </div>
            <div x-show="tab === 'preview'" x-cloak class="p-6 bg-white cms-prose min-h-[260px]" x-html="rawHtml"></div>
        </div>

        <!-- PDF Attachment Manager -->
        <div class="border border-[#DCE4F0] rounded-2xl p-4 bg-[#F4F7FB] space-y-3">
            <h2 class="text-sm font-extrabold text-[#002B6B]">Lampiran File PDF (Opsional — Misal Panduan Cara Pakai)</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Label Tombol Download</label>
                    <input name="attachment_label" type="text" value="{{ old('attachment_label', $page->attachment_label) }}" placeholder="Download Panduan Cara Pakai Lengkap (PDF)" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">{{ $isEdit && $page->hasAttachment() ? 'Ganti File PDF (Maks 10 MB)' : 'Upload File PDF (Maks 10 MB)' }}</label>
                    <input name="attachment_pdf" type="file" accept="application/pdf,.pdf" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs">
                </div>
            </div>

            @if($isEdit && $page->hasAttachment())
                <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl bg-white border border-[#DCE4F0] px-3.5 py-2.5 text-xs">
                    <div>
                        File aktif: <strong class="font-mono text-[#002B6B]">{{ $page->attachment_path }}</strong> ({{ $page->attachmentSizeKb() }} KB)
                        &middot; <a href="{{ route('cms.download', $page->slug) }}" target="_blank" class="text-[#0066CC] font-bold hover:underline">Test Download</a>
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

        @if(!($isEdit && $page->slug === 'beranda'))
            <div class="flex flex-wrap gap-6 text-xs font-semibold text-slate-700">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $page->is_published)) class="rounded border-slate-300">
                    <span>Publikasikan Halaman (Tayang)</span>
                </label>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="show_in_nav" value="1" @checked(old('show_in_nav', $page->show_in_nav)) class="rounded border-slate-300">
                    <span>Tampilkan Link di Navbar Atas</span>
                </label>
            </div>
        @endif

        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white text-sm font-bold cursor-pointer">
            {{ $isEdit ? 'Simpan Perubahan Halaman' : 'Buat Halaman Baru' }}
        </button>
    </form>

    @if($isEdit && $page->hasAttachment())
        <form id="delete-pdf-form" action="{{ route('admin.cms.attachment.destroy', $page) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endif
</div>
@endsection
