<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsPage;
use App\Services\CmsPageService;
use App\Services\RuleConfigService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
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

    public function create(): View
    {
        return view('admin.cms.form', [
            'labels' => $this->rules->labels(),
            'levelEnabled' => $this->rules->isLevelBonusEnabled(),
            'page' => new CmsPage([
                'is_published' => true,
                'show_in_nav' => true,
                'sort_order' => (int) CmsPage::query()->max('sort_order') + 1,
            ]),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug((string) $request->input('slug', '')),
        ]);

        $validated = $request->validate([
            'slug' => ['required', 'string', 'min:2', 'max:80', 'regex:/^[a-z0-9-]+$/', Rule::unique('cms_pages', 'slug')],
            'nav_label' => ['required', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:160'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'attachment_label' => ['nullable', 'string', 'max:120'],
            'attachment_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $page = CmsPage::create([
            'slug' => $validated['slug'],
            'nav_label' => trim($validated['nav_label']),
            'title' => trim($validated['title']),
            'subtitle' => ! empty($validated['subtitle']) ? trim($validated['subtitle']) : null,
            'meta_description' => ! empty($validated['meta_description']) ? trim($validated['meta_description']) : null,
            'content' => $this->cms->sanitizeHtml($validated['content']),
            'attachment_label' => ! empty($validated['attachment_label']) ? trim($validated['attachment_label']) : null,
            'is_published' => $request->boolean('is_published'),
            'show_in_nav' => $request->boolean('show_in_nav'),
            'sort_order' => (int) $validated['sort_order'],
            'updated_by' => $request->user()?->id,
        ]);

        if ($request->hasFile('attachment_pdf')) {
            $filename = $this->cms->storePdfAttachment($page, $request->file('attachment_pdf'));
            $page->update([
                'attachment_path' => $filename,
                'attachment_label' => $page->attachment_label ?: 'Download Dokumen Panduan (PDF)',
            ]);
        }

        return redirect()
            ->route('admin.cms.index')
            ->with('success', "Halaman \"{$page->title}\" berhasil dibuat.");
    }

    public function edit(CmsPage $cmsPage): View
    {
        return view('admin.cms.form', [
            'labels' => $this->rules->labels(),
            'levelEnabled' => $this->rules->isLevelBonusEnabled(),
            'page' => $cmsPage,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, CmsPage $cmsPage): RedirectResponse
    {
        $slugRules = $cmsPage->isCorePage()
            ? ['nullable']
            : ['required', 'string', 'min:2', 'max:80', 'regex:/^[a-z0-9-]+$/', Rule::unique('cms_pages', 'slug')->ignore($cmsPage->id)];

        if (! $cmsPage->isCorePage()) {
            $request->merge([
                'slug' => Str::slug((string) $request->input('slug', $cmsPage->slug)),
            ]);
        }

        $validated = $request->validate([
            'slug' => $slugRules,
            'nav_label' => ['required', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:160'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'attachment_label' => ['nullable', 'string', 'max:120'],
            'attachment_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $updateData = [
            'nav_label' => trim($validated['nav_label']),
            'title' => trim($validated['title']),
            'subtitle' => ! empty($validated['subtitle']) ? trim($validated['subtitle']) : null,
            'meta_description' => ! empty($validated['meta_description']) ? trim($validated['meta_description']) : null,
            'content' => $this->cms->sanitizeHtml($validated['content']),
            'attachment_label' => ! empty($validated['attachment_label']) ? trim($validated['attachment_label']) : null,
            'is_published' => $cmsPage->slug === 'beranda' ? true : $request->boolean('is_published'),
            'show_in_nav' => $cmsPage->slug === 'beranda' ? false : $request->boolean('show_in_nav'),
            'sort_order' => (int) $validated['sort_order'],
            'updated_by' => $request->user()?->id,
        ];

        if (! $cmsPage->isCorePage() && ! empty($validated['slug'])) {
            $updateData['slug'] = $validated['slug'];
        }

        $cmsPage->update($updateData);

        if ($request->hasFile('attachment_pdf')) {
            $filename = $this->cms->storePdfAttachment($cmsPage, $request->file('attachment_pdf'));
            $cmsPage->update([
                'attachment_path' => $filename,
                'attachment_label' => $cmsPage->attachment_label ?: 'Download Dokumen Panduan (PDF)',
            ]);
        }

        return redirect()
            ->route('admin.cms.edit', $cmsPage)
            ->with('success', "Konten halaman \"{$cmsPage->title}\" berhasil diperbarui.");
    }

    public function destroy(CmsPage $cmsPage): RedirectResponse
    {
        if ($cmsPage->isCorePage()) {
            return back()->with('error', 'Halaman inti sistem tidak dapat dihapus (Anda dapat menonaktifkan publikasinya jika perlu).');
        }

        $this->cms->removeAttachment($cmsPage);
        $title = $cmsPage->title;
        $cmsPage->delete();

        return redirect()
            ->route('admin.cms.index')
            ->with('success', "Halaman \"{$title}\" berhasil dihapus.");
    }

    public function destroyAttachment(CmsPage $cmsPage): RedirectResponse
    {
        $this->cms->removeAttachment($cmsPage);

        return back()->with('success', 'Lampiran PDF berhasil dihapus dari halaman ini.');
    }
}
