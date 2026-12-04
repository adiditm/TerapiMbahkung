<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivationCode;
use App\Models\Bonus;
use App\Models\User;
use App\Models\WaNotificationLog;
use App\Services\RuleConfigService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly RuleConfigService $rules) {}

    public function index(): View
    {
        $totalMembers = User::query()->where('role', 'member')->count();
        $todayMembers = User::query()->where('role', 'member')->whereDate('activated_at', now()->toDateString())->count();

        $codesAvailable = ActivationCode::query()->where('status', 'available')->count();
        $codesUsed = ActivationCode::query()->where('status', 'used')->count();

        $pendingTransfer = (int) Bonus::query()->where('status', 'pending')->sum('net_amount');
        $pendingRecipients = Bonus::query()->where('status', 'pending')->distinct('user_id')->count('user_id');
        $totalPaid = (int) Bonus::query()->where('status', 'paid')->sum('net_amount');

        $waToday = WaNotificationLog::query()->whereDate('created_at', now()->toDateString())->count();
        $waFailedToday = WaNotificationLog::query()->whereDate('created_at', now()->toDateString())->where('status', 'failed')->count();

        $recentMembers = User::query()
            ->with('networkNode.sponsor')
            ->where('role', 'member')
            ->where('is_company_root', false)
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        return view('admin.dashboard', [
            'labels' => $this->rules->labels(),
            'levelEnabled' => $this->rules->isLevelBonusEnabled(),
            'visualEnabled' => $this->rules->isVisualTreeEnabled(),
            'totalMembers' => $totalMembers,
            'todayMembers' => $todayMembers,
            'codesAvailable' => $codesAvailable,
            'codesUsed' => $codesUsed,
            'pendingTransfer' => $pendingTransfer,
            'pendingRecipients' => $pendingRecipients,
            'totalPaid' => $totalPaid,
            'waToday' => $waToday,
            'waFailedToday' => $waFailedToday,
            'waProvider' => strtoupper((string) $this->rules->get('wa_gateway_provider', 'log')),
            'sponsorBonusAmount' => $this->rules->getInt('sponsor_bonus_amount', 100000),
            'recentMembers' => $recentMembers,
        ]);
    }
}
