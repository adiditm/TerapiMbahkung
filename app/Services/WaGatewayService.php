<?php

namespace App\Services;

use App\Models\User;
use App\Models\WaNotificationLog;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class WaGatewayService
{
    private const META_CLOUD_API = 'meta_cloud_api';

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

    public function sendPasswordResetLink(User $user, string $resetUrl, int $expiresMinutes = 60): WaNotificationLog
    {
        $brandName = (string) $this->rules->get('brand_name', 'Terapi Mbahkung');
        $message = "Halo *{$user->name}*,\n\n"
            ."Kami menerima permintaan reset kata sandi untuk akun *{$brandName}* (ID: *{$user->member_code}*).\n\n"
            ."Silakan buka tautan berikut untuk membuat kata sandi baru (berlaku {$expiresMinutes} menit):\n"
            ."{$resetUrl}\n\n"
            .'Abaikan pesan ini jika Anda tidak merasa mengajukan permintaan reset kata sandi.';

        return $this->dispatch($user->phone, $message, $user->id);
    }

    public function dispatch(string $phone, string $message, ?int $userId = null): WaNotificationLog
    {
        $normalizedPhone = PhoneNormalizer::normalize($phone);
        $provider = strtolower(trim((string) $this->rules->get('wa_gateway_provider', 'log')));
        $token = $this->tokenForProvider($provider);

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
                self::META_CLOUD_API => $this->sendMetaCloudApiTemplate(
                    $normalizedPhone,
                    $message,
                    $token,
                ),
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

    private function sendMetaCloudApiTemplate(string $phone, string $message, string $token): Response
    {
        $phoneNumberId = trim((string) $this->rules->get('wa_meta_phone_number_id', ''));
        $templateName = trim((string) $this->rules->get('wa_meta_template_name', ''));
        $templateLanguage = trim((string) $this->rules->get('wa_meta_template_language', 'id'));

        if ($phoneNumberId === '' || $templateName === '') {
            throw new \RuntimeException('Phone Number ID atau nama template Meta Cloud API belum diisi.');
        }

        $graphVersion = (string) config('services.meta_whatsapp.graph_version', 'v27.0');

        return Http::acceptJson()
            ->withToken($token)
            ->connectTimeout(3)
            ->timeout(10)
            ->post("https://graph.facebook.com/{$graphVersion}/{$phoneNumberId}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $phone,
                'type' => 'template',
                'template' => [
                    'name' => $templateName,
                    'language' => ['code' => $templateLanguage],
                    'components' => [
                        [
                            'type' => 'body',
                            'parameters' => [
                                ['type' => 'text', 'text' => $message],
                            ],
                        ],
                    ],
                ],
            ]);
    }

    private function tokenForProvider(string $provider): string
    {
        $key = match ($provider) {
            'fonnte' => 'wa_fonnte_api_token',
            'starsender' => 'wa_starsender_api_token',
            'wablas' => 'wa_wablas_api_token',
            self::META_CLOUD_API => 'wa_meta_access_token',
            default => null,
        };

        return $key === null ? '' : trim((string) $this->rules->get($key, ''));
    }
}
