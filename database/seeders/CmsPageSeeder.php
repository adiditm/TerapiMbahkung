<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class CmsPageSeeder extends Seeder
{
    public function run(): void
    {
        $cmsDir = storage_path('app/cms');
        File::ensureDirectoryExists($cmsDir);

        $sourcePdf = database_path('seeders/assets/panduan-cara-pakai-terapi-mbahkung.pdf');
        $targetPdf = $cmsDir.'/panduan-cara-pakai-terapi-mbahkung.pdf';
        if (is_file($sourcePdf) && ! is_file($targetPdf)) {
            File::copy($sourcePdf, $targetPdf);
        }

        $berandaData = [
            'slug' => 'beranda',
            'nav_label' => 'Produk & Cara Pakai',
            'title' => 'Terapi Mbahkung — Minyak Herbal Perawatan Pria Dewasa',
            'subtitle' => 'Racikan herbal tradisional alami untuk kebugaran, kelancaran sirkulasi lokal, dan keharmonisan rumah tangga dengan privasi terjaga.',
            'meta_description' => 'Produk resmi Minyak Herbal Terapi Mbahkung. Ketahui manfaat, bahan alami, cara pakai lengkap dengan panduan PDF, dan privasi pengiriman.',
            'content' => <<<'HTML'
<h2>Manfaat &amp; Komposisi Bahan Alami Pilihan</h2>
<p>Minyak Herbal <strong>Terapi Mbahkung</strong> diracik secara higienis dari bahan nabati tradisional pilihan khusus untuk <strong>pemakaian luar pria dewasa</strong>. Teksturnya nyaman, memberikan sensasi hangat lembut, dan tidak mengandung bahan kimia keras.</p>
<ul>
  <li><strong>Menunjang Sirkulasi Lokal:</strong> Pijatan lembut dengan minyak hangat membantu melancarkan aliran darah di area perawatan.</li>
  <li><strong>Menjaga Kebugaran &amp; Elastisitas:</strong> Membantu jaringan tetap lentur, sehat, dan terasa lebih prima.</li>
  <li><strong>Nyaman &amp; Mudah Dibilas:</strong> Mudah meresap saat dipijat dan nyaman dibilas sebelum beraktivitas atau berhubungan.</li>
</ul>

<h2>3 Langkah Cara Pakai yang Aman &amp; Teratur</h2>
<ol>
  <li><strong>Persiapan &amp; Kebersihan:</strong> Bersihkan area perawatan dengan air hangat dan sabun lembut, keringkan, lalu kocok botol perlahan sebelum digunakan.</li>
  <li><strong>Oles &amp; Pijat Lembut Searah:</strong> Tuangkan <strong>3–5 tetes</strong> minyak ke telapak tangan, oleskan merata dari pangkal hingga ujung (hindari area sensitif/lubang), lalu pijat lembut searah ke depan selama <strong>5–10 menit</strong>.</li>
  <li><strong>Diamkan &amp; Bilas Bersih:</strong> Diamkan <strong>30–60 menit</strong> agar meresap sempurna, kemudian bilas bersih sebelum berhubungan intim. Gunakan rutin 1–2 kali sehari.</li>
</ol>

<blockquote>
  <strong>Catatan Keamanan:</strong> Khusus pemakaian luar, jangan diminum, dan hentikan pemakaian bila muncul iritasi kulit berlebih. Simpan di tempat sejuk terhindar dari matahari langsung.
</blockquote>

<h2>Pertanyaan Singkat (FAQ)</h2>
<h3>Apakah privasi pengiriman &amp; kemasan dijaga?</h3>
<p>Ya. Seluruh paket dikirim menggunakan kemasan polos rapi tanpa mencantumkan nama produk secara mencolok di luar paket.</p>

<h3>Bagaimana cara memastikan produk asli?</h3>
<p>Setiap kemasan asli memiliki stiker segel berisi kode aktivasi unik. Cek keasliannya langsung di menu <strong>Aktivasi &amp; Kemitraan</strong>—kode hanya bisa dipakai satu kali.</p>
HTML,
            'attachment_path' => 'panduan-cara-pakai-terapi-mbahkung.pdf',
            'attachment_label' => 'Download Panduan Cara Pakai Lengkap (PDF)',
            'is_published' => true,
            'show_in_nav' => true,
            'sort_order' => 1,
        ];

        $kemitraanData = [
            'slug' => 'kemitraan',
            'nav_label' => 'Aktivasi & Kemitraan',
            'title' => 'Aktivasi Produk & Program Kemitraan',
            'subtitle' => 'Verifikasi keaslian kode segel kemasan sekaligus aktifkan akun Mitra Resmi dan Website Replika pribadi Anda.',
            'meta_description' => 'Aktivasi kode kemasan produk Terapi Mbahkung untuk verifikasi keaslian sekaligus membuka akses Mitra Resmi dan web replika.',
            'content' => <<<'HTML'
<h2>Cara Bergabung Menjadi Mitra Resmi</h2>
<p>Program kemitraan <strong>Terapi Mbahkung</strong> dirancang sederhana dan transparan tanpa kewajiban belanja bulanan. Cukup dengan membeli produk asli dan mengaktifkan kode stiker kemasan di formulir di samping, akun Mitra Anda langsung aktif.</p>

<h3>Keuntungan Bagi Mitra Terdaftar</h3>
<ul>
  <li><strong>Website Replika Pribadi Otomatis:</strong> Dapatkan URL pribadi (contoh: <code>terapimbahkung.com/ID-ANDA</code>) langsung setelah aktivasi.</li>
  <li><strong>Tombol Konsultasi WA Otomatis:</strong> Pengunjung yang membuka link replika Anda langsung terhubung ke nomor WhatsApp Anda saat menekan tombol pesan/konsultasi.</li>
  <li><strong>Komisi Penjualan Langsung:</strong> Setiap aktivasi kode melalui link replika Anda otomatis mencatat komisi di Area Mitra.</li>
  <li><strong>Laporan Transparan:</strong> Pantau daftar referensi, riwayat komisi, dan jadwal transfer kapan saja lewat HP.</li>
</ul>

<h3>3 Langkah Singkat Memulai</h3>
<ol>
  <li>Siapkan <strong>Kode Aktivasi</strong> yang tertempel di segel botol kemasan Anda.</li>
  <li>Isi formulir aktivasi (Kode Produk, Nama Lengkap sesuai rekening, dan Nomor WhatsApp aktif).</li>
  <li>Masuk ke Area Mitra dan bagikan link replika pribadi Anda secara aman dan privat.</li>
</ol>
HTML,
            'attachment_path' => null,
            'attachment_label' => null,
            'is_published' => true,
            'show_in_nav' => true,
            'sort_order' => 2,
        ];

        // Upgrade legacy 'beranda' if it has no PDF yet; otherwise preserve Admin edits
        $existingBeranda = CmsPage::query()->where('slug', 'beranda')->first();
        if (! $existingBeranda) {
            CmsPage::create($berandaData);
        } elseif (! $existingBeranda->attachment_path) {
            $existingBeranda->update($berandaData);
        }

        $existingKemitraan = CmsPage::query()->where('slug', 'kemitraan')->first();
        if (! $existingKemitraan) {
            CmsPage::create($kemitraanData);
        } elseif ($existingKemitraan->nav_label === 'Kemitraan') {
            $existingKemitraan->update($kemitraanData);
        }
    }
}
