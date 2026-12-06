<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $settings = [
            [
                'key' => 'wa_meta_phone_number_id',
                'value' => '',
                'type' => 'string',
                'group' => 'wa',
                'label' => 'Meta Phone Number ID',
                'description' => 'Phone Number ID dari WhatsApp Cloud API resmi Meta.',
            ],
            [
                'key' => 'wa_meta_template_name',
                'value' => '',
                'type' => 'string',
                'group' => 'wa',
                'label' => 'Nama Template Meta',
                'description' => 'Nama template Meta yang sudah disetujui dan memiliki satu parameter BODY.',
            ],
            [
                'key' => 'wa_meta_template_language',
                'value' => 'id',
                'type' => 'string',
                'group' => 'wa',
                'label' => 'Bahasa Template Meta',
                'description' => 'Kode bahasa template Meta, misalnya id atau id_ID.',
            ],
        ];

        foreach ($settings as $setting) {
            DB::table('rules_config')->updateOrInsert(
                ['key' => $setting['key']],
                [...$setting, 'created_at' => $now, 'updated_at' => $now],
            );
        }
    }

    public function down(): void
    {
        DB::table('rules_config')
            ->whereIn('key', [
                'wa_meta_phone_number_id',
                'wa_meta_template_name',
                'wa_meta_template_language',
            ])
            ->delete();
    }
};
