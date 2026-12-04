<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bonus;
use App\Models\PayoutBatch;
use App\Models\User;
use App\Services\BonusService;
use App\Services\RuleConfigService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(
        private readonly BonusService $bonusService,
        private readonly RuleConfigService $rules,
    ) {}

    public function sponsor(Request $request): View
    {
        return $this->renderBonusReport($request, 'sponsor', 'admin.reports.sponsor');
    }

    public function exportSponsor(Request $request): StreamedResponse
    {
        return $this->streamBonusCsv($request, 'sponsor', 'laporan_bonus_sponsor');
    }

    public function level(Request $request): View
    {
        if (! $this->rules->isLevelBonusEnabled()) {
            abort(404);
        }

        return $this->renderBonusReport($request, 'level', 'admin.reports.level');
    }

    public function exportLevel(Request $request): StreamedResponse
    {
        if (! $this->rules->isLevelBonusEnabled()) {
            abort(404);
        }

        return $this->streamBonusCsv($request, 'level', 'laporan_bonus_level');
    }

    public function transfer(Request $request): View
    {
        $levelEnabled = $this->rules->isLevelBonusEnabled();

        $pendingQuery = Bonus::query()
            ->select(
                'user_id',
                DB::raw("SUM(CASE WHEN type = 'sponsor' THEN net_amount ELSE 0 END) as sponsor_total"),
                DB::raw("SUM(CASE WHEN type = 'level' THEN net_amount ELSE 0 END) as level_total"),
                DB::raw('SUM(net_amount) as grand_total'),
                DB::raw('COUNT(*) as item_count')
            )
            ->where('status', 'pending');

        if (! $levelEnabled) {
            $pendingQuery->where('type', 'sponsor');
        }

        $aggregates = $pendingQuery
            ->groupBy('user_id')
            ->orderByDesc('grand_total')
            ->get();

        $users = User::query()
            ->whereIn('id', $aggregates->pluck('user_id'))
            ->get()
            ->keyBy('id');

        $rows = $aggregates->map(function ($agg) use ($users) {
            $agg->member = $users->get($agg->user_id);

            return $agg;
        });

        $batches = PayoutBatch::query()
            ->with('creator')
            ->orderByDesc('paid_at')
            ->limit(15)
            ->get();

        return view('admin.reports.transfer', [
            'labels' => $this->rules->labels(),
            'levelEnabled' => $levelEnabled,
            'rows' => $rows,
            'batches' => $batches,
            'totalPendingAmount' => (int) $rows->sum('grand_total'),
        ]);
    }

    public function exportTransfer(): StreamedResponse
    {
        $levelEnabled = $this->rules->isLevelBonusEnabled();

        $query = Bonus::query()
            ->select(
                'user_id',
                DB::raw("SUM(CASE WHEN type = 'sponsor' THEN net_amount ELSE 0 END) as sponsor_total"),
                DB::raw("SUM(CASE WHEN type = 'level' THEN net_amount ELSE 0 END) as level_total"),
                DB::raw('SUM(net_amount) as grand_total'),
                DB::raw('COUNT(*) as item_count')
            )
            ->where('status', 'pending');

        if (! $levelEnabled) {
            $query->where('type', 'sponsor');
        }

        $aggregates = $query->groupBy('user_id')->orderByDesc('grand_total')->get();
        $users = User::query()->whereIn('id', $aggregates->pluck('user_id'))->get()->keyBy('id');

        $filename = 'rekap_transfer_bonus_'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($aggregates, $users, $levelEnabled): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            $header = ['ID Mitra', 'Nama Mitra', 'No. WhatsApp', 'Bank', 'No. Rekening', 'Atas Nama', 'Komisi Sponsor'];
            if ($levelEnabled) {
                $header[] = 'Komisi Generasi';
            }
            $header[] = 'Total Siap Transfer';
            $header[] = 'Jumlah Item';
            fputcsv($out, $header);

            foreach ($aggregates as $agg) {
                $u = $users->get($agg->user_id);
                $row = [
                    $u?->member_code ?? '',
                    $u?->name ?? '',
                    $u?->phone ?? '',
                    $u?->bank_name ?? '',
                    $u?->bank_account_no ?? '',
                    $u?->bank_account_name ?? '',
                    (int) $agg->sponsor_total,
                ];
                if ($levelEnabled) {
                    $row[] = (int) $agg->level_total;
                }
                $row[] = (int) $agg->grand_total;
                $row[] = (int) $agg->item_count;
                fputcsv($out, $row);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function markPaid(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_ids' => ['required', 'array', 'min:1'],
            'user_ids.*' => ['integer'],
            'notes' => ['nullable', 'string', 'max:255'],
        ], [
            'user_ids.required' => 'Pilih minimal satu mitra yang akan ditandai sudah ditransfer.',
        ]);

        try {
            $batch = $this->bonusService->createPayoutBatch(
                $validated['user_ids'],
                $request->user(),
                $validated['notes'] ?? null
            );

            return back()->with('success', "Batch {$batch->batch_code} berhasil dicatat ({$batch->total_members} mitra, Rp ".number_format($batch->total_amount, 0, ',', '.').').');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    private function renderBonusReport(Request $request, string $type, string $viewName): View
    {
        $from = trim((string) $request->query('from', ''));
        $to = trim((string) $request->query('to', ''));
        $status = trim((string) $request->query('status', ''));
        $search = trim((string) $request->query('q', ''));

        $query = $this->buildBonusQuery($type, $from, $to, $status, $search);

        $totalNominal = (int) (clone $query)->sum('net_amount');
        $bonuses = $query->orderByDesc('bonus_date')->orderByDesc('id')->paginate(25)->withQueryString();

        return view($viewName, [
            'labels' => $this->rules->labels(),
            'levelEnabled' => $this->rules->isLevelBonusEnabled(),
            'bonuses' => $bonuses,
            'totalNominal' => $totalNominal,
            'from' => $from,
            'to' => $to,
            'status' => $status,
            'search' => $search,
        ]);
    }

    private function streamBonusCsv(Request $request, string $type, string $prefix): StreamedResponse
    {
        $from = trim((string) $request->query('from', ''));
        $to = trim((string) $request->query('to', ''));
        $status = trim((string) $request->query('status', ''));
        $search = trim((string) $request->query('q', ''));

        $query = $this->buildBonusQuery($type, $from, $to, $status, $search)->orderByDesc('bonus_date')->orderByDesc('id');
        $filename = $prefix.'_'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($query, $type): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            $header = ['Tanggal', 'ID Penerima', 'Nama Penerima', 'ID Pemicu', 'Nama Pemicu'];
            if ($type === 'level') {
                $header[] = 'Generasi';
            }
            $header = array_merge($header, ['Bruto', 'Potongan Admin', 'Netto', 'Status', 'Batch Transfer', 'Catatan']);
            fputcsv($out, $header);

            $query->chunk(250, function ($rows) use ($out, $type): void {
                foreach ($rows as $row) {
                    $line = [
                        $row->bonus_date?->format('Y-m-d') ?? '',
                        $row->recipient?->member_code ?? '',
                        $row->recipient?->name ?? '',
                        $row->sourceMember?->member_code ?? '',
                        $row->sourceMember?->name ?? '',
                    ];
                    if ($type === 'level') {
                        $line[] = $row->generation;
                    }
                    $line = array_merge($line, [
                        $row->gross_amount,
                        $row->admin_fee,
                        $row->net_amount,
                        $row->status,
                        $row->payoutBatch?->batch_code ?? '',
                        $row->notes ?? '',
                    ]);
                    fputcsv($out, $line);
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function buildBonusQuery(string $type, string $from, string $to, string $status, string $search)
    {
        $query = Bonus::query()
            ->with(['recipient', 'sourceMember', 'payoutBatch'])
            ->where('type', $type);

        if ($from !== '') {
            $query->whereDate('bonus_date', '>=', $from);
        }
        if ($to !== '') {
            $query->whereDate('bonus_date', '<=', $to);
        }
        if (in_array($status, ['pending', 'paid'], true)) {
            $query->where('status', $status);
        }
        if ($search !== '') {
            $query->whereHas('recipient', function ($q) use ($search): void {
                $q->where('member_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        return $query;
    }
}
