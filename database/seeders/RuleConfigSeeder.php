<?php

namespace Database\Seeders;

use App\Models\RuleConfig;
use Illuminate\Database\Seeder;

class RuleConfigSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            // General & Branding
            [
                'key' => 'brand_name',
                'value' => 'Terapi Mbahkung',
                'type' => 'string',
                'group' => 'branding',
                'label' => 'Nama Brand',
                'description' => 'Nama brand utama yang tampil di header, title, dan notifikasi.',
            ],
            [
                'key' => 'brand_tagline',
                'value' => 'Produk Asli & Program Kemitraan Resmi',
                'type' => 'string',
                'group' => 'branding',
                'label' => 'Tagline Brand',
                'description' => 'Subjudul pada banner halaman aktivasi & replika.',
            ],
            [
                'key' => 'company_root_code',
                'value' => 'MBAHKUNG',
                'type' => 'string',
                'group' => 'branding',
                'label' => 'ID Pusat Perusahaan',
                'description' => 'ID referensi default jika pendaftar datang tanpa URL replika.',
            ],

            // Disguised Terminology Labels
            [
                'key' => 'label_member',
                'value' => 'Mitra',
                'type' => 'string',
                'group' => 'labels',
                'label' => 'Istilah Member',
                'description' => 'Istilah pengganti kata Member/Downline di web.',
            ],
            [
                'key' => 'label_sponsor',
                'value' => 'Mitra Pengundang',
                'type' => 'string',
                'group' => 'labels',
                'label' => 'Istilah Sponsor',
                'description' => 'Istilah pengganti kata Sponsor di halaman publik & member.',
            ],
            [
                'key' => 'label_sponsor_bonus',
                'value' => 'Komisi Penjualan Langsung',
                'type' => 'string',
                'group' => 'labels',
                'label' => 'Istilah Bonus Sponsor',
                'description' => 'Label untuk Bonus Sponsor.',
            ],
            [
                'key' => 'label_level_bonus',
                'value' => 'Komisi Pengembangan Generasi',
                'type' => 'string',
                'group' => 'labels',
                'label' => 'Istilah Bonus Level',
                'description' => 'Label untuk Bonus Level/Generasi.',
            ],
            [
                'key' => 'label_network',
                'value' => 'Jaringan Kemitraan',
                'type' => 'string',
                'group' => 'labels',
                'label' => 'Istilah Genealogi',
                'description' => 'Label menu struktur jaringan bunga matahari.',
            ],

            // Sponsor Bonus
            [
                'key' => 'sponsor_bonus_amount',
                'value' => '100000',
                'type' => 'integer',
                'group' => 'bonus',
                'label' => 'Nominal Bonus Sponsor (Rp)',
                'description' => 'Komisi langsung per aktivasi mitra baru.',
            ],
            [
                'key' => 'admin_fee_percent',
                'value' => '0',
                'type' => 'integer',
                'group' => 'bonus',
                'label' => 'Potongan Admin (%)',
                'description' => 'Persentase potongan biaya admin dari komisi bruto (0-50).',
            ],

            // Feature Flags (HIDDEN BY DEFAULT)
            [
                'key' => 'feature_level_bonus_enabled',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'features',
                'label' => 'Aktifkan Bonus Level / Generasi',
                'description' => 'Jika nonaktif (0), bonus generasi & laporannya disembunyikan dari tampilan.',
            ],
            [
                'key' => 'feature_visual_tree_enabled',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'features',
                'label' => 'Aktifkan Visual Pohon Matahari',
                'description' => 'Jika nonaktif (0), hanya tampilan tabel generasi yang tampil di Member Area.',
            ],

            // Level Bonus Settings (Prepared & Ready)
            [
                'key' => 'level_bonus_depth',
                'value' => '5',
                'type' => 'integer',
                'group' => 'level_bonus',
                'label' => 'Kedalaman Level Generasi',
                'description' => 'Jumlah generasi ke atas yang menerima bonus level (1-10).',
            ],
            [
                'key' => 'level_bonus_gen_1',
                'value' => '25000',
                'type' => 'integer',
                'group' => 'level_bonus',
                'label' => 'Bonus Generasi 1 (Rp)',
                'description' => 'Komisi level untuk sponsor langsung (Gen 1).',
            ],
            [
                'key' => 'level_bonus_gen_2',
                'value' => '15000',
                'type' => 'integer',
                'group' => 'level_bonus',
                'label' => 'Bonus Generasi 2 (Rp)',
                'description' => 'Komisi level untuk generasi ke-2.',
            ],
            [
                'key' => 'level_bonus_gen_3',
                'value' => '10000',
                'type' => 'integer',
                'group' => 'level_bonus',
                'label' => 'Bonus Generasi 3 (Rp)',
                'description' => 'Komisi level untuk generasi ke-3.',
            ],
            [
                'key' => 'level_bonus_gen_4',
                'value' => '5000',
                'type' => 'integer',
                'group' => 'level_bonus',
                'label' => 'Bonus Generasi 4 (Rp)',
                'description' => 'Komisi level untuk generasi ke-4.',
            ],
            [
                'key' => 'level_bonus_gen_5',
                'value' => '5000',
                'type' => 'integer',
                'group' => 'level_bonus',
                'label' => 'Bonus Generasi 5 (Rp)',
                'description' => 'Komisi level untuk generasi ke-5.',
            ],
            [
                'key' => 'max_daily_level_bonus',
                'value' => '1000000',
                'type' => 'integer',
                'group' => 'level_bonus',
                'label' => 'Batas Max Bonus Level / Hari (Rp)',
                'description' => 'Batas maksimal bonus level harian per mitra.',
            ],
            [
                'key' => 'max_daily_level_omzet',
                'value' => '10000000',
                'type' => 'integer',
                'group' => 'level_bonus',
                'label' => 'Batas Max Omzet Level / Hari (Rp)',
                'description' => 'Batas maksimal omzet aktivasi yang dihitung per mitra per hari.',
            ],

            // WA Gateway
            [
                'key' => 'wa_gateway_provider',
                'value' => 'log',
                'type' => 'string',
                'group' => 'wa',
                'label' => 'Provider WA Gateway',
                'description' => 'Pilihan provider: log (simulasi), fonnte, starsender, wablas, atau Meta Cloud API resmi.',
            ],
            [
                'key' => 'wa_fonnte_api_token',
                'value' => '',
                'type' => 'string',
                'group' => 'wa',
                'label' => 'Fonnte API Token',
                'description' => 'Token API untuk Fonnte.',
            ],
            [
                'key' => 'wa_starsender_api_token',
                'value' => '',
                'type' => 'string',
                'group' => 'wa',
                'label' => 'StarSender API Token',
                'description' => 'Token API untuk StarSender.',
            ],
            [
                'key' => 'wa_wablas_api_token',
                'value' => '',
                'type' => 'string',
                'group' => 'wa',
                'label' => 'Wablas API Token',
                'description' => 'Token API untuk Wablas.',
            ],
            [
                'key' => 'wa_meta_access_token',
                'value' => '',
                'type' => 'string',
                'group' => 'wa',
                'label' => 'Meta Access Token',
                'description' => 'Permanent atau system-user access token untuk Meta Cloud API.',
            ],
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
            [
                'key' => 'wa_activation_template',
                'value' => "Halo *{name}*,\n\nSelamat! Aktivasi produk *Terapi Mbahkung* Anda berhasil.\n\nID Mitra: *{member_code}*\nPassword: *{password}*\nLink Replika Anda: {replica_url}\nLogin Member: {login_url}\n\nTerima kasih telah bergabung bersama Terapi Mbahkung.",
                'type' => 'text',
                'group' => 'wa',
                'label' => 'Template Pesan WA Aktivasi',
                'description' => 'Placeholder: {name}, {member_code}, {password}, {replica_url}, {login_url}',
            ],
        ];

        foreach ($defaults as $row) {
            RuleConfig::firstOrCreate(['key' => $row['key']], $row);
        }
    }
}
