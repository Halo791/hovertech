<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>{{ $settings['site_name'] ?? config('app.name') }} - Digital Solution</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $settings['hero_description'] ?? '' }}">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/fontawesome.css') }}" rel="stylesheet">
    <link href="{{ asset('css/swiper.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/hovertech-laravel.css') }}" rel="stylesheet">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" type="image/x-icon">
</head>

<body class="hovertech-site">
    <header class="ht-header">
        <div class="container ht-header-inner">
            <a class="ht-logo" href="{{ route('home') }}">
                <span class="ht-logo-mark">H</span>
                <span class="ht-logo-text">{{ $settings['site_name'] ?? 'Hovertech Digital Solution' }}</span>
            </a>
            <nav class="ht-nav">
                <a href="#about">Tentang</a>
                <a href="#services">Layanan</a>
                <a href="#portfolio">Portfolio</a>
                <a href="#pricing">Paket</a>
                <a href="#contact">Kontak</a>
                <a href="{{ route('admin.dashboard') }}">CMS</a>
            </nav>
            <a class="ht-button" href="{{ $settings['site_whatsapp'] ?? '#contact' }}">{{ $settings['hero_button'] ?? 'Konsultasi' }}</a>
        </div>
    </header>

    <main>
        <section class="ht-hero">
            <div class="container ht-hero-grid">
                <div>
                    <div class="ht-eyebrow">{{ $settings['hero_eyebrow'] ?? 'Welcome to Hovertech' }}</div>
                    <h1>{{ $settings['hero_title_1'] ?? 'Digital Solution' }} <span>{{ $settings['hero_title_2'] ?? 'For Modern Business' }}</span></h1>
                    <p>{{ $settings['hero_description'] ?? '' }}</p>
                    <a class="ht-button" href="{{ $settings['site_whatsapp'] ?? '#contact' }}">{{ $settings['hero_button'] ?? 'Konsultasi Sekarang' }} <i class="fa-solid fa-arrow-right ms-2"></i></a>
                </div>
                <div class="ht-hero-panel">
                    <img src="{{ asset('images/main-home/hero-thumb.png') }}" alt="Hovertech digital solution">
                </div>
            </div>
        </section>

        <section class="ht-section" id="about">
            <div class="container ht-two-col">
                <div class="ht-image-stack">
                    <img src="{{ asset('images/home-2/about-img.png') }}" alt="Tentang Hovertech">
                </div>
                <div>
                    <div class="ht-eyebrow">{{ $settings['about_eyebrow'] ?? 'Tentang Hovertech' }}</div>
                    <div class="ht-section-title">
                        <h2>{{ $settings['about_title_1'] ?? 'Teknologi yang' }} <span>{{ $settings['about_title_2'] ?? 'Berfokus pada Hasil' }}</span></h2>
                        <p>{{ $settings['about_description'] ?? '' }}</p>
                    </div>
                    <div class="ht-value-list">
                        <div>
                            <h3>{{ $settings['about_value_1_title'] ?? 'Solusi Terukur' }}</h3>
                            <p>{{ $settings['about_value_1_text'] ?? '' }}</p>
                        </div>
                        <div>
                            <h3>{{ $settings['about_value_2_title'] ?? 'Tim Responsif' }}</h3>
                            <p>{{ $settings['about_value_2_text'] ?? '' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="ht-section alt" id="services">
            <div class="container">
                <div class="ht-section-title">
                    <div class="ht-eyebrow">Layanan Hovertech</div>
                    <h2>Solusi Digital <span>End-to-End</span></h2>
                    <p>Pilih layanan yang paling dekat dengan kebutuhan bisnis Anda hari ini.</p>
                </div>
                <div class="ht-grid-4">
                    @foreach ($services as $service)
                        <article class="ht-card">
                            <img src="{{ asset($service->image ?: 'images/home-2/service-img1.png') }}" alt="{{ $service->title }}">
                            <div class="ht-card-body">
                                <h3>{{ $service->title }}</h3>
                                <p>{{ $service->description }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="ht-section">
            <div class="container">
                <div class="ht-section-title">
                    <div class="ht-eyebrow">Proses Kerja</div>
                    <h2>Dari Ide ke <span>Produk Digital</span></h2>
                    <p>Alur kerja dibuat ringkas, transparan, dan mudah dipantau.</p>
                </div>
                <div class="ht-grid-4">
                    @foreach ($processSteps as $step)
                        <article class="ht-card">
                            <div class="ht-card-body">
                                <span class="ht-process-number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <h3>{{ $step->title }}</h3>
                                <p>{{ $step->description }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="ht-section dark" id="portfolio">
            <div class="container">
                <div class="ht-section-title">
                    <div class="ht-eyebrow">Portfolio</div>
                    <h2>Pekerjaan Digital <span>Kami</span></h2>
                    <p>Contoh cakupan solusi yang bisa dikembangkan untuk bisnis Anda.</p>
                </div>
                <div class="ht-grid-3">
                    @foreach ($portfolioItems as $item)
                        <article class="ht-card">
                            <img src="{{ asset($item->image ?: 'images/home-2/project-1.png') }}" alt="{{ $item->title }}">
                            <div class="ht-card-body">
                                <p>{{ $item->category }}</p>
                                <h3>{{ $item->title }}</h3>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="ht-section alt" id="pricing">
            <div class="container">
                <div class="ht-section-title">
                    <div class="ht-eyebrow">Paket Layanan</div>
                    <h2>Paket Fleksibel <span>Sesuai Tahap Bisnis</span></h2>
                </div>
                <div class="ht-grid-3">
                    @foreach ($pricingPlans as $plan)
                        <article class="ht-card">
                            <div class="ht-card-body">
                                <h3>{{ $plan->name }}</h3>
                                <p>{{ $plan->description }}</p>
                                <div class="ht-price">{{ $plan->price }}</div>
                                <ul class="ht-feature-list">
                                    @foreach (($plan->features ?? []) as $feature)
                                        <li><i class="fa-solid fa-circle-check"></i>{{ $feature }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="ht-section">
            <div class="container ht-two-col">
                <div>
                    <div class="ht-section-title">
                        <div class="ht-eyebrow">FAQ Hovertech</div>
                        <h2>Pertanyaan yang <span>Sering Ditanyakan</span></h2>
                    </div>
                    <div class="ht-faq">
                        @foreach ($faqs as $faq)
                            <details @if ($loop->first) open @endif>
                                <summary>{{ $faq->question }}</summary>
                                <p>{{ $faq->answer }}</p>
                            </details>
                        @endforeach
                    </div>
                </div>
                <div>
                    <img class="w-100" src="{{ asset('images/home-2/faq-img.png') }}" alt="FAQ Hovertech">
                </div>
            </div>
        </section>

        <section class="ht-section dark">
            <div class="container">
                <div class="ht-section-title">
                    <div class="ht-eyebrow">Testimoni Klien</div>
                    <h2>Cerita Bisnis yang <span>Tumbuh Bersama Kami</span></h2>
                </div>
                <div class="ht-grid-3">
                    @foreach ($testimonials as $testimonial)
                        <article class="ht-card">
                            <div class="ht-card-body">
                                <p>"{{ $testimonial->quote }}"</p>
                                <h3 class="mt-4">{{ $testimonial->name }}</h3>
                                <p>{{ $testimonial->company }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="ht-section alt">
            <div class="container">
                <div class="ht-section-title">
                    <div class="ht-eyebrow">Insight Digital</div>
                    <h2>Artikel untuk <span>Pertumbuhan Bisnis</span></h2>
                </div>
                <div class="ht-grid-3">
                    @foreach ($blogPosts as $post)
                        <article class="ht-card">
                            <img src="{{ asset($post->image ?: 'images/home-2/blog1.jpg') }}" alt="{{ $post->title }}">
                            <div class="ht-card-body">
                                <h3>{{ $post->title }}</h3>
                                <p>{{ $post->excerpt }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="ht-section" id="contact">
            <div class="container ht-two-col">
                <div>
                    <div class="ht-section-title">
                        <div class="ht-eyebrow">Kontak</div>
                        <h2>Mulai Project <span>Digital Anda</span></h2>
                        <p>{{ $settings['site_address'] ?? '' }}<br>{{ $settings['site_email'] ?? '' }}<br>{{ $settings['site_phone'] ?? '' }}</p>
                    </div>
                </div>
                <div>
                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif
                    <form class="ht-contact-form" method="post" action="{{ route('contact.submit') }}">
                        @csrf
                        <input name="name" placeholder="Nama" required>
                        <input name="email" type="email" placeholder="Email" required>
                        <input name="phone" placeholder="Nomor WhatsApp">
                        <input name="subject" placeholder="Kebutuhan">
                        <textarea name="message" placeholder="Ceritakan kebutuhan Anda" required></textarea>
                        <button class="ht-button" type="submit">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer class="ht-footer">
        <div class="container d-flex flex-wrap justify-content-between gap-3">
            <div>{{ $settings['site_name'] ?? 'Hovertech Digital Solution' }} - {{ $settings['site_tagline'] ?? '' }}</div>
            <div><a href="{{ route('admin.login') }}">Admin CMS</a></div>
        </div>
    </footer>
</body>

</html>
