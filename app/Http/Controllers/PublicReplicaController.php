<?php

namespace App\Http\Controllers;

use App\Services\MatahariNetworkService;
use App\Services\RuleConfigService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicReplicaController extends Controller
{
    public function __construct(
        private readonly MatahariNetworkService $network,
        private readonly RuleConfigService $rules,
    ) {}

    public function index(Request $request): View
    {
        $refParam = trim((string) $request->query('ref', ''));
        if ($refParam !== '') {
            $sponsor = $this->network->resolveSponsor($refParam);
            $request->session()->put('replica_sponsor_code', $sponsor->member_code);
        } else {
            $sessionRef = (string) $request->session()->get('replica_sponsor_code', '');
            $sponsor = $this->network->resolveSponsor($sessionRef);
        }

        return view('public.replica', [
            'sponsor' => $sponsor,
            'prefillCode' => strtoupper(trim((string) $request->query('code', ''))),
            'labels' => $this->rules->labels(),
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

        return view('public.replica', [
            'sponsor' => $member,
            'prefillCode' => strtoupper(trim((string) $request->query('code', ''))),
            'labels' => $this->rules->labels(),
            'isReplicaUrl' => true,
        ]);
    }

    public function shortReplica(Request $request, string $member_code): View
    {
        return $this->replica($request, $member_code);
    }
}
