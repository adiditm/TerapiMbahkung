<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivationCode;
use App\Services\ActivationCodeService;
use App\Services\RuleConfigService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ActivationCodeController extends Controller
{
    public function __construct(
        private readonly ActivationCodeService $codeService,
        private readonly RuleConfigService $rules,
    ) {}

    public function index(Request $request): View
    {
        $status = trim((string) $request->query('status', ''));
        $search = trim((string) $request->query('q', ''));
        $batch = trim((string) $request->query('batch', ''));

        $query = ActivationCode::query()->with('usedBy');

        if (in_array($status, ['available', 'used', 'revoked'], true)) {
            $query->where('status', $status);
        }
        if ($batch !== '') {
            $query->where('batch_name', $batch);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('batch_name', 'like', "%{$search}%");
            });
        }

        $codes = $query->orderByDesc('id')->paginate(25)->withQueryString();
        $batches = ActivationCode::query()->select('batch_name')->distinct()->orderByDesc('batch_name')->pluck('batch_name');

        return view('admin.codes', [
            'labels' => $this->rules->labels(),
            'levelEnabled' => $this->rules->isLevelBonusEnabled(),
            'codes' => $codes,
            'batches' => $batches,
            'status' => $status,
            'search' => $search,
            'batch' => $batch,
        ]);
    }

    public function generate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:1000'],
            'batch_name' => ['required', 'string', 'max:64'],
            'product_name' => ['required', 'string', 'max:120'],
            'omzet_value' => ['required', 'integer', 'min:0'],
            'prefix' => ['nullable', 'string', 'max:5'],
        ]);

        $created = $this->codeService->generateBatch(
            (int) $validated['quantity'],
            trim($validated['batch_name']),
            trim($validated['product_name']),
            (int) $validated['omzet_value'],
            1,
            $request->user(),
            $validated['prefix'] ?? 'TMK'
        );

        return back()->with('success', "Berhasil membuat {$created} kode aktivasi baru (Batch {$validated['batch_name']}).");
    }

    public function revoke(ActivationCode $activationCode): RedirectResponse
    {
        if ($activationCode->status === 'used') {
            return back()->with('error', 'Kode yang sudah terpakai tidak dapat dinonaktifkan.');
        }

        $newStatus = $activationCode->status === 'revoked' ? 'available' : 'revoked';
        $activationCode->update(['status' => $newStatus]);

        return back()->with('success', "Status kode {$activationCode->code} diubah menjadi {$newStatus}.");
    }

    public function export(Request $request): StreamedResponse
    {
        $status = trim((string) $request->query('status', 'available'));
        $batch = trim((string) $request->query('batch', ''));

        $query = ActivationCode::query()->with('usedBy')->orderBy('id');
        if (in_array($status, ['available', 'used', 'revoked'], true)) {
            $query->where('status', $status);
        }
        if ($batch !== '') {
            $query->where('batch_name', $batch);
        }

        $baseUrl = rtrim((string) config('app.url'), '/');
        $filename = 'kode_aktivasi_'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($query, $baseUrl): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Kode Aktivasi', 'Batch', 'Produk', 'Nilai Omzet', 'Status', 'URL QR Aktivasi', 'Dipakai Oleh', 'Tanggal Pakai']);

            $query->chunk(250, function ($rows) use ($out, $baseUrl): void {
                foreach ($rows as $row) {
                    fputcsv($out, [
                        $row->code,
                        $row->batch_name,
                        $row->product_name,
                        $row->omzet_value,
                        $row->status,
                        $baseUrl.'/?code='.$row->code,
                        $row->usedBy ? ($row->usedBy->member_code.' - '.$row->usedBy->name) : '',
                        $row->used_at ? $row->used_at->format('Y-m-d H:i') : '',
                    ]);
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
