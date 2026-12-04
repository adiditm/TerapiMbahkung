<?php

namespace App\Http\Controllers;

use App\Services\CmsPageService;
use App\Services\MatahariNetworkService;
use App\Services\RuleConfigService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PublicCmsController extends Controller
{
    public function __construct(
        private readonly CmsPageService $cms,
        private readonly MatahariNetworkService $network,
        private readonly RuleConfigService $rules,
    ) {}

    public function show(Request $request, string $slug): View
    {
        $page = $this->cms->getBySlug($slug, true);
        if (! $page) {
            abort(404);
        }

        $refParam = trim((string) $request->query('ref', ''));
        if ($refParam !== '') {
            $sponsor = $this->network->resolveSponsor($refParam);
            $request->session()->put('replica_sponsor_code', $sponsor->member_code);
        } else {
            $sessionRef = (string) $request->session()->get('replica_sponsor_code', '');
            $sponsor = $this->network->resolveSponsor($sessionRef);
        }

        $navPages = $this->cms->getNavPages();

        return view('public.cms_page', [
            'page' => $page,
            'safeContent' => $this->cms->sanitizeHtml($page->content),
            'navPages' => $navPages,
            'sponsor' => $sponsor,
            'labels' => $this->rules->labels(),
        ]);
    }

    public function download(Request $request, string $slug): BinaryFileResponse
    {
        $page = $this->cms->getBySlug($slug, true);
        if (! $page || ! $page->hasAttachment()) {
            abort(404);
        }

        $fullPath = $page->attachmentFullPath();
        $downloadName = $page->slug.'-terapi-mbahkung.pdf';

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
