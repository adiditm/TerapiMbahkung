<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Bonus;
use App\Services\MatahariNetworkService;
use App\Services\RuleConfigService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly MatahariNetworkService $network,
        private readonly RuleConfigService $rules,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $levelEnabled = $this->rules->isLevelBonusEnabled();

        $bonusQuery = Bonus::query()->where('user_id', $user->id);
        if (! $levelEnabled) {
            $bonusQuery->where('type', 'sponsor');
        }

        $totalPaid = (int) (clone $bonusQuery)->where('status', 'paid')->sum('net_amount');
        $totalPending = (int) (clone $bonusQuery)->where('status', 'pending')->sum('net_amount');

        $genSummary = $this->network->getGenerationSummary($user);
        $directCount = $genSummary[1] ?? 0;
        $totalTeam = array_sum($genSummary);

        $recentBonuses = (clone $bonusQuery)
            ->with('sourceMember')
            ->orderByDesc('bonus_date')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        $replicaUrl = rtrim((string) config('app.url'), '/').'/'.$user->member_code;

        return view('member.dashboard', [
            'user' => $user,
            'labels' => $this->rules->labels(),
            'levelEnabled' => $levelEnabled,
            'visualEnabled' => $this->rules->isVisualTreeEnabled(),
            'totalPaid' => $totalPaid,
            'totalPending' => $totalPending,
            'directCount' => $directCount,
            'totalTeam' => $totalTeam,
            'genSummary' => $genSummary,
            'recentBonuses' => $recentBonuses,
            'replicaUrl' => $replicaUrl,
        ]);
    }
}
