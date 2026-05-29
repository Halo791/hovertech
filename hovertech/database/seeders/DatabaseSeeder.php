<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\PageSetting;
use App\Models\PortfolioItem;
use App\Models\PricingPlan;
use App\Models\ProcessStep;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'Hovertech Digital Solution',
            'site_tagline' => 'Riset digital, aplikasi terintegrasi, dan transformasi data pesantren',
            'site_email' => 'hello@hovertech.my.id',
            'site_phone' => '+62 812 3456 7890',
            'site_address' => 'Jakarta, Indonesia',
            'site_whatsapp' => 'https://wa.me/6281234567890',
            'hero_eyebrow' => 'Welcome to Hovertech',
            'hero_title_1' => 'Aplikasi Manajemen',
            'hero_title_2' => 'Data Santri',
            'hero_image' => 'images/hovertech/banner-main.png',
            'hero_description' => 'Hover-Tech High Research Digital membangun sistem informasi pesantren yang mempercepat pencarian data santri, merapikan administrasi, dan menghubungkan ekosistem digital lembaga pendidikan Islam.',
            'hero_button' => 'Diskusi Aplikasi',
            'about_eyebrow' => 'Tentang Hovertech',
            'about_title_1' => 'Tim Riset Digital',
            'about_title_2' => 'Berbasis Akademik',
            'about_description' => 'Hover-Tech berdiri sejak 18 Agustus 2022 dan digerakkan oleh tim dosen Fakultas Teknologi Informasi Universitas Merdeka Malang yang aktif dalam riset, pengabdian masyarakat, dan pengembangan sistem informasi terintegrasi.',
            'about_value_1_title' => 'Aplikasi Terintegrasi',
            'about_value_1_text' => 'Kami merancang aplikasi multi platform berbasis Next.js, Laravel, dan PostgreSQL untuk kebutuhan data lembaga yang terus berkembang.',
            'about_value_2_title' => 'Transparan & Bertanggung Jawab',
            'about_value_2_text' => 'Proses dikerjakan dengan komunikasi jujur, tahapan jelas, dan komitmen penuh pada deliverable yang disepakati.',
        ];

        foreach ($settings as $key => $value) {
            PageSetting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        $this->sync(Service::class, [
            ['title' => 'Aplikasi Manajemen Data Santri', 'description' => 'Sistem pencatatan, pencarian, dan pengelolaan data santri yang cepat, rapi, dan siap dipakai untuk administrasi pesantren.', 'image' => 'images/home-2/service-img1.png'],
            ['title' => 'Website & Aplikasi Multi Platform', 'description' => 'Pengembangan frontend Next.js, backend Laravel, dan database PostgreSQL untuk sistem yang modern dan terukur.', 'image' => 'images/home-2/service-img2.png'],
            ['title' => 'Digitalisasi Ekosistem Pesantren', 'description' => 'Pendekatan holistik untuk mengubah proses manual menjadi workflow digital yang terintegrasi.', 'image' => 'images/home-2/service-img3.png'],
            ['title' => 'Maintenance, Hosting & Troubleshooting', 'description' => 'Perawatan tahunan, dukungan teknis, hosting, domain, dan peningkatan sistem untuk minimal 2000 data santri.', 'image' => 'images/home-2/service-img4.png'],
        ]);

        $this->sync(ProcessStep::class, [
            ['title' => 'Discovery', 'description' => 'Memahami kebutuhan, target pengguna, dan masalah bisnis yang perlu diselesaikan.', 'image' => 'images/home-2/prosess-img1.png'],
            ['title' => 'Strategy & Design', 'description' => 'Menyusun struktur solusi, desain pengalaman pengguna, dan prioritas fitur.', 'image' => 'images/home-2/prosess-img2.png'],
            ['title' => 'Development', 'description' => 'Membangun produk dengan standar teknis yang rapi, aman, dan mudah dikembangkan.', 'image' => 'images/home-2/prosess-img3.png'],
            ['title' => 'Launch & Optimize', 'description' => 'Deployment, monitoring, training, dan iterasi agar performa terus membaik.', 'image' => 'images/home-2/prosess-img4.png'],
        ]);

        $this->sync(PortfolioItem::class, [
            ['category' => 'Sistem Informasi', 'title' => 'Sistem Informasi Ikan Nelayan', 'image' => 'images/home-2/project-1.png'],
            ['category' => 'GIS', 'title' => 'Peta Menara Telekomunikasi', 'image' => 'images/home-2/project-2.png'],
            ['category' => 'HR System', 'title' => 'Payroll & Absensi Pengenalan Wajah', 'image' => 'images/home-2/project-3.png'],
        ]);

        $this->sync(PricingPlan::class, [
            ['name' => 'Pengembangan Aplikasi', 'price' => 'Rp11,5 jt', 'description' => 'Pembuatan Aplikasi Manajemen Data Santri sesuai proposal.', 'features' => ['Frontend Next.js', 'Backend Laravel', 'Database PostgreSQL', 'Dashboard dan pencarian data'], 'is_featured' => true],
            ['name' => 'Maintenance Tahunan', 'price' => 'Rp3,6 jt', 'description' => 'Perawatan dan troubleshooting aplikasi selama 12 bulan.', 'features' => ['Support bulanan', 'Troubleshooting', 'Monitoring dasar', 'Perbaikan berkala']],
            ['name' => 'Hosting & Domain', 'price' => 'Rp2,5 jt', 'description' => 'Kebutuhan hosting dan domain tahunan untuk minimal 2000 santri.', 'features' => ['Setup hosting', 'Domain tahunan', 'Kapasitas data santri', 'Konfigurasi awal']],
        ]);

        $this->sync(Faq::class, [
            ['question' => 'Teknologi apa yang digunakan untuk Aplikasi Manajemen Data Santri?', 'answer' => 'Proposal menggunakan frontend Next.js, backend Laravel, dan database PostgreSQL agar sistem modern, cepat, dan mudah dikembangkan.'],
            ['question' => 'Apakah aplikasi bisa menangani data santri dalam jumlah besar?', 'answer' => 'Ya. Paket hosting dan domain disiapkan untuk kebutuhan minimal 2000 santri, dengan struktur data yang rapi untuk pencarian cepat.'],
            ['question' => 'Apakah tersedia maintenance setelah aplikasi selesai?', 'answer' => 'Tersedia. Proposal mencantumkan perawatan dan troubleshooting bulanan selama satu tahun agar aplikasi tetap berjalan stabil.'],
            ['question' => 'Apakah Hover-Tech hanya mengerjakan aplikasi pesantren?', 'answer' => 'Tidak. Portofolio tim mencakup sistem informasi nelayan, GIS menara telekomunikasi, payroll, absensi pengenalan wajah, desain 2D/3D, dan digital marketing.'],
        ]);

        $this->sync(Testimonial::class, [
            ['name' => 'Ingenio Indonesia', 'company' => 'Bimbingan Belajar Kedokteran', 'quote' => 'Hover-Tech menjadi mitra pengembangan digital untuk kebutuhan sistem pembelajaran dan operasional yang terus berkembang.'],
            ['name' => 'Deoksi Beauty Clinic', 'company' => 'Klinik Kecantikan Malang', 'quote' => 'Pendampingan teknologi membantu proses digital berjalan lebih rapi, komunikatif, dan mudah dipahami tim.'],
            ['name' => 'Diskominfo Kabupaten Malang', 'company' => 'Mitra Insidentil', 'quote' => 'Kolaborasi teknologi dilakukan dengan pendekatan riset, kebutuhan lapangan, dan implementasi yang bertanggung jawab.'],
        ]);

        $this->sync(BlogPost::class, [
            ['title' => 'Digitalisasi Data Santri untuk Pesantren Modern', 'excerpt' => 'Sistem data yang terpusat membuat pencarian, pembaruan, dan pelaporan santri jauh lebih cepat.', 'image' => 'images/home-2/blog1.jpg', 'published_at' => now()],
            ['title' => 'Kenapa Next.js, Laravel, dan PostgreSQL Cocok untuk Sistem Pendidikan', 'excerpt' => 'Kombinasi teknologi ini membantu aplikasi tetap cepat, aman, dan siap dikembangkan bertahap.', 'image' => 'images/home-2/blog2.jpg', 'published_at' => now()],
            ['title' => 'Maintenance Tahunan untuk Menjaga Aplikasi Tetap Stabil', 'excerpt' => 'Perawatan, troubleshooting, hosting, dan domain perlu disiapkan agar sistem lembaga berjalan berkelanjutan.', 'image' => 'images/home-2/blog3.jpg', 'published_at' => now()],
        ]);
    }

    private function sync(string $model, array $rows): void
    {
        foreach ($rows as $index => $row) {
            $model::firstOrCreate(
                ['sort_order' => $index + 1],
                array_merge(['is_active' => true], $row, ['sort_order' => $index + 1])
            );
        }
    }
}
