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

    public function test_public_cms_pages_render_and_preserve_replica_whatsapp(): void
    {
        // Visit replica URL first to bind TM-00001 into session
        $this->get('/TM-00001')
            ->assertStatus(200)
            ->assertSee('wa.me/628123456001')
            ->assertSee('Manfaat &amp; Bahan', false)
            ->assertSee('Cara Pakai');

        foreach (['manfaat-bahan', 'cara-pakai', 'kemitraan', 'faq'] as $slug) {
            $this->get('/halaman/'.$slug)
                ->assertStatus(200)
                ->assertSee('wa.me/628123456001')
                ->assertSee('TM-00001');
        }

        $this->get('/halaman/cara-pakai')
            ->assertStatus(200)
            ->assertSee('Download Panduan Cara Pakai Lengkap (PDF)');
    }

    public function test_cara_pakai_pdf_download_and_inline_preview_work(): void
    {
        $download = $this->get('/halaman/cara-pakai/download');
        $download->assertStatus(200);
        $download->assertHeader('Content-Type', 'application/pdf');
        $content = file_get_contents($download->getFile()->getPathname());
        $this->assertStringStartsWith('%PDF-', $content);

        $inline = $this->get('/halaman/cara-pakai/download?inline=1');
        $inline->assertStatus(200);
        $inline->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_admin_can_manage_cms_pages_sanitize_xss_and_manage_pdf(): void
    {
        $member = User::where('member_code', 'TM-00001')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();

        // Non-admin blocked
        $this->actingAs($member)->get('/admin/cms')->assertStatus(403);

        // Admin index
        $this->actingAs($admin)->get('/admin/cms')
            ->assertStatus(200)
            ->assertSee('manfaat-bahan')
            ->assertSee('cara-pakai');

        // Admin edits page with XSS attempt -> script stripped
        $page = CmsPage::where('slug', 'manfaat-bahan')->firstOrFail();
        $this->actingAs($admin)->put('/admin/cms/'.$page->id, [
            'nav_label' => 'Manfaat & Bahan',
            'title' => 'Manfaat Terupdate',
            'subtitle' => 'Subjudul baru',
            'content' => '<h2>Judul Aman</h2><p onclick="alert(1)">Isi aman</p><script>alert("xss")</script>',
            'sort_order' => 1,
            'is_published' => '1',
            'show_in_nav' => '1',
        ])->assertRedirect('/admin/cms/'.$page->id.'/edit');

        $this->get('/halaman/manfaat-bahan')
            ->assertStatus(200)
            ->assertSee('Manfaat Terupdate')
            ->assertSee('Judul Aman')
            ->assertDontSee('<script>', false)
            ->assertDontSee('onclick=', false);

        // Admin creates custom page with PDF upload, then deletes it
        $fakePdf = UploadedFile::fake()->create('test-panduan.pdf', 120, 'application/pdf');
        $this->actingAs($admin)->post('/admin/cms', [
            'slug' => 'panduan-tambahan',
            'nav_label' => 'Panduan Extra',
            'title' => 'Panduan Tambahan',
            'content' => '<p>Konten tambahan.</p>',
            'attachment_label' => 'Unduh Panduan Extra',
            'attachment_pdf' => $fakePdf,
            'sort_order' => 10,
            'is_published' => '1',
            'show_in_nav' => '1',
        ])->assertRedirect('/admin/cms');

        $custom = CmsPage::where('slug', 'panduan-tambahan')->firstOrFail();
        $this->assertTrue($custom->hasAttachment());

        $this->get('/halaman/panduan-tambahan')
            ->assertStatus(200)
            ->assertSee('Unduh Panduan Extra');

        // Delete PDF attachment
        $this->actingAs($admin)->delete('/admin/cms/'.$custom->id.'/attachment')->assertRedirect();
        $custom->refresh();
        $this->assertFalse($custom->hasAttachment());

        // Core page cannot be deleted
        $this->actingAs($admin)->delete('/admin/cms/'.$page->id)->assertSessionHas('error');
        $this->assertDatabaseHas('cms_pages', ['id' => $page->id]);

        // Custom page can be deleted
        $this->actingAs($admin)->delete('/admin/cms/'.$custom->id)->assertRedirect('/admin/cms');
        $this->assertDatabaseMissing('cms_pages', ['id' => $custom->id]);
    }
}
