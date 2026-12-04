<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Services\MatahariNetworkService;
use App\Services\RuleConfigService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NetworkController extends Controller
{
    public function __construct(
        private readonly MatahariNetworkService $network,
        private readonly RuleConfigService $rules,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $rootNode = $user->networkNode;
        $baseLevel = $rootNode?->level ?? 0;

        $generation = $request->integer('gen') ?: null;
        $search = trim((string) $request->query('q', ''));

        $genSummary = $this->network->getGenerationSummary($user);
        $nodes = $this->network->getDownlineQuery($user, $generation, $search)->paginate(20)->withQueryString();

        return view('member.network', [
            'user' => $user,
            'labels' => $this->rules->labels(),
            'levelEnabled' => $this->rules->isLevelBonusEnabled(),
            'visualEnabled' => $this->rules->isVisualTreeEnabled(),
            'baseLevel' => $baseLevel,
            'genSummary' => $genSummary,
            'nodes' => $nodes,
            'selectedGen' => $generation,
            'search' => $search,
        ]);
    }

    public function visual(Request $request): View
    {
        if (! $this->rules->isVisualTreeEnabled()) {
            abort(404);
        }

        $user = $request->user();
        $focusCode = trim((string) $request->query('root', ''));
        $focusUser = $user;

        if ($focusCode !== '') {
            $candidate = $this->network->findActiveMemberByCode($focusCode);
            $userPath = $user->networkNode?->sponsor_path ?? '';
            if ($candidate && $candidate->networkNode && str_starts_with($candidate->networkNode->sponsor_path, $userPath)) {
                $focusUser = $candidate;
            }
        }

        $tree = $this->network->getVisualTree($focusUser, 3);

        return view('member.network_visual', [
            'user' => $user,
            'focusUser' => $focusUser,
            'tree' => $tree,
            'labels' => $this->rules->labels(),
            'levelEnabled' => $this->rules->isLevelBonusEnabled(),
            'visualEnabled' => true,
        ]);
    }
}
