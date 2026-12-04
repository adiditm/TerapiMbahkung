<?php

namespace App\Http\Controllers;

use App\Services\CmsPageService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PublicCmsController extends Controller
{
    public function __construct(private readonly CmsPageService $cms) {}

    public function downloadGuide(Request $request): BinaryFileResponse
    {
        return $this->download($request, 'beranda');
    }

    public function download(Request $request, string $slug): BinaryFileResponse
    {
        $page = $this->cms->getBySlug($slug, true);
        if (! $page || ! $page->hasAttachment()) {
            abort(404);
        }

        $fullPath = $page->attachmentFullPath();
        $downloadName = ($page->slug === 'beranda' ? 'panduan-cara-pakai' : $page->slug).'-terapi-mbahkung.pdf';

        if ($request->boolean('inline')) {
            return response()->file($fullPath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="'.$downloadName.'"',
            ]);
        }

        return response()->download($fullPath, $downloadName, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
