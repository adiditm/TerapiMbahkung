<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WaNotificationLog;
use App\Services\RuleConfigService;
use App\Services\WaGatewayService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WaLogController extends Controller
{
    public function __construct(
        private readonly WaGatewayService $waGateway,
        private readonly RuleConfigService $rules,
    ) {}

    public function index(): View
    {
        $logs = WaNotificationLog::query()
            ->with('user')
            ->orderByDesc('id')
            ->paginate(25);

        return view('admin.wa_logs', [
            'labels' => $this->rules->labels(),
            'levelEnabled' => $this->rules->isLevelBonusEnabled(),
            'logs' => $logs,
            'provider' => (string) $this->rules->get('wa_gateway_provider', 'log'),
        ]);
    }

    public function resend(WaNotificationLog $waLog): RedirectResponse
    {
        $newLog = $this->waGateway->resend($waLog);

        return back()->with('success', "Pesan WA ke {$newLog->phone} diproses ulang dengan status: {$newLog->status}.");
    }
}
