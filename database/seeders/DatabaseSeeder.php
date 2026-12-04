<?php

namespace Database\Seeders;

use App\Models\ActivationCode;
use App\Models\Bonus;
use App\Models\NetworkNode;
use App\Models\PayoutBatch;
use App\Models\User;
use App\Models\WaNotificationLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RuleConfigSeeder::class,
            CmsPageSeeder::class,
        ]);

        $passwordHash = Hash::make('Password123!');
        $now = now();

        // 1. Admin Account
        $admin = User::firstOrCreate(
            ['member_code' => 'ADMIN'],
            [
                'name' => 'Admin Pusat Terapi Mbahkung',
                'phone' => '628110000001',
                'email' => 'admin@terapimbahkung.com',
                'password' => $passwordHash,
                'role' => 'admin',
                'is_active' => true,
                'is_company_root' => false,
                'activated_at' => $now,
            ]
        );

        // 2. Company Root Account (MBAHKUNG)
        $root = User::firstOrCreate(
            ['member_code' => 'MBAHKUNG'],
            [
                'name' => 'Terapi Mbahkung Pusat',
                'phone' => '628110000000',
                'email' => 'pusat@terapimbahkung.com',
                'password' => $passwordHash,
                'role' => 'member',
                'bank_name' => 'BCA',
                'bank_account_no' => '0001234567',
                'bank_account_name' => 'Terapi Mbahkung Pusat',
                'is_active' => true,
                'is_company_root' => true,
                'activated_at' => $now->copy()->subDays(30),
            ]
        );

        $rootNode = NetworkNode::firstOrCreate(
            ['user_id' => $root->id],
            [
                'sponsor_id' => null,
                'level' => 0,
                'sponsor_path' => '/'.$root->id.'/',
                'joined_at' => $now->copy()->subDays(30),
            ]
        );

        // 3. Demo Matahari Tree Members (3 Gen-1, 3 Gen-2, 2 Gen-3)
        $demoMembers = [
            ['code' => 'TM-00001', 'name' => 'Hendra Wijaya', 'phone' => '628123456001', 'email' => 'hendra@example.com', 'sponsor' => 'MBAHKUNG', 'bank' => 'BCA', 'acc' => '6470329805', 'days_ago' => 20],
            ['code' => 'TM-00002', 'name' => 'Siti Rahmawati', 'phone' => '628123456002', 'email' => 'siti@example.com', 'sponsor' => 'MBAHKUNG', 'bank' => 'BRI', 'acc' => '034101009912501', 'days_ago' => 18],
            ['code' => 'TM-00003', 'name' => 'Agus Pratama', 'phone' => '628123456003', 'email' => 'agus@example.com', 'sponsor' => 'MBAHKUNG', 'bank' => 'Mandiri', 'acc' => '1370008899123', 'days_ago' => 15],
            ['code' => 'TM-00004', 'name' => 'Budi Santoso', 'phone' => '628123456004', 'email' => 'budi@example.com', 'sponsor' => 'TM-00001', 'bank' => 'BCA', 'acc' => '5220314455', 'days_ago' => 12],
            ['code' => 'TM-00005', 'name' => 'Dewi Lestari', 'phone' => '628123456005', 'email' => 'dewi@example.com', 'sponsor' => 'TM-00001', 'bank' => 'BNI', 'acc' => '0288112233', 'days_ago' => 9],
            ['code' => 'TM-00006', 'name' => 'Rudi Hartono', 'phone' => '628123456006', 'email' => 'rudi@example.com', 'sponsor' => 'TM-00002', 'bank' => 'BRI', 'acc' => '034101007712509', 'days_ago' => 7],
            ['code' => 'TM-00007', 'name' => 'Fajar Nugroho', 'phone' => '628123456007', 'email' => 'fajar@example.com', 'sponsor' => 'TM-00004', 'bank' => 'BSI', 'acc' => '7123456789', 'days_ago' => 4],
            ['code' => 'TM-00008', 'name' => 'Andi Kurniawan', 'phone' => '628123456008', 'email' => 'andi@example.com', 'sponsor' => 'TM-00004', 'bank' => 'BCA', 'acc' => '8810223344', 'days_ago' => 2],
        ];

        $usersByCode = ['MBAHKUNG' => $root];
        $nodesByCode = ['MBAHKUNG' => $rootNode];

        $batch = PayoutBatch::firstOrCreate(
            ['batch_code' => 'PAY-DEMO-001'],
            [
                'period_start' => $now->copy()->subDays(25)->toDateString(),
                'period_end' => $now->copy()->subDays(10)->toDateString(),
                'total_members' => 2,
                'total_amount' => 400000,
                'paid_at' => $now->copy()->subDays(10),
                'created_by' => $admin->id,
                'notes' => 'Batch transfer awal periode demo',
            ]
        );

        foreach ($demoMembers as $index => $item) {
            $joinedAt = $now->copy()->subDays($item['days_ago']);
            $member = User::firstOrCreate(
                ['member_code' => $item['code']],
                [
                    'name' => $item['name'],
                    'phone' => $item['phone'],
                    'email' => $item['email'],
                    'password' => $passwordHash,
                    'role' => 'member',
                    'bank_name' => $item['bank'],
                    'bank_account_no' => $item['acc'],
                    'bank_account_name' => $item['name'],
                    'is_active' => true,
                    'is_company_root' => false,
                    'activated_at' => $joinedAt,
                ]
            );

            $sponsorUser = $usersByCode[$item['sponsor']];
            $sponsorNode = $nodesByCode[$item['sponsor']];

            $node = NetworkNode::firstOrCreate(
                ['user_id' => $member->id],
                [
                    'sponsor_id' => $sponsorUser->id,
                    'level' => $sponsorNode->level + 1,
                    'sponsor_path' => $sponsorNode->sponsor_path.$member->id.'/',
                    'joined_at' => $joinedAt,
                ]
            );

            $usersByCode[$item['code']] = $member;
            $nodesByCode[$item['code']] = $node;

            $usedCodeStr = 'TMK-USED-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT);
            $actCode = ActivationCode::firstOrCreate(
                ['code' => $usedCodeStr],
                [
                    'batch_name' => 'BATCH-INIT-01',
                    'product_name' => 'Minyak Terapi Mbahkung 60ml',
                    'omzet_value' => 350000,
                    'point_value' => 1,
                    'status' => 'used',
                    'used_by_user_id' => $member->id,
                    'used_at' => $joinedAt,
                    'created_by' => $admin->id,
                ]
            );

            if (! Bonus::where('source_user_id', $member->id)->where('type', 'sponsor')->exists()) {
                $isPaid = $item['days_ago'] >= 12;
                Bonus::create([
                    'user_id' => $sponsorUser->id,
                    'source_user_id' => $member->id,
                    'activation_code_id' => $actCode->id,
                    'type' => 'sponsor',
                    'generation' => 1,
                    'bonus_date' => $joinedAt->toDateString(),
                    'omzet_amount' => 350000,
                    'gross_amount' => 100000,
                    'admin_fee' => 0,
                    'net_amount' => 100000,
                    'status' => $isPaid ? 'paid' : 'pending',
                    'payout_batch_id' => $isPaid ? $batch->id : null,
                    'notes' => 'Komisi penjualan langsung aktivasi '.$member->member_code,
                ]);
            }

            if (! WaNotificationLog::where('user_id', $member->id)->exists()) {
                WaNotificationLog::create([
                    'user_id' => $member->id,
                    'phone' => $member->phone,
                    'message' => "Halo {$member->name}, aktivasi Terapi Mbahkung ({$member->member_code}) berhasil.",
                    'provider' => 'log',
                    'status' => 'simulated',
                    'response_payload' => json_encode(['demo' => true]),
                    'sent_at' => $joinedAt,
                ]);
            }
        }

        // 4. 15 Available Demo Activation Codes
        for ($i = 1; $i <= 15; $i++) {
            $codeStr = 'TMK-DEMO-'.str_pad((string) $i, 4, '0', STR_PAD_LEFT);
            ActivationCode::firstOrCreate(
                ['code' => $codeStr],
                [
                    'batch_name' => 'BATCH-DEMO-UAT',
                    'product_name' => 'Minyak Terapi Mbahkung 60ml',
                    'omzet_value' => 350000,
                    'point_value' => 1,
                    'status' => 'available',
                    'created_by' => $admin->id,
                ]
            );
        }
    }
}
