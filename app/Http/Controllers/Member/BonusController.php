<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Bonus;
use App\Services\RuleConfigService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BonusController extends Controller
{
    public function __construct(private readonly RuleConfigService $rules) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $levelEnabled = $this->rules->isLevelBonusEnabled();
        $status = trim((string) $request->query('status', ''));

        $query = Bonus::query()
            ->with(['sourceMember', 'payoutBatch'])
            ->where('user_id', $user->id);

        if (! $levelEnabled) {
            $query->where('type', 'sponsor');
        }

        if (in_array($status, ['pending', 'paid'], true)) {
            $query->where('status', $status);
        }

        $bonuses = $query->orderByDesc('bonus_date')->orderByDesc('id')->paginate(20)->withQueryString();

        $summaryBase = Bonus::query()->where('user_id', $user->id);
        if (! $levelEnabled) {
            $summaryBase->where('type', 'sponsor');
        }

        return view('member.bonus', [
            'user' => $user,
            'labels' => $this->rules->labels(),
            'levelEnabled' => $levelEnabled,
            'visualEnabled' => $this->rules->isVisualTreeEnabled(),
            'bonuses' => $bonuses,
            'status' => $status,
            'totalPending' => (int) (clone $summaryBase)->where('status', 'pending')->sum('net_amount'),
            'totalPaid' => (int) (clone $summaryBase)->where('status', 'paid')->sum('net_amount'),
        ]);
    }
}
