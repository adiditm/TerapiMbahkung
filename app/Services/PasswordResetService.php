<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PasswordResetService
{
    public const TOKEN_TTL_MINUTES = 60;

    public function __construct(
        private readonly WaGatewayService $waGateway,
        private readonly RuleConfigService $rules,
    ) {}

    public function findActiveUserByIdentity(string $identity): ?User
    {
        $trimmed = trim($identity);
        if ($trimmed === '') {
            return null;
        }

        $upper = strtoupper($trimmed);
        $lower = strtolower($trimmed);
        $normalizedPhone = PhoneNormalizer::normalize($trimmed);

        return User::query()
            ->where('is_active', true)
            ->where(function ($q) use ($upper, $lower, $normalizedPhone): void {
                $q->whereRaw('UPPER(member_code) = ?', [$upper])
                    ->orWhereRaw('LOWER(email) = ?', [$lower]);

                if ($normalizedPhone !== '') {
                    $q->orWhere('phone', $normalizedPhone);
                }
            })
            ->first();
    }

    public function requestReset(string $identity): bool
    {
        $user = $this->findActiveUserByIdentity($identity);
        if (! $user) {
            return false;
        }

        $plainToken = bin2hex(random_bytes(32));
        $key = strtoupper($user->member_code);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $key],
            [
                'token' => Hash::make($plainToken),
                'created_at' => now(),
            ]
        );

        $resetUrl = route('password.reset', [
            'token' => $plainToken,
            'code' => $user->member_code,
        ]);

        $this->waGateway->sendPasswordResetLink($user, $resetUrl, self::TOKEN_TTL_MINUTES);

        if (! empty($user->email)) {
            $brandName = (string) $this->rules->get('brand_name', 'Terapi Mbahkung');
            $body = "Halo {$user->name},\n\n"
                ."Silakan buka tautan berikut untuk membuat kata sandi baru akun {$brandName} ({$user->member_code}) "
                .'dalam '.self::TOKEN_TTL_MINUTES." menit:\n{$resetUrl}\n\n"
                .'Abaikan pesan ini jika Anda tidak meminta reset kata sandi.';

            try {
                Mail::raw($body, function ($message) use ($user, $brandName): void {
                    $message->to($user->email)
                        ->subject("Reset Kata Sandi {$brandName} ({$user->member_code})");
                });
            } catch (\Throwable) {
                // Email delivery is optional; WhatsApp notification already recorded.
            }
        }

        return true;
    }

    public function validateToken(string $memberCode, string $plainToken): ?User
    {
        $key = strtoupper(trim($memberCode));
        if ($key === '' || trim($plainToken) === '') {
            return null;
        }

        $record = DB::table('password_reset_tokens')->where('email', $key)->first();
        if (! $record || empty($record->created_at)) {
            return null;
        }

        if (Carbon::parse($record->created_at)->lt(now()->subMinutes(self::TOKEN_TTL_MINUTES))) {
            return null;
        }

        if (! Hash::check($plainToken, (string) $record->token)) {
            return null;
        }

        return User::query()
            ->whereRaw('UPPER(member_code) = ?', [$key])
            ->where('is_active', true)
            ->first();
    }

    public function resetPassword(string $memberCode, string $plainToken, string $newPassword): bool
    {
        return DB::transaction(function () use ($memberCode, $plainToken, $newPassword): bool {
            $user = $this->validateToken($memberCode, $plainToken);
            if (! $user) {
                return false;
            }

            $user->forceFill([
                'password' => Hash::make($newPassword),
                'remember_token' => Str::random(60),
            ])->save();

            DB::table('password_reset_tokens')
                ->where('email', strtoupper($user->member_code))
                ->delete();

            return true;
        });
    }
}
