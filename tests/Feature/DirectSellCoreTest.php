<?php

namespace Tests\Feature;

use App\Models\ActivationCode;
use App\Models\Bonus;
use App\Models\PayoutBatch;
use App\Models\RuleConfig;
use App\Models\User;
use App\Services\RuleConfigService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DirectSellCoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_landing_defaults_to_company_root_mbahkung(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('MBAHKUNG');
        $response->assertSee('Terapi Mbahkung Pusat');
    }

    public function test_replica_urls_resolve_sponsor_and_unknown_short_url_returns_404(): void
    {
        $this->get('/TM-00001')
            ->assertStatus(200)
            ->assertSee('Hendra Wijaya')
            ->assertSee('TM-00001');

        $this->get('/ref/TM-00002')
            ->assertStatus(200)
            ->assertSee('Siti Rahmawati')
            ->assertSee('TM-00002');

        $this->get('/TIDAK-ADA-999')->assertStatus(404);
    }

    public function test_activation_creates_matahari_node_awards_sponsor_bonus_and_prevents_double_use(): void
    {
        $response = $this->post('/aktivasi', [
            'activation_code' => 'TMK-DEMO-0001',
            'name' => 'Slamet Riyadi',
            'phone' => '081299988877',
            'email' => 'slamet@example.com',
            'sponsor_code' => 'TM-00001',
        ]);

        $response->assertRedirect('/aktivasi/sukses');
        $this->get('/aktivasi/sukses')
            ->assertStatus(200)
            ->assertSee('Slamet Riyadi')
            ->assertSee('Hendra Wijaya');

        $member = User::where('email', 'slamet@example.com')->firstOrFail();
        $sponsor = User::where('member_code', 'TM-00001')->firstOrFail();

        $this->assertEquals('6281299988877', $member->phone);
        $this->assertNotNull($member->networkNode);
        $this->assertEquals($sponsor->id, $member->networkNode->sponsor_id);
        $this->assertEquals($sponsor->networkNode->level + 1, $member->networkNode->level);
        $this->assertEquals($sponsor->networkNode->sponsor_path.$member->id.'/', $member->networkNode->sponsor_path);

        $code = ActivationCode::where('code', 'TMK-DEMO-0001')->firstOrFail();
        $this->assertEquals('used', $code->status);
        $this->assertEquals($member->id, $code->used_by_user_id);

        $this->assertDatabaseHas('bonuses', [
            'user_id' => $sponsor->id,
            'source_user_id' => $member->id,
            'type' => 'sponsor',
            'net_amount' => 100000,
            'status' => 'pending',
        ]);

        // Hidden level bonus should NOT be created when feature_level_bonus_enabled = 0
        $this->assertDatabaseMissing('bonuses', [
            'source_user_id' => $member->id,
            'type' => 'level',
        ]);

        // Second attempt using same code must be rejected
        $second = $this->post('/aktivasi', [
            'activation_code' => 'TMK-DEMO-0001',
            'name' => 'Orang Lain',
            'phone' => '081211122233',
        ]);
        $second->assertSessionHasErrors('activation_code');
    }

    public function test_invalid_referral_falls_back_to_mbahkung_root(): void
    {
        $this->post('/aktivasi', [
            'activation_code' => 'TMK-DEMO-0002',
            'name' => 'Wawan Setiawan',
            'phone' => '081355566677',
            'sponsor_code' => 'NOPE-999',
        ])->assertRedirect('/aktivasi/sukses');

        $root = User::where('member_code', 'MBAHKUNG')->firstOrFail();
        $member = User::where('phone', '6281355566677')->firstOrFail();

        $this->assertEquals($root->id, $member->networkNode->sponsor_id);
    }

    public function test_hidden_features_are_blocked_by_default_and_work_when_enabled(): void
    {
        $member = User::where('member_code', 'TM-00001')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();

        // Hidden by default
        $this->actingAs($member)->get('/member/jaringan')->assertStatus(200)->assertDontSee('Visual Pohon Matahari');
        $this->actingAs($member)->get('/member/jaringan/visual')->assertStatus(404);
        $this->actingAs($admin)->get('/admin/laporan/level')->assertStatus(404);

        // Enable both feature flags via RuleConfigService
        RuleConfig::where('key', 'feature_level_bonus_enabled')->update(['value' => '1']);
        RuleConfig::where('key', 'feature_visual_tree_enabled')->update(['value' => '1']);
        app(RuleConfigService::class)->clearCache();

        $this->actingAs($member)->get('/member/jaringan/visual')->assertStatus(200)->assertSee('Visual Pohon Matahari');
        $this->actingAs($admin)->get('/admin/laporan/level')->assertStatus(200);

        // Register under TM-00004 (whose sponsor is TM-00001, whose sponsor is MBAHKUNG)
        $this->post('/aktivasi', [
            'activation_code' => 'TMK-DEMO-0003',
            'name' => 'Rizky Pratama',
            'phone' => '081577788899',
            'sponsor_code' => 'TM-00004',
        ])->assertRedirect('/aktivasi/sukses');

        $newMember = User::where('phone', '6281577788899')->firstOrFail();
        $tm4 = User::where('member_code', 'TM-00004')->firstOrFail();
        $tm1 = User::where('member_code', 'TM-00001')->firstOrFail();

        // Gen 1 (TM-00004) = 25.000, Gen 2 (TM-00001) = 15.000
        $this->assertDatabaseHas('bonuses', [
            'user_id' => $tm4->id,
            'source_user_id' => $newMember->id,
            'type' => 'level',
            'generation' => 1,
            'net_amount' => 25000,
        ]);
        $this->assertDatabaseHas('bonuses', [
            'user_id' => $tm1->id,
            'source_user_id' => $newMember->id,
            'type' => 'level',
            'generation' => 2,
            'net_amount' => 15000,
        ]);
    }

    public function test_login_supports_member_code_phone_and_email(): void
    {
        $this->post('/login', ['identity' => 'TM-00001', 'password' => 'Password123!'])
            ->assertRedirect('/member');
        $this->post('/logout');

        $this->post('/login', ['identity' => '08123456001', 'password' => 'Password123!'])
            ->assertRedirect('/member');
        $this->post('/logout');

        $this->post('/login', ['identity' => 'admin@terapimbahkung.com', 'password' => 'Password123!'])
            ->assertRedirect('/admin');
    }

    public function test_admin_mark_paid_creates_payout_batch_and_csv_exports_work(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $tm1 = User::where('member_code', 'TM-00001')->firstOrFail();

        $pendingBefore = Bonus::where('user_id', $tm1->id)->where('status', 'pending')->sum('net_amount');
        $this->assertGreaterThan(0, $pendingBefore);

        $this->actingAs($admin)
            ->post('/admin/laporan/transfer/mark-paid', [
                'user_ids' => [$tm1->id],
                'notes' => 'Test Batch',
            ])
            ->assertRedirect();

        $this->assertEquals(0, Bonus::where('user_id', $tm1->id)->where('status', 'pending')->count());
        $this->assertGreaterThan(1, PayoutBatch::count());

        // Second mark-paid for same user must not create duplicate batch
        $batchCountBefore = PayoutBatch::count();
        $this->actingAs($admin)
            ->post('/admin/laporan/transfer/mark-paid', ['user_ids' => [$tm1->id]])
            ->assertSessionHas('error');
        $this->assertEquals($batchCountBefore, PayoutBatch::count());

        // CSV exports
        $this->actingAs($admin)->get('/admin/kode-aktivasi/export')->assertStatus(200)->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $this->actingAs($admin)->get('/admin/laporan/sponsor/export')->assertStatus(200)->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $this->actingAs($admin)->get('/admin/laporan/transfer/export')->assertStatus(200)->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    public function test_admin_rules_hides_level_two_plus_and_labels_gen_one_as_bonus_sponsor(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/rules')
            ->assertStatus(200)
            ->assertSee('Konfigurasi Bonus Level / Generasi, Sponsor')
            ->assertSee('Bonus Sponsor (Rp)')
            ->assertSee('name="level_bonus_gen_1"', false)
            ->assertDontSee('Kedalaman Generasi')
            ->assertDontSee('Max Bonus Level / Hari (Rp)')
            ->assertDontSee('Max Omzet Level / Hari (Rp)')
            ->assertDontSee('Bonus Gen 1 (Rp)')
            ->assertDontSee('Bonus Gen 2 (Rp)')
            ->assertDontSee('Bonus Gen 3 (Rp)')
            ->assertDontSee('Bonus Gen 4 (Rp)')
            ->assertDontSee('Bonus Gen 5 (Rp)');

        $values = app(RuleConfigService::class)->all();
        $this->actingAs($admin)
            ->from('/admin/rules')
            ->put('/admin/rules', [
                'brand_name' => $values['brand_name'],
                'brand_tagline' => $values['brand_tagline'],
                'company_root_code' => $values['company_root_code'],
                'sponsor_bonus_amount' => $values['sponsor_bonus_amount'],
                'admin_fee_percent' => $values['admin_fee_percent'],
                'level_bonus_gen_1' => 30000,
                'wa_gateway_provider' => 'log',
                'wa_activation_template' => $values['wa_activation_template'],
                'label_member' => $values['label_member'],
                'label_sponsor' => $values['label_sponsor'],
                'label_sponsor_bonus' => $values['label_sponsor_bonus'],
                'label_level_bonus' => $values['label_level_bonus'],
                'label_network' => $values['label_network'],
            ])
            ->assertRedirect('/admin/rules')
            ->assertSessionHas('success');

        $this->assertSame('30000', RuleConfig::where('key', 'level_bonus_gen_1')->value('value'));
        $this->assertSame('5', RuleConfig::where('key', 'level_bonus_depth')->value('value'));
        $this->assertSame('1000000', RuleConfig::where('key', 'max_daily_level_bonus')->value('value'));
        $this->assertSame('10000000', RuleConfig::where('key', 'max_daily_level_omzet')->value('value'));
        $this->assertSame('15000', RuleConfig::where('key', 'level_bonus_gen_2')->value('value'));
    }
}
