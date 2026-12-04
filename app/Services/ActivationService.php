<?php

namespace App\Services;

use App\Models\ActivationCode;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ActivationService
{
    public function __construct(
        private readonly MatahariNetworkService $network,
        private readonly BonusService $bonusService,
        private readonly WaGatewayService $waGateway,
    ) {}

    /**
     * Execute product activation and member registration atomically.
     *
     * @return array{member: User, sponsor: User, plain_password: string, code: ActivationCode, wa_status: string}
     */
    public function activate(array $data): array
    {
        $rawCode = strtoupper(trim((string) ($data['activation_code'] ?? '')));
        $name = trim((string) ($data['name'] ?? ''));
        $normalizedPhone = PhoneNormalizer::normalize((string) ($data['phone'] ?? ''));
        $email = isset($data['email']) && trim((string) $data['email']) !== ''
            ? strtolower(trim((string) $data['email']))
            : null;
        $plainPassword = isset($data['password']) && trim((string) $data['password']) !== ''
            ? (string) $data['password']
            : $this->generateSimplePassword();

        $sponsorCodeInput = $data['sponsor_code'] ?? null;

        $result = DB::transaction(function () use ($rawCode, $name, $normalizedPhone, $email, $plainPassword, $sponsorCodeInput): array {
            $code = ActivationCode::query()
                ->where('code', $rawCode)
                ->lockForUpdate()
                ->first();

            if (! $code) {
                throw ValidationException::withMessages([
                    'activation_code' => 'Kode aktivasi produk tidak ditemukan. Periksa kembali kode pada kemasan.',
                ]);
            }

            if ($code->status === 'used') {
                throw ValidationException::withMessages([
                    'activation_code' => 'Kode aktivasi ini sudah pernah digunakan.',
                ]);
            }

            if ($code->status !== 'available') {
                throw ValidationException::withMessages([
                    'activation_code' => 'Kode aktivasi ini sedang dinonaktifkan.',
                ]);
            }

            if ($email !== null && User::query()->where('email', $email)->exists()) {
                throw ValidationException::withMessages([
                    'email' => 'Alamat email ini sudah terdaftar. Gunakan email lain atau kosongkan.',
                ]);
            }

            $sponsor = $this->network->resolveSponsor($sponsorCodeInput);
            $memberCode = $this->generateNextMemberCode();

            $member = User::create([
                'member_code' => $memberCode,
                'name' => $name,
                'phone' => $normalizedPhone,
                'email' => $email,
                'password' => Hash::make($plainPassword),
                'role' => 'member',
                'is_active' => true,
                'is_company_root' => false,
                'activated_at' => now(),
            ]);

            $code->update([
                'status' => 'used',
                'used_by_user_id' => $member->id,
                'used_at' => now(),
            ]);

            $this->network->attachMember($member, $sponsor);
            $member->refresh();

            $this->bonusService->awardSponsorBonus($sponsor, $member, $code);
            $this->bonusService->awardLevelBonuses($member, $code);

            return [
                'member' => $member,
                'sponsor' => $sponsor,
                'plain_password' => $plainPassword,
                'code' => $code,
            ];
        });

        // Dispatch WA notification outside DB transaction so network timeouts never roll back activation
        $waLog = $this->waGateway->sendActivationNotification($result['member'], $result['plain_password']);
        $result['wa_status'] = $waLog->status;

        return $result;
    }

    private function generateNextMemberCode(): string
    {
        $maxNum = 0;
        $existingCodes = User::query()
            ->where('member_code', 'like', 'TM-%')
            ->pluck('member_code');

        foreach ($existingCodes as $c) {
            if (preg_match('/^TM-(\d+)$/', (string) $c, $m)) {
                $maxNum = max($maxNum, (int) $m[1]);
            }
        }

        $next = $maxNum + 1;
        do {
            $candidate = 'TM-'.str_pad((string) $next, 5, '0', STR_PAD_LEFT);
            $exists = User::query()->where('member_code', $candidate)->exists();
            $next++;
        } while ($exists);

        return $candidate;
    }

    private function generateSimplePassword(): string
    {
        $chars = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        $pass = '';
        for ($i = 0; $i < 8; $i++) {
            $pass .= $chars[random_int(0, strlen($chars) - 1)];
        }

        return $pass;
    }
}
