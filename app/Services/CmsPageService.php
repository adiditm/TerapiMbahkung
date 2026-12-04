<?php

namespace App\Services;

use App\Models\CmsPage;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CmsPageService
{
    /**
     * @return Collection<int, CmsPage>
     */
    public function getNavPages(): Collection
    {
        if (! Schema::hasTable('cms_pages')) {
            return new Collection;
        }

        return CmsPage::query()
            ->where('is_published', true)
            ->where('show_in_nav', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function getBySlug(string $slug, bool $onlyPublished = true): ?CmsPage
    {
        if (! Schema::hasTable('cms_pages')) {
            return null;
        }

        $query = CmsPage::query()->where('slug', $slug);
        if ($onlyPublished) {
            $query->where('is_published', true);
        }

        return $query->first();
    }

    public function sanitizeHtml(string $html): string
    {
        // Strip dangerous container elements completely with their inner contents
        $clean = preg_replace('/<\s*(script|style|iframe|object|embed|form)\b[^>]*>.*?<\s*\/\s*\1\s*>/is', '', $html) ?? '';
        $clean = preg_replace('/<\s*(script|style|iframe|object|embed|form|meta|link|base)\b[^>]*\/?>/is', '', $clean) ?? '';

        // Allow only clean semantic formatting tags
        $allowedTags = '<h2><h3><h4><p><ul><ol><li><strong><b><em><i><u><br><hr><blockquote><table><thead><tbody><tr><th><td><a><div><span>';
        $clean = strip_tags($clean, $allowedTags);

        // Strip inline event handlers (onload=, onclick=, etc.) and javascript:/vbscript:/data: URLs
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? '';
        $clean = preg_replace('/\b(href|src)\s*=\s*(["\'])\s*(?:javascript|vbscript|data)\s*:.*?\2/i', '$1=$2#$2', $clean) ?? '';

        // Replace non-breaking spaces emitted by WYSIWYG editors (e.g. Quill) so prose wraps naturally
        $clean = str_ireplace(['&nbsp;', '&#160;', '&#xa0;'], ' ', $clean);
        $clean = str_replace("\xC2\xA0", ' ', $clean);
        $clean = preg_replace('/[ \t]{2,}/', ' ', $clean) ?? $clean;

        return trim($clean);
    }

    public function storePdfAttachment(CmsPage $page, UploadedFile $file): string
    {
        $dir = storage_path('app/cms');
        File::ensureDirectoryExists($dir);

        if ($page->attachment_path) {
            $oldPath = $page->attachmentFullPath();
            if ($oldPath && is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        $safeSlug = Str::slug($page->slug) ?: 'dokumen';
        $filename = $safeSlug.'-'.now()->format('YmdHis').'.pdf';
        $file->move($dir, $filename);

        return $filename;
    }

    public function removeAttachment(CmsPage $page): void
    {
        $path = $page->attachmentFullPath();
        if ($path && is_file($path)) {
            @unlink($path);
        }

        $page->update(['attachment_path' => null]);
    }
}
