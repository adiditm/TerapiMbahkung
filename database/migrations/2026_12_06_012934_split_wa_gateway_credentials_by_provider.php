<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $provider = (string) DB::table('rules_config')->where('key', 'wa_gateway_provider')->value('value');
        $legacyToken = (string) DB::table('rules_config')->where('key', 'wa_api_token')->value('value');
        $settings = [
            ['key' => 'wa_fonnte_api_token', 'value' => '', 'type' => 'string', 'group' => 'wa', 'label' => 'Fonnte API Token', 'description' => 'Token API untuk Fonnte.'],
            ['key' => 'wa_starsender_api_token', 'value' => '', 'type' => 'string', 'group' => 'wa', 'label' => 'StarSender API Token', 'description' => 'Token API untuk StarSender.'],
            ['key' => 'wa_wablas_api_token', 'value' => '', 'type' => 'string', 'group' => 'wa', 'label' => 'Wablas API Token', 'description' => 'Token API untuk Wablas.'],
            ['key' => 'wa_meta_access_token', 'value' => '', 'type' => 'string', 'group' => 'wa', 'label' => 'Meta Access Token', 'description' => 'Permanent atau system-user access token untuk Meta Cloud API.'],
        ];

        foreach ($settings as $setting) {
            DB::table('rules_config')->updateOrInsert(
                ['key' => $setting['key']],
                [...$setting, 'created_at' => $now, 'updated_at' => $now],
            );
        }

        $targetKey = match ($provider) {
            'fonnte' => 'wa_fonnte_api_token',
            'starsender' => 'wa_starsender_api_token',
            'wablas' => 'wa_wablas_api_token',
            'meta_cloud_api' => 'wa_meta_access_token',
            default => null,
        };

        if ($targetKey !== null && $legacyToken !== '') {
            DB::table('rules_config')->where('key', $targetKey)->update([
                'value' => $legacyToken,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('rules_config')
            ->whereIn('key', [
                'wa_fonnte_api_token',
                'wa_starsender_api_token',
                'wa_wablas_api_token',
                'wa_meta_access_token',
            ])
            ->delete();
    }
};
