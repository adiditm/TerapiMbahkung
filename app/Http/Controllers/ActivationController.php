<?php

namespace App\Http\Controllers;

use App\Services\ActivationService;
use App\Services\RuleConfigService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivationController extends Controller
{
    public function __construct(
        private readonly ActivationService $activationService,
        private readonly RuleConfigService $rules,
    ) {}

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'activation_code' => ['required', 'string', 'min:6', 'max:32'],
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'phone' => ['required', 'string', 'min:9', 'max:24', 'regex:/^(\+?62|0)?8[0-9\-\s]{7,15}$/'],
            'email' => ['nullable', 'email', 'max:120'],
            'password' => ['nullable', 'string', 'min:6', 'max:64'],
            'sponsor_code' => ['nullable', 'string', 'max:32'],
        ], [
            'activation_code.required' => 'Kode aktivasi produk wajib diisi.',
            'name.required' => 'Nama lengkap wajib diisi.',
            'phone.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'phone.regex' => 'Format nomor WhatsApp tidak valid (gunakan awalan 08 atau 628).',
            'email.email' => 'Format alamat email tidak valid.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
        ]);

        if (empty($validated['sponsor_code'])) {
            $validated['sponsor_code'] = $request->session()->get('replica_sponsor_code');
        }

        $result = $this->activationService->activate($validated);

        $request->session()->put('activation_success', [
            'member_code' => $result['member']->member_code,
            'name' => $result['member']->name,
            'phone' => $result['member']->phone,
            'sponsor_code' => $result['sponsor']->member_code,
            'sponsor_name' => $result['sponsor']->name,
            'plain_password' => $result['plain_password'],
            'wa_status' => $result['wa_status'],
            'product_name' => $result['code']->product_name,
        ]);

        return redirect()->route('activation.success');
    }

    public function success(Request $request): View|RedirectResponse
    {
        $summary = $request->session()->get('activation_success');
        if (! $summary) {
            return redirect()->route('home');
        }

        return view('public.success', [
            'summary' => $summary,
            'labels' => $this->rules->labels(),
        ]);
    }
}
