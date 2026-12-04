<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\PhoneNormalizer;
use App\Services\RuleConfigService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(private readonly RuleConfigService $rules) {}

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('member.dashboard');
        }

        return view('auth.login', [
            'labels' => $this->rules->labels(),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'identity' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string'],
        ], [
            'identity.required' => 'Masukkan ID Mitra, No. WhatsApp, atau Email.',
            'password.required' => 'Masukkan kata sandi Anda.',
        ]);

        $identity = trim($credentials['identity']);
        $upper = strtoupper($identity);
        $lower = strtolower($identity);
        $normalizedPhone = PhoneNormalizer::normalize($identity);

        $user = User::query()
            ->where(function ($q) use ($upper, $lower, $normalizedPhone): void {
                $q->whereRaw('UPPER(member_code) = ?', [$upper])
                    ->orWhere('email', $lower);

                if ($normalizedPhone !== '') {
                    $q->orWhere('phone', $normalizedPhone);
                }
            })
            ->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withInput($request->only('identity'))
                ->withErrors(['identity' => 'ID/Nomor/Email atau kata sandi tidak cocok.']);
        }

        if (! $user->is_active) {
            return back()
                ->withInput($request->only('identity'))
                ->withErrors(['identity' => 'Akun Anda sedang dinonaktifkan. Hubungi Admin Pusat.']);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return $user->isAdmin()
            ? redirect()->intended(route('admin.dashboard'))
            : redirect()->intended(route('member.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
