<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\CmsPageService;
use App\Services\MatahariNetworkService;
use App\Services\RuleConfigService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicReplicaController extends Controller
{
    public function __construct(
        private readonly MatahariNetworkService $network,
        private readonly RuleConfigService $rules,
        private readonly CmsPageService $cms,
    ) {}

    public function index(Request $request): View
    {
        $sponsor = $this->resolveActiveSponsor($request);
        $page = $this->cms->getBySlug('beranda');

        return view('public.product', [
            'sponsor' => $sponsor,
            'labels' => $this->rules->labels(),
            'page' => $page,
            'safeContent' => $page ? $this->cms->sanitizeHtml($page->content) : '',
            'navPages' => $this->cms->getNavPages(),
            'isReplicaUrl' => false,
        ]);
    }

    public function replica(Request $request, string $member_code): View
    {
        $member = $this->network->findActiveMemberByCode($member_code);
        if (! $member) {
            abort(404);
        }

        $request->session()->put('replica_sponsor_code', $member->member_code);
        $page = $this->cms->getBySlug('beranda');

        return view('public.product', [
            'sponsor' => $member,
            'labels' => $this->rules->labels(),
            'page' => $page,
            'safeContent' => $page ? $this->cms->sanitizeHtml($page->content) : '',
            'navPages' => $this->cms->getNavPages(),
            'isReplicaUrl' => true,
        ]);
    }

    public function shortReplica(Request $request, string $member_code): View
    {
        return $this->replica($request, $member_code);
    }

    public function activation(Request $request): View
    {
        $sponsor = $this->resolveActiveSponsor($request);
        $page = $this->cms->getBySlug('kemitraan');

        return view('public.activation', [
            'sponsor' => $sponsor,
            'prefillCode' => strtoupper(trim((string) $request->query('code', ''))),
            'labels' => $this->rules->labels(),
            'page' => $page,
            'safeContent' => $page ? $this->cms->sanitizeHtml($page->content) : '',
            'navPages' => $this->cms->getNavPages(),
        ]);
    }

    private function resolveActiveSponsor(Request $request): User
    {
        $refParam = trim((string) $request->query('ref', ''));
        if ($refParam !== '') {
            $sponsor = $this->network->resolveSponsor($refParam);
            $request->session()->put('replica_sponsor_code', $sponsor->member_code);

            return $sponsor;
        }

        $sessionRef = (string) $request->session()->get('replica_sponsor_code', '');

        return $this->network->resolveSponsor($sessionRef);
    }
}
