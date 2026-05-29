<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>{{ $settings['site_name'] ?? config('app.name') }} - Digital Solution</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $settings['hero_description'] ?? '' }}">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/responsive.css') }}" rel="stylesheet">
    <link href="{{ asset('css/fontawesome.css') }}" rel="stylesheet">
    <link href="{{ asset('css/swiper.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/hovertech-laravel.css') }}" rel="stylesheet">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" type="image/x-icon">
</head>

<body class="hovertech-site solveta-hovertech">
    @php
        $imageUrl = function (?string $value, string $fallback): string {
            $image = trim((string) ($value ?: $fallback));

            if (preg_match('/^https?:\/\//i', $image)) {
                if (preg_match('/drive\.google\.com\/file\/d\/([^\/]+)/', $image, $matches)) {
                    return 'https://drive.google.com/thumbnail?id=' . $matches[1] . '&sz=w1600';
                }

                if (preg_match('/drive\.google\.com\/(?:open|uc)\?[^"]*id=([^&]+)/', $image, $matches)) {
                    return 'https://drive.google.com/thumbnail?id=' . $matches[1] . '&sz=w1600';
                }

                return $image;
            }

            $publicPath = public_path($image);

            if (is_file($publicPath)) {
                return asset($image) . '?v=' . filemtime($publicPath);
            }

            return asset($image);
        };
    @endphp

    <div class="page-wrapper">
        <header class="main-header ht-solveta-header">
            <div class="header-lower style_two">
                <div class="main-box">
                    <div class="logo-box">
                        <a class="ht-logo ht-solveta-logo" href="{{ route('home') }}">
                            <span class="ht-logo-mark">H</span>
                            <span class="ht-logo-text">{{ $settings['site_name'] ?? 'Hovertech Digital Solution' }}</span>
                        </a>
                    </div>

                    <div class="nav-outer">
                        <nav class="nav main-menu">
                            <ul class="navigation ht-solveta-nav">
                                <li><a href="#about">Tentang</a></li>
                                <li><a href="#services">Layanan</a></li>
                                <li><a href="#process">Proses</a></li>
                                <li><a href="#portfolio">Portfolio</a></li>
                                <li><a href="#pricing">Paket</a></li>
                                <li><a href="#contact">Kontak</a></li>
                                <li><a href="{{ route('admin.dashboard') }}">CMS</a></li>
                            </ul>
                        </nav>
                        <div class="outer-box">
                            <div class="menu-btn">
                                <a href="{{ $settings['site_whatsapp'] ?? '#contact' }}" class="theme-btn btn-style-one">
                                    <span class="btn-title">{{ $settings['hero_button'] ?? 'Konsultasi' }} <i class="fa-solid fa-arrow-right"></i></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main>
            <section class="banner-section-two d-flex align-items-center ht-solveta-hero">
                <div class="auto-container">
                    <div class="row align-items-center">
                        <div class="col-xl-6">
                            <div class="banner-content-wrap">
                                <div class="banner-title">
                                    <h4 class="sub-title">{{ $settings['hero_eyebrow'] ?? 'Welcome to Hovertech' }}</h4>
                                    <h1>{{ $settings['hero_title_1'] ?? 'Digital Solution' }}</h1>
                                    <h1><span>{{ $settings['hero_title_2'] ?? 'For Modern Business' }}</span></h1>
                                </div>
                                <p class="banner-desc">{{ $settings['hero_description'] ?? '' }}</p>
                                <div class="banner-autor-info">
                                    <div class="auto-info">
                                        <div class="banner-btn">
                                            <a href="{{ $settings['site_whatsapp'] ?? '#contact' }}">{{ $settings['hero_button'] ?? 'Konsultasi Sekarang' }}<i class="fa-solid fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="ht-solveta-hero-visual">
                                <img src="{{ $imageUrl($settings['hero_image'] ?? null, 'images/hovertech/banner-main.png') }}" alt="Hovertech digital solution">
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="marquee-section">
                <div class="container-fluid">
                    <div class="marquee">
                        @for ($i = 0; $i < 2; $i++)
                            <div class="marquee-block">
                                <h3><span><img src="{{ asset('images/home-2/marque-rotate.png') }}" alt=""></span>Website</h3>
                                <h3><span><img src="{{ asset('images/home-2/marque-rotate.png') }}" alt=""></span>Web App</h3>
                                <h3><span><img src="{{ asset('images/home-2/marque-rotate.png') }}" alt=""></span>Digital Marketing</h3>
                                <h3><span><img src="{{ asset('images/home-2/marque-rotate.png') }}" alt=""></span>IT Support</h3>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>

            <section class="about-section-two" id="about">
                <div class="auto-container">
                    <div class="row align-items-center">
                        <div class="col-xl-6 col-lg-12">
                            <div class="about-thumb-wrapper">
                                <div class="about-thumb">
                                    <figure><img src="{{ asset('images/home-2/about-img.png') }}" alt="Tentang Hovertech"></figure>
                                    <div class="since-box">
                                        <div class="content-box">
                                            <span>BUILD</span>
                                            <h2>2026</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="about-shape-dot"><img src="{{ asset('images/home-2/about-shape2.png') }}" alt=""></div>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-12">
                            <div class="about-right-wrapper">
                                <div class="sec-title">
                                    <div class="section-sub-title">
                                        <h5 class="sub-title">{{ $settings['about_eyebrow'] ?? 'Tentang Hovertech' }}</h5>
                                    </div>
                                    <div class="section-title">
                                        <h1 class="title">{{ $settings['about_title_1'] ?? 'Teknologi yang' }} <span>{{ $settings['about_title_2'] ?? 'Berfokus pada Hasil' }}</span></h1>
                                    </div>
                                    <div class="section-desc">
                                        <p class="description">{{ $settings['about_description'] ?? '' }}</p>
                                    </div>
                                </div>
                                <div class="about-item-box ht-about-values">
                                    <div class="icon-box">
                                        <div class="icon"><i class="fa-solid fa-layer-group"></i></div>
                                        <div class="icon-box-content">
                                            <h4>{{ $settings['about_value_1_title'] ?? 'Solusi Terukur' }}</h4>
                                            <p>{{ $settings['about_value_1_text'] ?? '' }}</p>
                                        </div>
                                    </div>
                                    <div class="icon-box">
                                        <div class="icon"><i class="fa-solid fa-headset"></i></div>
                                        <div class="icon-box-content">
                                            <h4>{{ $settings['about_value_2_title'] ?? 'Tim Responsif' }}</h4>
                                            <p>{{ $settings['about_value_2_text'] ?? '' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="process-section" id="process">
                <div class="other-box">
                    <div class="row pb-10">
                        <div class="col-lg-7">
                            <div class="sec-title">
                                <div class="section-sub-title"><h5 class="sub-title">Proses Kerja</h5></div>
                                <div class="section-title">
                                    <h1 class="title">Dari Ide ke <span>Produk Digital</span></h1>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="right-icon-box">
                                <div class="icon"><img src="{{ asset('images/home-2/icon-proses.png') }}" alt=""></div>
                                <p>Alur kerja dibuat ringkas, transparan, dan mudah dipantau.</p>
                            </div>
                        </div>
                    </div>
                    <div class="row process-border">
                        @foreach ($processSteps as $step)
                            <div class="col-lg-3 col-md-6 col-sm-12">
                                <div class="process-single-box">
                                    <div class="process-thumb">
                                        <img src="{{ $imageUrl($step->image, 'images/home-2/prosess-img1.png') }}" alt="{{ $step->title }}">
                                    </div>
                                    <h3 class="process-number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</h3>
                                    <div class="process-content">
                                        <h4><a href="#contact">{{ $step->title }}</a></h4>
                                        <p>{{ $step->description }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="service-section-two" id="services">
                <div class="auto-container">
                    <div class="sec-title pb-20 text-center">
                        <div class="section-sub-title"><h5 class="sub-title">Layanan Hovertech</h5></div>
                        <div class="section-title">
                            <h1 class="title">Solusi Digital <span>End-to-End</span></h1>
                        </div>
                    </div>
                    <div class="row">
                        @foreach ($services as $service)
                            <div class="col-xl-3 col-lg-4 col-md-6">
                                <div class="service-single-box">
                                    <div class="service-thumb">
                                        <img src="{{ $imageUrl($service->image, 'images/home-2/service-img1.png') }}" alt="{{ $service->title }}">
                                    </div>
                                    <div class="service-content">
                                        <div class="service-title"><h3><a href="#contact">{{ $service->title }}</a></h3></div>
                                        <p>{{ $service->description }}</p>
                                        <div class="service-btn"><a href="#contact">Diskusi Layanan <i class="fa-solid fa-chevron-right"></i></a></div>
                                        <div class="service-content-sp"><img src="{{ asset('images/home-2/service-content-sp.png') }}" alt=""></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="portfolio-section-two" id="portfolio">
                <div class="auto-container">
                    <div class="row pb-10 align-items-end">
                        <div class="col-lg-8">
                            <div class="sec-title two">
                                <div class="section-sub-title"><h5 class="sub-title">Portfolio</h5></div>
                                <div class="section-title">
                                    <h1 class="title text-white">Pekerjaan Digital <span>Kami</span></h1>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="right-icon-box"><p>Contoh cakupan solusi yang bisa dikembangkan untuk bisnis Anda.</p></div>
                        </div>
                    </div>
                    <div class="row">
                        @foreach ($portfolioItems as $item)
                            <div class="col-lg-4 col-md-6">
                                <div class="portfolio-single-box">
                                    <div class="portfolio-thumb">
                                        <figure><img src="{{ $imageUrl($item->image, 'images/home-2/project-1.png') }}" alt="{{ $item->title }}"></figure>
                                        <div class="portfolio-content">
                                            <p>{{ $item->category }}</p>
                                            <div class="portfolio-title"><h3><a href="#contact">{{ $item->title }}</a></h3></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="pricing-section" id="pricing">
                <div class="auto-container">
                    <div class="sec-title pb-20 text-center">
                        <div class="section-sub-title"><h5 class="sub-title">Paket Layanan</h5></div>
                        <div class="section-title">
                            <h1 class="title">Paket Fleksibel <span>Sesuai Tahap Bisnis</span></h1>
                        </div>
                    </div>
                    <div class="row">
                        @foreach ($pricingPlans as $plan)
                            <div class="col-lg-4 col-md-6">
                                <div class="pricing-main-bx {{ $plan->is_featured ? 'active' : '' }}">
                                    @if ($plan->is_featured)
                                        <div class="pricing-popular">Rekomendasi</div>
                                    @endif
                                    <div class="pricing-single-bx">
                                        <div class="inner-box">
                                            <img class="pricing-shape" src="{{ asset('images/home-2/pricing-shape2.png') }}" alt="">
                                            <h4 class="title">{{ $plan->name }}</h4>
                                            <p class="pricing-text">{{ $plan->description }}</p>
                                            <div class="price-box">
                                                <h4 class="price">{{ $plan->price }}</h4>
                                            </div>
                                            <div class="pricing-btn"><a href="#contact">Pilih Paket</a></div>
                                            <div class="feature">
                                                <ul>
                                                    @foreach (($plan->features ?? []) as $feature)
                                                        <li><i class="fa-solid fa-circle-check"></i>{{ $feature }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="faq-section ht-solveta-faq">
                <div class="auto-container">
                    <div class="row align-items-center">
                        <div class="col-xl-6">
                            <div class="sec-title">
                                <div class="section-sub-title"><h5 class="sub-title">FAQ Hovertech</h5></div>
                                <div class="section-title"><h1 class="title">Pertanyaan yang <span>Sering Ditanyakan</span></h1></div>
                            </div>
                            <div class="accordion ht-faq-accordion" id="hovertechFaq">
                                @foreach ($faqs as $faq)
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="faq-heading-{{ $loop->iteration }}">
                                            <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq-{{ $loop->iteration }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="faq-{{ $loop->iteration }}">
                                                {{ $faq->question }}
                                            </button>
                                        </h2>
                                        <div id="faq-{{ $loop->iteration }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" aria-labelledby="faq-heading-{{ $loop->iteration }}" data-bs-parent="#hovertechFaq">
                                            <div class="accordion-body">{{ $faq->answer }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <img class="w-100" src="{{ asset('images/home-2/faq-img.png') }}" alt="FAQ Hovertech">
                        </div>
                    </div>
                </div>
            </section>

            <section class="testimonial-section ht-testimonial-section">
                <div class="auto-container">
                    <div class="sec-title pb-20 text-center">
                        <div class="section-sub-title"><h5 class="sub-title">Testimoni Klien</h5></div>
                        <div class="section-title"><h1 class="title">Cerita Bisnis yang <span>Tumbuh Bersama Kami</span></h1></div>
                    </div>
                    <div class="row">
                        @foreach ($testimonials as $testimonial)
                            <div class="col-lg-4 col-md-6">
                                <div class="ht-testimonial-card">
                                    <p>"{{ $testimonial->quote }}"</p>
                                    <h4>{{ $testimonial->name }}</h4>
                                    <span>{{ $testimonial->company }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="blog-section-two ht-blog-section">
                <div class="auto-container">
                    <div class="sec-title pb-20 text-center">
                        <div class="section-sub-title"><h5 class="sub-title">Insight Digital</h5></div>
                        <div class="section-title"><h1 class="title">Artikel untuk <span>Pertumbuhan Bisnis</span></h1></div>
                    </div>
                    <div class="row">
                        @foreach ($blogPosts as $post)
                            <div class="col-lg-4 col-md-6">
                                <article class="ht-blog-card">
                                    <img src="{{ $imageUrl($post->image, 'images/home-2/blog1.jpg') }}" alt="{{ $post->title }}">
                                    <div>
                                        <h3>{{ $post->title }}</h3>
                                        <p>{{ $post->excerpt }}</p>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="contact-section" id="contact">
                <div class="auto-container">
                    <div class="row align-items-center">
                        <div class="col-lg-5">
                            <div class="sec-title">
                                <div class="section-sub-title"><h5 class="sub-title">Kontak</h5></div>
                                <div class="section-title"><h1 class="title">Mulai Project <span>Digital Anda</span></h1></div>
                                <div class="section-desc">
                                    <p class="description">{{ $settings['site_address'] ?? '' }}<br>{{ $settings['site_email'] ?? '' }}<br>{{ $settings['site_phone'] ?? '' }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            @if (session('status'))
                                <div class="alert alert-success">{{ session('status') }}</div>
                            @endif
                            <form class="ht-contact-form ht-solveta-form" method="post" action="{{ route('contact.submit') }}">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6"><input name="name" placeholder="Nama" required></div>
                                    <div class="col-md-6"><input name="email" type="email" placeholder="Email" required></div>
                                    <div class="col-md-6"><input name="phone" placeholder="Nomor WhatsApp"></div>
                                    <div class="col-md-6"><input name="subject" placeholder="Kebutuhan"></div>
                                    <div class="col-12"><textarea name="message" placeholder="Ceritakan kebutuhan Anda" required></textarea></div>
                                    <div class="col-12"><button class="theme-btn btn-style-one" type="submit"><span class="btn-title">Kirim Pesan <i class="fa-solid fa-arrow-right"></i></span></button></div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="ht-footer ht-solveta-footer">
            <div class="auto-container d-flex flex-wrap justify-content-between gap-3">
                <div>{{ $settings['site_name'] ?? 'Hovertech Digital Solution' }} - {{ $settings['site_tagline'] ?? '' }}</div>
                <div><a href="{{ route('admin.login') }}">Admin CMS</a></div>
            </div>
        </footer>
    </div>

    <script src="{{ asset('js/jquery.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
</body>

</html>
