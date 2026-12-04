<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsPage;
use App\Services\CmsPageService;
use App\Services\RuleConfigService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CmsPageController extends Controller
{
    public function __construct(
        private readonly CmsPageService $cms,
        private readonly RuleConfigService $rules,
    ) {}

    public function index(): View
    {
        $pages = CmsPage::query()
            ->with('updater')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.cms.index', [
            'labels' => $this->rules->labels(),
            'levelEnabled' => $this->rules->isLevelBonusEnabled(),
            'pages' => $pages,
        ]);
    }

    public function edit(CmsPage $cmsPage): View
    {
        return view('admin.cms.form', [
            'labels' => $this->rules->labels(),
            'levelEnabled' => $this->rules->isLevelBonusEnabled(),
            'page' => $cmsPage,
        ]);
    }

    public function update(Request $request, CmsPage $cmsPage): RedirectResponse
    {
        $validated = $request->validate([
            'nav_label' => ['required', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:160'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'attachment_label' => ['nullable', 'string', 'max:120'],
            'attachment_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        $cmsPage->update([
            'nav_label' => trim($validated['nav_label']),
            'title' => trim($validated['title']),
            'subtitle' => ! empty($validated['subtitle']) ? trim($validated['subtitle']) : null,
            'meta_description' => ! empty($validated['meta_description']) ? trim($validated['meta_description']) : null,
            'content' => $this->cms->sanitizeHtml($validated['content']),
            'attachment_label' => ! empty($validated['attachment_label']) ? trim($validated['attachment_label']) : null,
            'updated_by' => $request->user()?->id,
        ]);

        if ($request->hasFile('attachment_pdf')) {
            $filename = $this->cms->storePdfAttachment($cmsPage, $request->file('attachment_pdf'));
            $cmsPage->update([
                'attachment_path' => $filename,
                'attachment_label' => $cmsPage->attachment_label ?: 'Download Panduan Cara Pakai Lengkap (PDF)',
            ]);
        }

        return redirect()
            ->route('admin.cms.edit', $cmsPage)
            ->with('success', "Konten halaman \"{$cmsPage->title}\" berhasil diperbarui.");
    }

    public function destroyAttachment(CmsPage $cmsPage): RedirectResponse
    {
        $this->cms->removeAttachment($cmsPage);

        return back()->with('success', 'Lampiran PDF berhasil dihapus dari halaman ini.');
    }
}
