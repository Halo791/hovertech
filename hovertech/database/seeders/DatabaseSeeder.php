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
            'site_tagline' => 'Digital partner for smarter business growth',
            'site_email' => 'hello@hovertech.my.id',
            'site_phone' => '+62 812 3456 7890',
            'site_address' => 'Jakarta, Indonesia',
            'site_whatsapp' => 'https://wa.me/6281234567890',
            'hero_eyebrow' => 'Welcome to Hovertech',
            'hero_title_1' => 'Digital Solution',
            'hero_title_2' => 'For Modern Business',
            'hero_image' => 'images/hovertech/banner-main.png',
            'hero_description' => 'Kami membantu bisnis membangun website, sistem operasional, aplikasi, dan strategi digital yang cepat, aman, dan siap berkembang.',
            'hero_button' => 'Konsultasi Sekarang',
            'about_eyebrow' => 'Tentang Hovertech',
            'about_title_1' => 'Teknologi yang',
            'about_title_2' => 'Berfokus pada Hasil',
            'about_description' => 'Hovertech Digital Solution menggabungkan strategi, desain, dan engineering untuk membuat produk digital yang mudah digunakan, terukur, dan berdampak pada bisnis.',
            'about_value_1_title' => 'Solusi Terukur',
            'about_value_1_text' => 'Kami merancang sistem yang bisa tumbuh bersama operasional dan target bisnis Anda.',
            'about_value_2_title' => 'Tim Responsif',
            'about_value_2_text' => 'Komunikasi jelas, proses rapi, dan support yang membantu setelah produk berjalan.',
        ];

        foreach ($settings as $key => $value) {
            PageSetting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        $this->sync(Service::class, [
            ['title' => 'Website Company Profile', 'description' => 'Landing page dan website bisnis yang cepat, responsif, SEO-ready, dan mudah dikelola.', 'image' => 'images/home-2/service-img1.png'],
            ['title' => 'Aplikasi Web Custom', 'description' => 'Sistem internal, dashboard, CRM, booking, inventory, dan workflow digital sesuai kebutuhan.', 'image' => 'images/home-2/service-img2.png'],
            ['title' => 'Digital Marketing', 'description' => 'Optimasi funnel, landing page campaign, tracking, dan strategi pertumbuhan digital.', 'image' => 'images/home-2/service-img3.png'],
            ['title' => 'IT Support & Maintenance', 'description' => 'Perawatan website, keamanan, backup, monitoring, dan peningkatan performa berkala.', 'image' => 'images/home-2/service-img4.png'],
        ]);

        $this->sync(ProcessStep::class, [
            ['title' => 'Discovery', 'description' => 'Memahami kebutuhan, target pengguna, dan masalah bisnis yang perlu diselesaikan.', 'image' => 'images/home-2/prosess-img1.png'],
            ['title' => 'Strategy & Design', 'description' => 'Menyusun struktur solusi, desain pengalaman pengguna, dan prioritas fitur.', 'image' => 'images/home-2/prosess-img2.png'],
            ['title' => 'Development', 'description' => 'Membangun produk dengan standar teknis yang rapi, aman, dan mudah dikembangkan.', 'image' => 'images/home-2/prosess-img3.png'],
            ['title' => 'Launch & Optimize', 'description' => 'Deployment, monitoring, training, dan iterasi agar performa terus membaik.', 'image' => 'images/home-2/prosess-img4.png'],
        ]);

        $this->sync(PortfolioItem::class, [
            ['category' => 'Website', 'title' => 'Corporate Website Revamp', 'image' => 'images/home-2/project-1.png'],
            ['category' => 'Web App', 'title' => 'Operational Dashboard', 'image' => 'images/home-2/project-2.png'],
            ['category' => 'Campaign', 'title' => 'Conversion Landing Page', 'image' => 'images/home-2/project-3.png'],
        ]);

        $this->sync(PricingPlan::class, [
            ['name' => 'Starter', 'price' => 'Rp2,5 jt', 'description' => 'Cocok untuk bisnis yang butuh landing page profesional.', 'features' => ['1 halaman landing page', 'Responsive design', 'Form kontak WhatsApp']],
            ['name' => 'Business', 'price' => 'Rp7,5 jt', 'description' => 'Paket website bisnis lengkap dengan halaman utama.', 'features' => ['Hingga 5 halaman', 'Optimasi SEO dasar', 'CMS admin', 'Training penggunaan'], 'is_featured' => true],
            ['name' => 'Custom', 'price' => 'Diskusi', 'description' => 'Untuk aplikasi web, dashboard, atau sistem operasional custom.', 'features' => ['Analisis kebutuhan', 'UI/UX design', 'Development bertahap', 'Maintenance opsional']],
        ]);

        $this->sync(Faq::class, [
            ['question' => 'Apakah bisa membuat website sesuai brand kami?', 'answer' => 'Bisa. Kami menyesuaikan struktur, visual, copywriting, dan fitur dengan karakter brand serta tujuan bisnis Anda.'],
            ['question' => 'Apakah tersedia maintenance bulanan?', 'answer' => 'Tersedia. Maintenance dapat mencakup update konten, backup, monitoring, keamanan dasar, dan improvement performa.'],
            ['question' => 'Berapa lama proses pengerjaan website?', 'answer' => 'Landing page biasanya 5-10 hari kerja. Website atau sistem custom mengikuti cakupan fitur dan kompleksitas integrasi.'],
            ['question' => 'Apakah bisa dibantu digital marketing?', 'answer' => 'Bisa. Kami dapat membantu landing page campaign, tracking, optimasi konversi, dan strategi konten digital.'],
        ]);

        $this->sync(Testimonial::class, [
            ['name' => 'Raka Pratama', 'company' => 'Retail Owner', 'quote' => 'Hovertech membantu kami punya website yang lebih cepat, terlihat profesional, dan mudah dipakai tim sales.'],
            ['name' => 'Nadia Putri', 'company' => 'Service Business', 'quote' => 'Prosesnya jelas dari awal. Mereka bukan hanya membuat tampilan, tapi membantu merapikan alur bisnis kami.'],
            ['name' => 'Andi Saputra', 'company' => 'Operations Lead', 'quote' => 'Dashboard custom yang dibuat Hovertech menghemat banyak pekerjaan manual setiap minggu.'],
        ]);

        $this->sync(BlogPost::class, [
            ['title' => 'Cara Landing Page Membantu Penjualan Digital', 'excerpt' => 'Struktur pesan, CTA, dan tracking yang tepat membuat campaign lebih mudah diukur.', 'image' => 'images/home-2/blog1.jpg', 'published_at' => now()],
            ['title' => 'Kenapa Bisnis Perlu Dashboard Operasional', 'excerpt' => 'Data yang terpusat membantu owner dan tim mengambil keputusan lebih cepat.', 'image' => 'images/home-2/blog2.jpg', 'published_at' => now()],
            ['title' => 'Maintenance Website Bukan Sekadar Update Konten', 'excerpt' => 'Keamanan, backup, performa, dan pengalaman pengguna perlu dijaga secara berkala.', 'image' => 'images/home-2/blog3.jpg', 'published_at' => now()],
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
