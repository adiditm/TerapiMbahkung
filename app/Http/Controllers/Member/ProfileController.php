<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Services\PhoneNormalizer;
use App\Services\RuleConfigService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(private readonly RuleConfigService $rules) {}

    public function edit(Request $request): View
    {
        return view('member.profile', [
            'user' => $request->user(),
            'labels' => $this->rules->labels(),
            'levelEnabled' => $this->rules->isLevelBonusEnabled(),
            'visualEnabled' => $this->rules->isVisualTreeEnabled(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'phone' => ['required', 'string', 'min:9', 'max:24'],
            'email' => ['nullable', 'email', 'max:120', Rule::unique('users', 'email')->ignore($user->id)],
            'bank_name' => ['nullable', 'string', 'max:80'],
            'bank_account_no' => ['nullable', 'string', 'max:50'],
            'bank_account_name' => ['nullable', 'string', 'max:120'],
            'new_password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $update = [
            'name' => trim($validated['name']),
            'phone' => PhoneNormalizer::normalize($validated['phone']),
            'email' => ! empty($validated['email']) ? strtolower(trim($validated['email'])) : null,
            'bank_name' => $validated['bank_name'] ? trim($validated['bank_name']) : null,
            'bank_account_no' => $validated['bank_account_no'] ? trim($validated['bank_account_no']) : null,
            'bank_account_name' => $validated['bank_account_name'] ? trim($validated['bank_account_name']) : null,
        ];

        if (! empty($validated['new_password'])) {
            $update['password'] = Hash::make($validated['new_password']);
        }

        $user->update($update);

        return back()->with('success', 'Profil & rekening pencairan berhasil diperbarui.');
    }
}
