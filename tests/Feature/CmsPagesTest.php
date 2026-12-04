<?php

namespace Tests\Feature;

use App\Models\CmsPage;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CmsPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_two_menu_public_pages_render_and_preserve_replica_whatsapp(): void
    {
        $this->assertEquals(2, CmsPage::count());

        // Visit replica URL first to bind TM-00001 into session
        $this->get('/TM-00001')
            ->assertStatus(200)
            ->assertSee('Produk &amp; Cara Pakai', false)
            ->assertSee('Aktivasi &amp; Kemitraan', false)
            ->assertSee('Download Panduan Cara Pakai Lengkap (PDF)')
            ->assertSee('wa.me/628123456001');

        // Navigate to /aktivasi and ensure replica sponsor + dynamic WA persist
        $this->get('/aktivasi')
            ->assertStatus(200)
            ->assertSee('Hendra Wijaya')
            ->assertSee('TM-00001')
            ->assertSee('wa.me/628123456001')
            ->assertSee('Aktivasi Produk &amp; Program Kemitraan', false);
    }

    public function test_panduan_pdf_download_and_inline_preview_work(): void
    {
        $download = $this->get('/panduan-pdf');
        $download->assertStatus(200);
        $download->assertHeader('Content-Type', 'application/pdf');
        $content = file_get_contents($download->getFile()->getPathname());
        $this->assertStringStartsWith('%PDF-', $content);

        $inline = $this->get('/panduan-pdf?inline=1');
        $inline->assertStatus(200);
        $inline->assertHeader('Content-Type', 'application/pdf');

        $bySlug = $this->get('/halaman/beranda/download');
        $bySlug->assertStatus(200);
        $bySlug->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_admin_can_edit_two_cms_pages_sanitize_xss_and_manage_pdf(): void
    {
        $member = User::where('member_code', 'TM-00001')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($member)->get('/admin/cms')->assertStatus(403);

        $this->actingAs($admin)->get('/admin/cms')
            ->assertStatus(200)
            ->assertSee('Produk &amp; Cara Pakai', false)
            ->assertSee('Aktivasi &amp; Kemitraan', false);

        $beranda = CmsPage::where('slug', 'beranda')->firstOrFail();
        $this->actingAs($admin)->get('/admin/cms/'.$beranda->id.'/edit')
            ->assertStatus(200)
            ->assertSee('cmsWysiwygEditor')
            ->assertSee('Visual (WYSIWYG)')
            ->assertSee('Edit Kode HTML (Opsional)');

        $this->actingAs($admin)->put('/admin/cms/'.$beranda->id, [
            'nav_label' => 'Produk & Cara Pakai',
            'title' => 'Terapi Mbahkung Update',
            'subtitle' => 'Subjudul baru',
            'content' => "<h2>Panduan&nbsp;Aman</h2><p onclick=\"alert(1)\">Isi\xC2\xA0aman</p><script>alert(\"xss\")</script>",
            'attachment_label' => 'Unduh Panduan Terbaru',
            'sort_order' => 1,
        ])->assertRedirect('/admin/cms/'.$beranda->id.'/edit');

        $beranda->refresh();
        $this->assertStringNotContainsString('&nbsp;', $beranda->content);
        $this->assertStringNotContainsString("\xC2\xA0", $beranda->content);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Terapi Mbahkung Update')
            ->assertSee('Panduan Aman')
            ->assertSee('Isi aman')
            ->assertSee('Unduh Panduan Terbaru')
            ->assertDontSee('&nbsp;', false)
            ->assertDontSee("\xC2\xA0", false)
            ->assertDontSee('<script>', false)
            ->assertDontSee('onclick=', false);

        // Upload PDF on kemitraan page then remove it
        $kemitraan = CmsPage::where('slug', 'kemitraan')->firstOrFail();
        $fakePdf = UploadedFile::fake()->create('brosur-mitra.pdf', 100, 'application/pdf');
        $this->actingAs($admin)->put('/admin/cms/'.$kemitraan->id, [
            'nav_label' => 'Aktivasi & Kemitraan',
            'title' => $kemitraan->title,
            'subtitle' => $kemitraan->subtitle,
            'content' => $kemitraan->content,
            'attachment_label' => 'Download Brosur Kemitraan',
            'attachment_pdf' => $fakePdf,
        ])->assertRedirect('/admin/cms/'.$kemitraan->id.'/edit');

        $kemitraan->refresh();
        $this->assertTrue($kemitraan->hasAttachment());
        $this->get('/aktivasi')->assertStatus(200)->assertSee('Download Brosur Kemitraan');

        $this->actingAs($admin)->delete('/admin/cms/'.$kemitraan->id.'/attachment')->assertRedirect();
        $kemitraan->refresh();
        $this->assertFalse($kemitraan->hasAttachment());
    }

    public function test_brand_logo_image_renders_on_public_login_and_admin_pages(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('images/logo-tm.png', false)
            ->assertDontSee('>TM<', false);

        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('images/logo-tm.png', false)
            ->assertDontSee('>TM<', false);

        $this->actingAs($admin)->get('/admin/cms')
            ->assertStatus(200)
            ->assertSee('images/logo-tm.png', false)
            ->assertDontSee('>TM<', false);
    }
}
