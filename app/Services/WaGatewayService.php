<?php

namespace App\Services;

use App\Models\User;
use App\Models\WaNotificationLog;
use Illuminate\Support\Facades\Http;

class WaGatewayService
{
    public function __construct(private readonly RuleConfigService $rules) {}

    public function sendActivationNotification(User $member, string $plainPassword): WaNotificationLog
    {
        $template = (string) $this->rules->get(
            'wa_activation_template',
            "Halo *{name}*,\n\nAktivasi produk *Terapi Mbahkung* berhasil.\nID Mitra: *{member_code}*\nPassword: *{password}*\nLink Replika: {replica_url}\nLogin: {login_url}"
        );

        $replicaUrl = rtrim((string) config('app.url'), '/').'/'.$member->member_code;
        $loginUrl = rtrim((string) config('app.url'), '/').'/login';

        $message = str_replace(
            ['{name}', '{member_code}', '{password}', '{replica_url}', '{login_url}'],
            [$member->name, $member->member_code, $plainPassword, $replicaUrl, $loginUrl],
            $template
        );

        return $this->dispatch($member->phone, $message, $member->id);
    }

    public function resend(WaNotificationLog $log): WaNotificationLog
    {
        return $this->dispatch($log->phone, $log->message, $log->user_id);
    }

    public function dispatch(string $phone, string $message, ?int $userId = null): WaNotificationLog
    {
        $normalizedPhone = PhoneNormalizer::normalize($phone);
        $provider = strtolower(trim((string) $this->rules->get('wa_gateway_provider', 'log')));
        $token = trim((string) $this->rules->get('wa_api_token', ''));

        $log = WaNotificationLog::create([
            'user_id' => $userId,
            'phone' => $normalizedPhone,
            'message' => $message,
            'provider' => $provider,
            'status' => 'queued',
        ]);

        if ($provider === 'log' || $token === '') {
            $log->update([
                'status' => 'simulated',
                'response_payload' => json_encode(['simulated' => true, 'note' => $token === '' ? 'API token kosong (mode simulasi)' : 'Mode log']),
                'sent_at' => now(),
            ]);

            return $log;
        }

        try {
            $response = match ($provider) {
                'fonnte' => Http::timeout(10)
                    ->withHeaders(['Authorization' => $token])
                    ->post('https://api.fonnte.com/send', [
                        'target' => $normalizedPhone,
                        'message' => $message,
                        'delay' => '5-12',
                    ]),
                'starsender' => Http::timeout(10)
                    ->withHeaders(['Authorization' => $token])
                    ->post('https://api.starsender.online/api/send', [
                        'messageType' => 'text',
                        'to' => $normalizedPhone,
                        'body' => $message,
                    ]),
                'wablas' => Http::timeout(10)
                    ->withHeaders(['Authorization' => $token])
                    ->post('https://pati.wablas.com/api/send-message', [
                        'phone' => $normalizedPhone,
                        'message' => $message,
                    ]),
                default => null,
            };

            if ($response && $response->successful()) {
                $log->update([
                    'status' => 'sent',
                    'response_payload' => substr($response->body(), 0, 2000),
                    'sent_at' => now(),
                ]);
            } else {
                $log->update([
                    'status' => 'failed',
                    'response_payload' => $response ? ('HTTP '.$response->status().': '.substr($response->body(), 0, 1500)) : 'Unsupported provider',
                ]);
            }
        } catch (\Throwable $e) {
            $log->update([
                'status' => 'failed',
                'response_payload' => substr($e->getMessage(), 0, 1500),
            ]);
        }

        return $log;
    }
}
