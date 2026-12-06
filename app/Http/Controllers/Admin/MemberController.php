<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\MatahariNetworkService;
use App\Services\PhoneNormalizer;
use App\Services\RuleConfigService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function __construct(
        private readonly MatahariNetworkService $network,
        private readonly RuleConfigService $rules,
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $query = User::query()
            ->with(['networkNode.sponsor'])
            ->where('role', 'member');

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('member_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $members = $query->orderByDesc('is_company_root')->orderByDesc('id')->paginate(20)->withQueryString();

        return view('admin.members', [
            'labels' => $this->rules->labels(),
            'levelEnabled' => $this->rules->isLevelBonusEnabled(),
            'members' => $members,
            'search' => $search,
        ]);
    }

    public function show(User $user): View
    {
        $user->load(['networkNode.sponsor', 'bonuses.sourceMember']);
        $genSummary = $this->network->getGenerationSummary($user);
        $directReferrals = $this->network->getDownlineQuery($user, 1)->limit(20)->get();

        return view('admin.member_show', [
            'labels' => $this->rules->labels(),
            'levelEnabled' => $this->rules->isLevelBonusEnabled(),
            'member' => $user,
            'genSummary' => $genSummary,
            'directReferrals' => $directReferrals,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'phone' => ['required', 'string', 'min:9', 'max:24'],
            'email' => ['nullable', 'email', 'max:120', Rule::unique('users', 'email')->ignore($user->id)],
            'bank_name' => ['nullable', 'string', 'max:80'],
            'bank_account_no' => ['nullable', 'string', 'max:50'],
            'bank_account_name' => ['nullable', 'string', 'max:120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $user->update([
            'name' => trim($validated['name']),
            'phone' => PhoneNormalizer::normalize($validated['phone']),
            'email' => ! empty($validated['email']) ? strtolower(trim($validated['email'])) : null,
            'bank_name' => $validated['bank_name'] ? trim($validated['bank_name']) : null,
            'bank_account_no' => $validated['bank_account_no'] ? trim($validated['bank_account_no']) : null,
            'bank_account_name' => $validated['bank_account_name'] ? trim($validated['bank_account_name']) : null,
            'is_active' => $user->is_company_root ? true : $request->boolean('is_active'),
        ]);

        return back()->with('success', "Data {$user->member_code} berhasil diperbarui.");
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validateWithBag('passwordReset', [
            'password' => ['required', 'string', 'min:6', 'max:64', 'confirmed'],
        ], [
            'password.required' => 'Masukkan kata sandi baru.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user->update(['password' => Hash::make($validated['password'])]);

        return back()->with('success', "Kata sandi {$user->member_code} berhasil diperbarui.");
    }
}
