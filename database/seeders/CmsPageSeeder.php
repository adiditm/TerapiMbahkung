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

        $pages = [
            [
                'slug' => 'beranda',
                'nav_label' => 'Produk',
                'title' => 'Terapi Mbahkung — Minyak Herbal Perawatan Pria Dewasa',
                'subtitle' => 'Racikan herbal tradisional alami untuk kebugaran, kelancaran sirkulasi lokal, dan keharmonisan rumah tangga dengan privasi terjaga.',
                'meta_description' => 'Produk resmi Minyak Herbal Terapi Mbahkung untuk perawatan vitalitas pria dewasa. Aktifkan kode keaslian kemasan dan dapatkan web replika mitra.',
                'content' => '<p>Diformulasikan secara tradisional dari minyak herbal pilihan khusus untuk pemakaian luar pria dewasa. Setiap botol resmi dilengkapi stiker kode keaslian yang dapat langsung diaktifkan secara online.</p>',
                'attachment_path' => null,
                'attachment_label' => null,
                'is_published' => true,
                'show_in_nav' => false,
                'sort_order' => 0,
            ],
            [
                'slug' => 'manfaat-bahan',
                'nav_label' => 'Manfaat & Bahan',
                'title' => 'Manfaat & Komposisi Bahan Herbal Alami',
                'subtitle' => 'Mengenal khasiat dan bahan alami pilihan di dalam Minyak Terapi Mbahkung untuk perawatan luar pria dewasa.',
                'meta_description' => 'Komposisi herbal alami dan manfaat Minyak Terapi Mbahkung untuk kebugaran, kenyamanan, dan kepercayaan diri pria dewasa.',
                'content' => <<<'HTML'
<h2>Diracik Khusus untuk Perawatan Luar Pria Dewasa</h2>
<p>Minyak Herbal <strong>Terapi Mbahkung</strong> menggabungkan sari bahan nabati pilihan yang diproses secara higienis untuk memberikan sensasi hangat nyaman, membantu relaksasi otot, serta mendukung vitalitas pria secara alami tanpa bahan kimia keras.</p>

<h3>Manfaat Utama Pemakaian Teratur</h3>
<ul>
  <li><strong>Menunjang Sirkulasi Lokal:</strong> Pijatan lembut dengan minyak hangat membantu melancarkan aliran darah di area perawatan.</li>
  <li><strong>Menjaga Kebugaran &amp; Elastisitas:</strong> Membantu jaringan tetap lentur, sehat, dan terasa lebih prima.</li>
  <li><strong>Meningkatkan Kepercayaan Diri:</strong> Performa yang terjaga membantu mendukung keharmonisan pasangan secara alami.</li>
  <li><strong>Nyaman &amp; Tidak Lengket:</strong> Tekstur minyak mudah meresap saat dipijat dan nyaman dibilas sebelum beraktivitas atau berhubungan.</li>
</ul>

<h3>Komposisi Bahan Alami Pilihan</h3>
<ul>
  <li><strong>Ekstrak Herbal Nusantara:</strong> Minyak atsiri tradisional yang memberikan kehangatan lembut untuk relaksasi otot lokal.</li>
  <li><strong>Minyak Nabati Murni:</strong> Berfungsi sebagai minyak pelumas alami saat pemijatan sehingga kulit tetap lembap dan terhindar dari gesekan berlebih.</li>
  <li><strong>Minyak Esensial Penyeimbang:</strong> Membantu menjaga aroma tetap bersih, segar, dan menenangkan.</li>
</ul>

<blockquote>
  <strong>Catatan Penting:</strong> Produk ini diformulasikan khusus untuk <strong>pemakaian luar saja</strong>. Gunakan secara teratur sesuai panduan cara pakai resmi untuk hasil perawatan yang nyaman dan optimal.
</blockquote>
HTML,
                'attachment_path' => null,
                'attachment_label' => null,
                'is_published' => true,
                'show_in_nav' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'cara-pakai',
                'nav_label' => 'Cara Pakai',
                'title' => 'Panduan Resmi Cara Pakai Terapi Mbahkung',
                'subtitle' => 'Ikuti 3 langkah praktis pemakaian luar agar penyerapan optimal, aman, dan nyaman. Tersedia dokumen PDF yang dapat Anda simpan.',
                'meta_description' => 'Panduan lengkap cara pakai Minyak Terapi Mbahkung dalam 3 langkah aman beserta file PDF resmi yang bisa diunduh.',
                'content' => <<<'HTML'
<h2>3 Langkah Cara Pakai yang Aman &amp; Teratur</h2>
<p>Agar khasiat herbal terserap maksimal dan tetap nyaman di kulit, pastikan Anda mengikuti urutan pemakaian di bawah ini secara konsisten.</p>

<h3>Langkah 1 — Persiapan &amp; Kebersihan</h3>
<ol>
  <li>Bersihkan area perawatan dengan air hangat dan sabun lembut, lalu keringkan menggunakan handuk bersih.</li>
  <li>Kocok botol <strong>Terapi Mbahkung</strong> secara perlahan sebelum menuangkan minyak.</li>
  <li>Untuk pemakaian pertama kali, disarankan mencoba 1–2 tetes terlebih dahulu untuk memastikan kenyamanan kulit.</li>
</ol>

<h3>Langkah 2 — Oles &amp; Pijat Lembut Searah</h3>
<ol>
  <li>Tuangkan <strong>3–5 tetes</strong> minyak ke telapak tangan.</li>
  <li>Oleskan secara merata dari pangkal hingga ujung (hindari area sensitif/lubang).</li>
  <li>Lakukan pijatan lembut searah ke depan selama <strong>5–10 menit</strong> dengan tekanan ringan yang nyaman (tidak perlu ditarik keras).</li>
</ol>

<h3>Langkah 3 — Diamkan &amp; Bilas Bersih</h3>
<ul>
  <li>Diamkan selama <strong>30–60 menit</strong> agar minyak meresap sempurna.</li>
  <li>Bilas bersih menggunakan air dan sabun sebelum berhubungan intim dengan pasangan.</li>
  <li>Gunakan secara rutin <strong>1–2 kali sehari</strong> (pagi dan malam menjelang istirahat).</li>
</ul>

<blockquote>
  <strong>Peringatan Keamanan:</strong> Hanya untuk pemakaian luar. Jangan diminum, hindari luka terbuka, dan simpan botol tertutup rapat di tempat sejuk terhindar dari sinar matahari langsung.
</blockquote>
HTML,
                'attachment_path' => 'panduan-cara-pakai-terapi-mbahkung.pdf',
                'attachment_label' => 'Download Panduan Cara Pakai Lengkap (PDF)',
                'is_published' => true,
                'show_in_nav' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'kemitraan',
                'nav_label' => 'Kemitraan',
                'title' => 'Program Kemitraan Penjualan Langsung',
                'subtitle' => 'Setiap pemilik produk resmi otomatis berkesempatan memiliki Website Replika pribadi dan memperoleh komisi referensi langsung.',
                'meta_description' => 'Informasi program kemitraan resmi Terapi Mbahkung: aktivasi kode kemasan, web replika pribadi, dan komisi penjualan langsung.',
                'content' => <<<'HTML'
<h2>Cara Bergabung Menjadi Mitra Resmi</h2>
<p>Program kemitraan <strong>Terapi Mbahkung</strong> dirancang sederhana dan transparan tanpa kewajiban belanja bulanan yang memberatkan. Cukup dengan membeli produk asli dan mengaktifkan kode stiker kemasan, Anda langsung terdaftar sebagai Mitra Resmi.</p>

<h3>Keuntungan Menjadi Mitra Terapi Mbahkung</h3>
<ul>
  <li><strong>Website Replika Pribadi Otomatis:</strong> Setelah aktivasi berhasil, Anda langsung mendapatkan link web replika pribadi (misal <code>terapimbahkung.com/ID-ANDA</code>).</li>
  <li><strong>Tombol Konsultasi WA Otomatis:</strong> Calon pembeli yang membuka link replika Anda akan langsung diarahkan ke nomor WhatsApp Anda saat menekan tombol konsultasi/order.</li>
  <li><strong>Komisi Penjualan Langsung:</strong> Setiap kali calon pembeli atau rekan Anda melakukan aktivasi kode produk melalui link replika Anda, komisi langsung tercatat otomatis di Area Mitra.</li>
  <li><strong>Pantau Jaringan &amp; Pencairan Transparan:</strong> Seluruh riwayat jaringan, komisi menunggu transfer, hingga bukti transfer batch dapat dipantau real-time dari HP.</li>
</ul>

<h3>3 Langkah Memulai</h3>
<ol>
  <li>Siapkan <strong>Kode Aktivasi</strong> yang tertempel di segel botol kemasan Anda.</li>
  <li>Isi formulir aktivasi sederhana (Kode Produk, Nama Lengkap sesuai rekening, dan Nomor WhatsApp aktif).</li>
  <li>Bagikan URL website replika Anda ke calon pelanggan atau melalui media sosial dengan tetap menjaga etika dan privasi.</li>
</ol>
HTML,
                'attachment_path' => null,
                'attachment_label' => null,
                'is_published' => true,
                'show_in_nav' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'faq',
                'nav_label' => 'FAQ',
                'title' => 'Pertanyaan yang Sering Diajukan (FAQ)',
                'subtitle' => 'Jawaban cepat seputar keamanan produk, privasi pengiriman, verifikasi keaslian segel, dan pendaftaran mitra.',
                'meta_description' => 'Tanya jawab lengkap seputar Minyak Herbal Terapi Mbahkung, privasi kemasan, cara cek keaslian, dan cara order.',
                'content' => <<<'HTML'
<h3>Apakah privasi pengiriman &amp; kemasan dijaga?</h3>
<p>Ya. Seluruh pengiriman produk dari pusat maupun mitra resmi dikemas menggunakan kardus/amplop polos yang rapi tanpa mencantumkan nama produk secara mencolok di luar paket, sehingga privasi Anda tetap aman.</p>

<h3>Bagaimana cara memastikan produk yang saya beli asli?</h3>
<p>Setiap kemasan asli <strong>Terapi Mbahkung</strong> memiliki stiker segel berisi kode aktivasi alfanumerik unik. Masukkan kode tersebut di halaman utama website ini—sistem akan memverifikasi keasliannya secara instan dan kode hanya dapat digunakan satu kali.</p>

<h3>Apakah aman untuk pemakaian rutin?</h3>
<p>Produk diracik dari minyak herbal alami khusus untuk pemakaian luar. Ikuti aturan pakai 1–2 kali sehari dan bilas bersih sebelum berhubungan intim. Jika kulit terasa sangat sensitif, hentikan pemakaian.</p>

<h3>Saya sudah membeli produk tetapi tidak punya ID Mitra Pengundang, harus isi apa?</h3>
<p>Anda tetap dapat langsung mengaktifkan kode produk. Jika Anda mengakses halaman utama tanpa link mitra tertentu, sistem otomatis menghubungkan aktivasi Anda ke akun resmi pusat (<strong>MBAHKUNG</strong>).</p>

<h3>Bagaimana cara memesan produk ulang atau konsultasi sebelum membeli?</h3>
<p>Klik tombol <strong>Konsultasi / Pesan via WhatsApp</strong> yang tampil di halaman ini untuk terhubung langsung dengan mitra pengundang Anda atau layanan pusat.</p>
HTML,
                'attachment_path' => null,
                'attachment_label' => null,
                'is_published' => true,
                'show_in_nav' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($pages as $page) {
            CmsPage::firstOrCreate(['slug' => $page['slug']], $page);
        }
    }
}
