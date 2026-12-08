<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WaNotificationLog;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_can_set_member_password_with_confirmation_and_non_admin_is_forbidden(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $member = User::where('member_code', 'TM-00001')->firstOrFail();
        $root = User::where('member_code', 'MBAHKUNG')->firstOrFail();

        $this->actingAs($member)
            ->post('/admin/mitra/'.$root->id.'/reset-password', [
                'password' => 'RahasiaBaru123',
                'password_confirmation' => 'RahasiaBaru123',
            ])
            ->assertStatus(403);

        // Detail page renders explicit password & confirmation inputs (no random reset button)
        $this->actingAs($admin)
            ->get('/admin/mitra/'.$root->id)
            ->assertStatus(200)
            ->assertSee('Ubah Kata Sandi Mitra')
            ->assertSee('name="password"', false)
            ->assertSee('name="password_confirmation"', false)
            ->assertSee('Simpan Kata Sandi Baru');

        // Mismatched confirmation fails in passwordReset bag without updating hash
        $this->actingAs($admin)
            ->from('/admin/mitra/'.$root->id)
            ->post('/admin/mitra/'.$root->id.'/reset-password', [
                'password' => 'BaruAman99',
                'password_confirmation' => 'TidakCocok',
            ])
            ->assertRedirect('/admin/mitra/'.$root->id)
            ->assertSessionHasErrorsIn('passwordReset', ['password']);

        $root->refresh();
        $this->assertTrue(Hash::check('Password123!', $root->password));

        // Matching confirmation updates password cleanly
        $this->actingAs($admin)
            ->from('/admin/mitra/'.$root->id)
            ->post('/admin/mitra/'.$root->id.'/reset-password', [
                'password' => 'MbahkungBaru2026!',
                'password_confirmation' => 'MbahkungBaru2026!',
            ])
            ->assertRedirect('/admin/mitra/'.$root->id)
            ->assertSessionHas('success');

        $root->refresh();
        $this->assertTrue(Hash::check('MbahkungBaru2026!', $root->password));

        auth()->logout();
        $this->post('/login', [
            'identity' => 'MBAHKUNG',
            'password' => 'MbahkungBaru2026!',
        ])->assertRedirect('/member');
    }

    public function test_forgot_password_and_whatsapp_token_reset_flow_works_and_tokens_are_single_use(): void
    {
        $member = User::where('member_code', 'TM-00001')->firstOrFail();
        $member->update(['email' => null]);

        // /login exposes forgot-password link and view-password eye toggle
        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('Lupa kata sandi?')
            ->assertSee(route('password.request'), false)
            ->assertSee('showPassword', false)
            ->assertSee('Lihat kata sandi');

        // Unknown identity returns neutral status without creating token
        $this->from('/lupa-password')
            ->post('/lupa-password', ['identity' => 'TIDAK-ADA-999'])
            ->assertRedirect('/lupa-password')
            ->assertSessionHas('status');

        $this->assertSame(0, DB::table('password_reset_tokens')->count());

        // Request reset for TM-00001 (even without email)
        $this->from('/lupa-password')
            ->post('/lupa-password', ['identity' => 'tm-00001'])
            ->assertRedirect('/lupa-password')
            ->assertSessionHas('status');

        $record = DB::table('password_reset_tokens')->where('email', 'TM-00001')->first();
        $this->assertNotNull($record);

        $waLog = WaNotificationLog::where('user_id', $member->id)->latest('id')->firstOrFail();
        $this->assertMatchesRegularExpression('/\/reset-password\/([a-f0-9]{64})\?code=TM-00001/', $waLog->message);
        preg_match('/\/reset-password\/([a-f0-9]{64})\?code=TM-00001/', $waLog->message, $matches);
        $plainToken = $matches[1];

        // Valid token renders reset form
        $this->get("/reset-password/{$plainToken}?code=TM-00001")
            ->assertStatus(200)
            ->assertSee('Buat Kata Sandi Baru')
            ->assertSee('TM-00001')
            ->assertSee('Simpan Kata Sandi Baru');

        // Mismatched confirmation rejects without consuming token
        $this->from("/reset-password/{$plainToken}?code=TM-00001")
            ->post('/reset-password', [
                'token' => $plainToken,
                'member_code' => 'TM-00001',
                'password' => 'SandiBaru99',
                'password_confirmation' => 'SalahKonfirmasi',
            ])
            ->assertRedirect("/reset-password/{$plainToken}?code=TM-00001")
            ->assertSessionHasErrors(['password']);

        // Valid confirmation resets password and deletes token
        $this->post('/reset-password', [
            'token' => $plainToken,
            'member_code' => 'TM-00001',
            'password' => 'SandiBaru2026!',
            'password_confirmation' => 'SandiBaru2026!',
        ])
            ->assertRedirect('/login')
            ->assertSessionHas('status');

        $this->assertNull(DB::table('password_reset_tokens')->where('email', 'TM-00001')->first());

        // Consumed token cannot be reused
        $this->get("/reset-password/{$plainToken}?code=TM-00001")
            ->assertStatus(200)
            ->assertSee('Tautan reset kata sandi tidak valid atau sudah kedaluwarsa.');

        // New password works for login
        $this->post('/login', [
            'identity' => 'TM-00001',
            'password' => 'SandiBaru2026!',
        ])->assertRedirect('/member');

        // Expired token is rejected
        auth()->logout();
        $this->post('/lupa-password', ['identity' => 'MBAHKUNG'])->assertRedirect();
        $rootLog = WaNotificationLog::whereHas('user', fn ($q) => $q->where('member_code', 'MBAHKUNG'))
            ->latest('id')
            ->firstOrFail();
        preg_match('/\/reset-password\/([a-f0-9]{64})\?code=MBAHKUNG/', $rootLog->message, $rootMatches);
        $expiredToken = $rootMatches[1];

        DB::table('password_reset_tokens')
            ->where('email', 'MBAHKUNG')
            ->update(['created_at' => now()->subMinutes(65)]);

        $this->get("/reset-password/{$expiredToken}?code=MBAHKUNG")
            ->assertStatus(200)
            ->assertSee('Tautan reset kata sandi tidak valid atau sudah kedaluwarsa.');
    }
}
