<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>CMS - Hovertech Digital Solution</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/fontawesome.css') }}" rel="stylesheet">
    <link href="{{ asset('css/hovertech-laravel.css') }}" rel="stylesheet">
</head>

<body class="ht-admin">
    <div class="ht-admin-shell">
        <aside class="ht-admin-side">
            <a class="ht-logo mb-4" href="{{ route('home') }}">
                <span class="ht-logo-mark">H</span>
                <span class="ht-logo-text">Hovertech CMS</span>
            </a>
            <p class="mb-4">Kelola konten landing page, paket, FAQ, testimoni, blog, dan pesan masuk.</p>
            <a class="ht-button w-100 mb-3" href="{{ route('home') }}">Lihat Website</a>
            <form method="post" action="{{ route('admin.logout') }}">
                @csrf
                <button class="ht-button w-100" type="submit" style="background: rgba(255,255,255,.14); color: #fff;">Logout</button>
            </form>
        </aside>

        <main class="ht-admin-main">
            <h1 class="mb-4">Pengaturan Konten</h1>
            @if (session('status'))
                <div class="ht-admin-status">{{ session('status') }}</div>
            @endif

            <form method="post" action="{{ route('admin.update') }}">
                @csrf
                <section class="ht-admin-panel">
                    <h2 class="h4 mb-3">Panduan Ukuran Gambar Landing Page</h2>
                    <div class="ht-admin-image-guide">
                        <div><strong>Hero utama</strong><span>900 x 720 px</span><small>Visual besar di bagian pertama halaman. Default asset: images/hovertech/banner-main.png.</small></div>
                        <div><strong>Tentang Hovertech</strong><span>760 x 780 px</span><small>Foto/ilustrasi di section Tentang. Saat ini masih memakai aset template.</small></div>
                        <div><strong>Layanan</strong><span>600 x 450 px</span><small>Rasio 4:3. Isi field gambar dengan link Google Drive atau URL gambar.</small></div>
                        <div><strong>Proses Kerja</strong><span>520 x 420 px</span><small>Rasio mendekati 5:4. Isi field gambar dengan link Google Drive atau URL gambar.</small></div>
                        <div><strong>Portfolio</strong><span>740 x 560 px</span><small>Rasio 4:3. Gunakan gambar yang menunjukkan hasil/project.</small></div>
                        <div><strong>Blog/Insight</strong><span>740 x 560 px</span><small>Rasio 4:3. Cocok untuk thumbnail artikel.</small></div>
                        <div><strong>FAQ</strong><span>700 x 620 px</span><small>Visual pendukung di section FAQ. Saat ini masih memakai aset template.</small></div>
                    </div>
                    <p class="mb-0 mt-3 ht-admin-help">Untuk Google Drive: upload gambar ke Drive, set akses menjadi "Anyone with the link", lalu paste link share ke field <strong>Link GDrive/URL Gambar</strong>.</p>
                </section>

                <section class="ht-admin-panel">
                    <h2 class="h4 mb-3">Informasi Brand</h2>
                    <div class="ht-admin-grid">
                        @foreach ([
                            'site_name' => 'Nama Brand',
                            'site_tagline' => 'Tagline',
                            'site_email' => 'Email',
                            'site_phone' => 'Telepon',
                            'site_address' => 'Alamat',
                            'site_whatsapp' => 'Link WhatsApp',
                            'hero_eyebrow' => 'Hero Teks Kecil',
                            'hero_title_1' => 'Hero Judul 1',
                            'hero_title_2' => 'Hero Judul 2',
                            'hero_image' => 'Hero Link GDrive/Asset Gambar',
                            'hero_button' => 'Hero Tombol',
                        ] as $key => $label)
                            <div class="ht-admin-field">
                                <label>{{ $label }}</label>
                                <input name="settings[{{ $key }}]" value="{{ $settings[$key] ?? '' }}">
                            </div>
                        @endforeach
                    </div>
                    <div class="ht-admin-field">
                        <label>Hero Deskripsi</label>
                        <textarea name="settings[hero_description]">{{ $settings['hero_description'] ?? '' }}</textarea>
                    </div>
                </section>

                <section class="ht-admin-panel">
                    <h2 class="h4 mb-3">Tentang</h2>
                    <div class="ht-admin-grid">
                        @foreach ([
                            'about_eyebrow' => 'Teks Kecil',
                            'about_title_1' => 'Judul 1',
                            'about_title_2' => 'Judul 2',
                            'about_value_1_title' => 'Value 1',
                            'about_value_2_title' => 'Value 2',
                        ] as $key => $label)
                            <div class="ht-admin-field">
                                <label>{{ $label }}</label>
                                <input name="settings[{{ $key }}]" value="{{ $settings[$key] ?? '' }}">
                            </div>
                        @endforeach
                    </div>
                    @foreach ([
                        'about_description' => 'Deskripsi Tentang',
                        'about_value_1_text' => 'Deskripsi Value 1',
                        'about_value_2_text' => 'Deskripsi Value 2',
                    ] as $key => $label)
                        <div class="ht-admin-field">
                            <label>{{ $label }}</label>
                            <textarea name="settings[{{ $key }}]">{{ $settings[$key] ?? '' }}</textarea>
                        </div>
                    @endforeach
                </section>

                @include('admin.partials.editable-section', [
                    'title' => 'Layanan',
                    'name' => 'services',
                    'items' => $services,
                    'fields' => ['title' => 'Judul', 'description' => 'Deskripsi', 'image' => 'Link GDrive/URL Gambar', 'sort_order' => 'Urutan'],
                ])

                @include('admin.partials.editable-section', [
                    'title' => 'Proses',
                    'name' => 'process_steps',
                    'items' => $processSteps,
                    'fields' => ['title' => 'Judul', 'description' => 'Deskripsi', 'image' => 'Link GDrive/URL Gambar', 'sort_order' => 'Urutan'],
                ])

                @include('admin.partials.editable-section', [
                    'title' => 'Portfolio',
                    'name' => 'portfolio_items',
                    'items' => $portfolioItems,
                    'fields' => ['title' => 'Judul', 'category' => 'Kategori', 'image' => 'Link GDrive/URL Gambar', 'sort_order' => 'Urutan'],
                ])

                @include('admin.partials.editable-section', [
                    'title' => 'Paket Harga',
                    'name' => 'pricing_plans',
                    'items' => $pricingPlans,
                    'fields' => ['name' => 'Nama', 'price' => 'Harga', 'description' => 'Deskripsi', 'features' => 'Fitur per Baris', 'sort_order' => 'Urutan'],
                    'hasFeatured' => true,
                ])

                @include('admin.partials.editable-section', [
                    'title' => 'FAQ',
                    'name' => 'faqs',
                    'items' => $faqs,
                    'fields' => ['question' => 'Pertanyaan', 'answer' => 'Jawaban', 'sort_order' => 'Urutan'],
                ])

                @include('admin.partials.editable-section', [
                    'title' => 'Testimoni',
                    'name' => 'testimonials',
                    'items' => $testimonials,
                    'fields' => ['name' => 'Nama', 'company' => 'Perusahaan', 'quote' => 'Kutipan', 'sort_order' => 'Urutan'],
                ])

                @include('admin.partials.editable-section', [
                    'title' => 'Blog',
                    'name' => 'blog_posts',
                    'items' => $blogPosts,
                    'fields' => ['title' => 'Judul', 'excerpt' => 'Ringkasan', 'image' => 'Link GDrive/URL Gambar', 'published_at' => 'Tanggal', 'sort_order' => 'Urutan'],
                ])

                <section class="ht-admin-panel">
                    <h2 class="h4 mb-3">Pesan Masuk</h2>
                    @forelse ($messages as $message)
                        <div class="ht-admin-row mb-3">
                            <strong>{{ $message->name }}</strong> - {{ $message->email }} - {{ $message->phone }}
                            <p class="mb-0 mt-2">{{ $message->message }}</p>
                        </div>
                    @empty
                        <p>Belum ada pesan masuk.</p>
                    @endforelse
                </section>

                <button class="ht-button mb-5" type="submit">Simpan Semua Perubahan</button>
            </form>
        </main>
    </div>
</body>

</html>
