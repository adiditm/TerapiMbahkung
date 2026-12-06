<?php

namespace Tests\Feature;

use App\Models\RuleConfig;
use App\Models\User;
use App\Services\RuleConfigService;
use App\Services\WaGatewayService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WaGatewayServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_meta_cloud_api_sends_the_approved_template_with_the_activation_message(): void
    {
        RuleConfig::query()->where('key', 'wa_gateway_provider')->update(['value' => 'meta_cloud_api']);
        RuleConfig::query()->where('key', 'wa_meta_access_token')->update(['value' => 'test-meta-token']);
        RuleConfig::query()->where('key', 'wa_meta_phone_number_id')->update(['value' => '123456789']);
        RuleConfig::query()->where('key', 'wa_meta_template_name')->update(['value' => 'aktivasi_terapi_mbahkung']);
        RuleConfig::query()->where('key', 'wa_meta_template_language')->update(['value' => 'id']);
        app(RuleConfigService::class)->clearCache();

        Http::preventStrayRequests();
        Http::fake([
            'https://graph.facebook.com/v27.0/123456789/messages' => Http::response([
                'messages' => [['id' => 'wamid.test-message-id']],
            ], 200),
        ]);

        $member = User::query()->where('member_code', 'TM-00001')->firstOrFail();
        $log = app(WaGatewayService::class)->sendActivationNotification($member, 'Password123!');

        $this->assertSame('sent', $log->status);
        $this->assertSame('meta_cloud_api', $log->provider);

        Http::assertSent(function (Request $request): bool {
            $payload = $request->data();

            return $request->url() === 'https://graph.facebook.com/v27.0/123456789/messages'
                && $request->hasHeader('Authorization', 'Bearer test-meta-token')
                && $payload['messaging_product'] === 'whatsapp'
                && $payload['to'] === '628123456001'
                && $payload['type'] === 'template'
                && $payload['template']['name'] === 'aktivasi_terapi_mbahkung'
                && $payload['template']['language']['code'] === 'id'
                && str_contains($payload['template']['components'][0]['parameters'][0]['text'], 'Password123!');
        });
    }

    public function test_meta_cloud_api_logs_a_failure_when_template_configuration_is_incomplete(): void
    {
        RuleConfig::query()->where('key', 'wa_gateway_provider')->update(['value' => 'meta_cloud_api']);
        RuleConfig::query()->where('key', 'wa_meta_access_token')->update(['value' => 'test-meta-token']);
        app(RuleConfigService::class)->clearCache();

        Http::preventStrayRequests();

        $member = User::query()->where('member_code', 'TM-00001')->firstOrFail();
        $log = app(WaGatewayService::class)->sendActivationNotification($member, 'Password123!');

        $this->assertSame('failed', $log->status);
        $this->assertStringContainsString('Phone Number ID', (string) $log->response_payload);
        Http::assertNothingSent();
    }
}
