<?php

namespace App\Http\Controllers;

use App\Services\PasswordResetService;
use App\Services\RuleConfigService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function __construct(
        private readonly PasswordResetService $passwordReset,
        private readonly RuleConfigService $rules,
    ) {}

    public function showForgotForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('member.dashboard');
        }

        return view('auth.forgot-password', [
            'labels' => $this->rules->labels(),
        ]);
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'identity' => ['required', 'string', 'max:120'],
        ], [
            'identity.required' => 'Masukkan ID Mitra, No. WhatsApp, atau Email akun Anda.',
        ]);

        $this->passwordReset->requestReset($validated['identity']);

        return back()->with(
            'status',
            'Jika akun terdaftar dan aktif, tautan reset kata sandi telah dikirim ke WhatsApp terdaftar (berlaku '.PasswordResetService::TOKEN_TTL_MINUTES.' menit).'
        );
    }

    public function showResetForm(Request $request, string $token): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('member.dashboard');
        }

        $memberCode = strtoupper(trim((string) $request->query('code', '')));
        $targetUser = $memberCode !== '' ? $this->passwordReset->validateToken($memberCode, $token) : null;

        return view('auth.reset-password', [
            'labels' => $this->rules->labels(),
            'token' => $token,
            'memberCode' => $memberCode,
            'targetUser' => $targetUser,
            'tokenValid' => $targetUser !== null,
        ]);
    }

    public function reset(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'member_code' => ['required', 'string', 'max:32'],
            'password' => ['required', 'string', 'min:6', 'max:64', 'confirmed'],
        ], [
            'password.required' => 'Masukkan kata sandi baru Anda.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $ok = $this->passwordReset->resetPassword(
            $validated['member_code'],
            $validated['token'],
            $validated['password']
        );

        if (! $ok) {
            return back()->withErrors([
                'token' => 'Tautan reset kata sandi tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.',
            ]);
        }

        return redirect()
            ->route('login')
            ->with('status', 'Kata sandi Anda berhasil diubah. Silakan masuk dengan kata sandi baru.');
    }
}
