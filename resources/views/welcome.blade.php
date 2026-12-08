<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="PERMIGASTARA, asosiasi pengusaha minyak dan gas bumi, energi baru, dan energi terbarukan Indonesia.">

        <title>PERMIGASTARA | Professional dan Berdaya</title>
        <link rel="icon" type="image/png" href="{{ asset('images/permigastara-logo.png') }}">

        @include('layouts._display-scale')

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">

        @if (file_exists(public_path('build/manifest.json')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <style>
            .public-home .public-hero {
                min-height: 650px;
                display: grid;
                align-items: center;
                position: relative;
                overflow: hidden;
                padding: clamp(5rem, 8vw, 7.5rem) 0;
                background: #102842;
            }

            .public-home .public-hero-content {
                position: relative;
                z-index: 3;
            }

            .public-home .public-hero-carousel {
                position: absolute;
                inset: 0;
                z-index: 0;
                width: 100%;
                min-height: 100%;
                display: block;
                overflow: hidden;
                border: 0;
                border-radius: 0;
                background: #102842;
            }

            .public-home .public-hero-carousel::after {
                content: "";
                position: absolute;
                inset: 0;
                z-index: 1;
                background: linear-gradient(90deg, rgb(9 31 53 / 92%) 0%, rgb(9 31 53 / 76%) 38%, rgb(9 31 53 / 20%) 68%, rgb(9 31 53 / 8%) 100%);
                pointer-events: none;
            }

            .public-home .public-carousel-track {
                width: 100%;
                height: 100%;
                position: relative;
                overflow: hidden;
            }

            .public-home .public-carousel-slide {
                position: absolute;
                inset: 0;
                opacity: 0;
                visibility: hidden;
                transition: opacity 500ms ease, visibility 500ms ease;
            }

            .public-home .public-carousel-slide.is-active {
                opacity: 1;
                visibility: visible;
            }

            .public-home .public-carousel-slide img {
                width: 100%;
                height: 100%;
                display: block;
                object-fit: cover;
            }

            .public-home .public-carousel-control {
                width: 2.5rem;
                height: 2.5rem;
                display: grid;
                place-items: center;
                position: absolute;
                top: 50%;
                z-index: 2;
                border: 0;
                border-radius: 50%;
                color: #102842;
                background: rgb(255 255 255 / 92%);
                transform: translateY(-50%);
            }

            .public-home .public-carousel-control.prev {
                left: 1.25rem;
            }

            .public-home .public-carousel-control.next {
                right: 1.25rem;
            }

            .public-home .public-carousel-dots {
                display: flex;
                justify-content: center;
                gap: 0.45rem;
                position: absolute;
                left: 50%;
                bottom: 1.25rem;
                z-index: 3;
                padding: 0.45rem 0.65rem;
                border-radius: 999px;
                background: rgb(16 40 66 / 55%);
                transform: translateX(-50%);
            }

            .public-home .public-carousel-dots button {
                width: 0.48rem;
                height: 0.48rem;
                padding: 0;
                border: 0;
                border-radius: 999px;
                background: rgb(255 255 255 / 55%);
            }

            .public-home .public-carousel-dots button.is-active {
                width: 1.35rem;
                background: #fff;
            }

            @media (max-width: 767.98px) {
                .public-home .public-hero {
                    min-height: 560px;
                }

                .public-home .public-carousel-slide img {
                    object-position: 62% center;
                }
            }
        </style>
    </head>
    <body class="public-home">
        <header class="public-nav">
            <nav class="container d-flex align-items-center justify-content-between py-3" aria-label="Navigasi utama">
                <a class="public-brand" href="{{ route('home') }}" aria-label="PERMIGASTARA, beranda">
                    <span class="public-brand-mark" aria-hidden="true">
                        <img src="{{ asset('images/permigastara-logo.png') }}" alt="">
                    </span>
                    <span>PERMIGASTARA</span>
                </a>

                <div class="public-nav-links d-flex align-items-center gap-4">
                    <a class="public-nav-link" href="#profil">Profil</a>
                    <a class="public-nav-link" href="#tujuan">Tujuan</a>
                    <a class="public-nav-link" href="#bidang">Bidang energi</a>
                    <a class="public-nav-link public-project-link" href="#berita">Berita</a>
                    <a class="public-nav-link public-project-link" href="#proyek">Proyek</a>
                    <a class="public-button public-button-light border" href="{{ route('login') }}">
                        <i class="fa-solid fa-arrow-right-to-bracket" aria-hidden="true"></i>
                        Masuk
                    </a>
                </div>
            </nav>
        </header>

        <main>
            <section class="public-hero">
                @php
                    $carouselItems = $landingMedia->where('type', 'image');
                    $landingVideos = $landingMedia->where('type', 'video');

                    if ($carouselItems->isEmpty()) {
                        $carouselItems = collect([
                            ['type' => 'image', 'title' => 'Sarasehan nasional PERMIGASTARA', 'url' => asset('images/public-hero-sarasehan.jpg')],
                            ['type' => 'image', 'title' => 'Moving Forward PERMIGASTARA', 'url' => asset('images/public-hero-moving-forward.jpg')],
                            ['type' => 'image', 'title' => 'Chasing Success', 'url' => asset('images/public-hero-chasing-success.jpg')],
                            ['type' => 'image', 'title' => 'Dewan Pimpinan Nasional dan mitra', 'url' => asset('images/public-hero-working-together.jpg')],
                            ['type' => 'image', 'title' => 'Training sektor minyak dan gas bumi', 'url' => asset('images/public-hero-training.jpg')],
                        ]);
                    }
                @endphp
                <div class="public-visual public-hero-carousel" data-public-carousel aria-label="Kegiatan PERMIGASTARA">
                    <div class="public-carousel-track" aria-live="polite">
                        @foreach ($carouselItems as $index => $item)
                            <div class="public-carousel-slide {{ $index === 0 ? 'is-active' : '' }}">
                                <img src="{{ $item instanceof \App\Models\LandingMedia ? $item->url() : $item['url'] }}" alt="{{ $item instanceof \App\Models\LandingMedia ? ($item->title ?? 'Media landing PERMIGASTARA') : $item['title'] }}">
                            </div>
                        @endforeach
                    </div>
                    <button class="public-carousel-control prev" type="button" data-carousel-prev aria-label="Gambar sebelumnya">
                        <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button class="public-carousel-control next" type="button" data-carousel-next aria-label="Gambar berikutnya">
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                    <div class="public-carousel-dots" role="tablist" aria-label="Pilih gambar">
                        @foreach ($carouselItems as $index => $item)
                            <button class="{{ $index === 0 ? 'is-active' : '' }}" type="button" data-carousel-dot="{{ $index }}" aria-label="Gambar {{ $index + 1 }}" aria-selected="{{ $index === 0 ? 'true' : 'false' }}"></button>
                        @endforeach
                    </div>
                </div>

                <div class="container public-hero-content">
                    <div class="row align-items-center">
                        <div class="col-lg-7">
                            <span class="public-eyebrow">
                                <i class="fa-solid fa-compass" aria-hidden="true"></i>
                                Asosiasi pengusaha energi Indonesia
                            </span>
                            <h1 class="public-hero-title">
                                Bersama membangun ekosistem energi yang <span>berdaya.</span>
                            </h1>
                            <p class="public-hero-copy">
                                PERMIGASTARA menaungi para pengusaha minyak dan gas bumi, energi baru, serta energi terbarukan untuk memperkuat profesionalisme, komunikasi, dan kolaborasi.
                            </p>
                            <div class="public-hero-actions">
                                <a class="public-button public-button-light" href="#profil">
                                    Kenali PERMIGASTARA
                                    <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
                                </a>
                                <a class="public-button public-button-outline" href="{{ route('login') }}">
                                    Masuk ke sistem
                                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            @if ($landingVideos->isNotEmpty())
                <section class="public-section public-videos" id="video">
                    <div class="container">
                        <div class="mb-4">
                            <span class="public-section-label">Galeri video</span>
                            <h2 class="public-section-title">Video PERMIGASTARA</h2>
                        </div>
                        <div class="row g-4">
                            @foreach ($landingVideos as $video)
                                <div class="col-lg-6">
                                    <article class="public-video-card">
                                        <video controls playsinline preload="metadata">
                                            <source
                                                src="{{ $video->url() }}"
                                                type="{{ str_ends_with(strtolower($video->path), '.webm') ? 'video/webm' : 'video/mp4' }}"
                                            >
                                        </video>
                                        @if ($video->title)
                                            <h3 class="public-video-title">{{ $video->title }}</h3>
                                        @endif
                                    </article>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif

            <section class="public-section" id="berita">
                <div class="container">
                    <div class="mb-5">
                        <span class="public-section-label">Kabar terbaru</span>
                        <h2 class="public-section-title">Berita PERMIGASTARA</h2>
                        <p class="public-section-copy mb-0">Informasi dan kegiatan terbaru dari PERMIGASTARA.</p>
                    </div>
                    @if ($newsItems->isNotEmpty())
                        <div class="row g-4">
                            @foreach ($newsItems as $item)
                                <div class="col-md-6 col-lg-4">
                                    <article class="public-purpose-card h-100">
                                        @if ($item->imageUrl())
                                            <img src="{{ $item->imageUrl() }}" alt="" class="w-100 rounded mb-3" style="height: 200px; object-fit: cover;">
                                        @endif
                                        <p class="text-muted small mb-2">{{ $item->published_at->format('d M Y') }}</p>
                                        <h3 class="public-card-title">{{ $item->title }}</h3>
                                        <p class="public-card-copy">{{ \Illuminate\Support\Str::limit($item->body, 150) }}</p>
                                        <a href="{{ route('news.show', $item) }}">Baca selengkapnya <span aria-hidden="true">&rarr;</span></a>
                                    </article>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4">{{ $newsItems->links('pagination::bootstrap-5') }}</div>
                    @else
                        <div class="public-purpose-card"><p class="public-card-copy mb-0">Belum ada berita yang dipublikasikan saat ini.</p></div>
                    @endif
                </div>
            </section>

            <section class="public-section" id="profil">
                <div class="container">
                    <div class="row align-items-end g-4 mb-5">
                        <div class="col-lg-7">
                            <span class="public-section-label">Tentang kami</span>
                            <h2 class="public-section-title">Professional dan Berdaya</h2>
                        </div>
                        <div class="col-lg-5">
                            <p class="public-section-copy mb-0">
                                PERMIGASTARA adalah asosiasi pengusaha minyak dan gas bumi, energi baru, dan energi terbarukan di Indonesia. Kami menjadi ruang untuk bertumbuh, berkomunikasi, dan membangun kerja sama antarpelaku usaha.
                            </p>
                        </div>
                    </div>

                    <div class="row g-4" id="tujuan">
                        <div class="col-md-4">
                            <article class="public-purpose-card">
                                <div class="public-card-icon">
                                    <i class="fa-solid fa-chart-line" aria-hidden="true"></i>
                                </div>
                                <h3 class="public-card-title">Iklim usaha kondusif</h3>
                                <p class="public-card-copy">
                                    Mendorong iklim usaha yang profesional dan kondusif bagi para pengusaha di sektor energi.
                                </p>
                            </article>
                        </div>
                        <div class="col-md-4">
                            <article class="public-purpose-card">
                                <div class="public-card-icon green">
                                    <i class="fa-solid fa-people-group" aria-hidden="true"></i>
                                </div>
                                <h3 class="public-card-title">Hubungan harmonis</h3>
                                <p class="public-card-copy">
                                    Mengupayakan hubungan industrial yang harmonis di lingkungan usaha dan industri.
                                </p>
                            </article>
                        </div>
                        <div class="col-md-4">
                            <article class="public-purpose-card">
                                <div class="public-card-icon red">
                                    <i class="fa-solid fa-handshake" aria-hidden="true"></i>
                                </div>
                                <h3 class="public-card-title">Komunikasi dan sinergi</h3>
                                <p class="public-card-copy">
                                    Memfasilitasi komunikasi, kerja sama, sinergi, dan layanan bagi para anggota.
                                </p>
                            </article>
                        </div>
                    </div>
                </div>
            </section>

            <section class="public-section public-projects" id="proyek">
                <div class="container">
                    <div class="mb-5">
                        <span class="public-section-label">Informasi proyek</span>
                        <h2 class="public-section-title">Proyek tersedia</h2>
                        <p class="public-section-copy mb-0">Temukan proyek yang dipublikasikan oleh PERMIGASTARA.</p>
                    </div>

                    @if ($projects->isNotEmpty())
                        <div class="row g-4">
                            @foreach ($projects as $project)
                                @php($publicInfo = $project->public_snapshot ?? [])
                                <div class="col-md-6 col-lg-4">
                                    <article class="public-purpose-card public-project-card">
                                        <div class="public-card-icon"><i class="fa-solid fa-briefcase" aria-hidden="true"></i></div>
                                        @include('projects._public-info', ['publicInfo' => $publicInfo])
                                        @if ($project->company_id === null)
                                            <a href="{{ route('login') }}" class="btn btn-primary mt-3">Masuk untuk mengajukan</a>
                                        @else
                                            <p class="public-project-meta"><strong>Pengajuan ditutup</strong></p>
                                        @endif
                                    </article>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4">{{ $projects->links('pagination::bootstrap-5') }}</div>
                    @else
                        <div class="public-purpose-card">
                            <p class="public-card-copy">Belum ada proyek yang dipublikasikan saat ini.</p>
                        </div>
                    @endif
                </div>
            </section>

            <section class="public-section public-focus" id="bidang">
                <div class="container">
                    <div class="row align-items-end g-4 mb-5">
                        <div class="col-lg-7">
                            <span class="public-section-label">Ruang lingkup</span>
                            <h2 class="public-section-title">Kolaborasi lintas sektor energi</h2>
                        </div>
                        <div class="col-lg-5">
                            <p class="public-section-copy mb-0">
                                Menyatukan pelaku usaha dari sektor energi untuk membuka ruang dialog, memperkuat sinergi, dan memberikan manfaat bagi anggota.
                            </p>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-4">
                            <article class="public-energy-card">
                                <div class="public-card-icon">
                                    <i class="fa-solid fa-oil-well" aria-hidden="true"></i>
                                </div>
                                <h3 class="public-card-title">Minyak dan gas bumi</h3>
                                <p class="public-card-copy">Mewadahi pengusaha di sektor minyak dan gas bumi Indonesia.</p>
                            </article>
                        </div>
                        <div class="col-md-4">
                            <article class="public-energy-card">
                                <div class="public-card-icon">
                                    <i class="fa-solid fa-lightbulb" aria-hidden="true"></i>
                                </div>
                                <h3 class="public-card-title">Energi baru</h3>
                                <p class="public-card-copy">Mendorong komunikasi dan kerja sama di bidang energi baru.</p>
                            </article>
                        </div>
                        <div class="col-md-4">
                            <article class="public-energy-card">
                                <div class="public-card-icon">
                                    <i class="fa-solid fa-leaf" aria-hidden="true"></i>
                                </div>
                                <h3 class="public-card-title">Energi terbarukan</h3>
                                <p class="public-card-copy">Memperluas sinergi antarpengusaha energi terbarukan.</p>
                            </article>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="public-footer">
            <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                <span>&copy; {{ date('Y') }} PERMIGASTARA. Professional dan Berdaya.</span>
                <a class="public-nav-link" href="{{ route('login') }}">Masuk ke sistem anggota</a>
            </div>
        </footer>

        <script>
            (() => {
                const carousel = document.querySelector('[data-public-carousel]');

                if (!carousel || carousel.dataset.carouselInitialized === 'true') {
                    return;
                }

                carousel.dataset.carouselInitialized = 'true';

                const slides = [...carousel.querySelectorAll('.public-carousel-slide')];
                const dots = [...carousel.querySelectorAll('[data-carousel-dot]')];
                const previousButton = carousel.querySelector('[data-carousel-prev]');
                const nextButton = carousel.querySelector('[data-carousel-next]');
                let activeSlide = 0;
                let timer;

                const showSlide = (index) => {
                    activeSlide = (index + slides.length) % slides.length;

                    slides.forEach((slide, slideIndex) => {
                        slide.classList.toggle('is-active', slideIndex === activeSlide);
                    });

                    dots.forEach((dot, dotIndex) => {
                        const isActive = dotIndex === activeSlide;
                        dot.classList.toggle('is-active', isActive);
                        dot.setAttribute('aria-selected', String(isActive));
                    });
                };

                const restartTimer = () => {
                    window.clearInterval(timer);
                    timer = window.setInterval(() => showSlide(activeSlide + 1), 5500);
                };

                previousButton?.addEventListener('click', () => {
                    showSlide(activeSlide - 1);
                    restartTimer();
                });

                nextButton?.addEventListener('click', () => {
                    showSlide(activeSlide + 1);
                    restartTimer();
                });

                dots.forEach((dot) => {
                    dot.addEventListener('click', () => {
                        showSlide(Number(dot.dataset.carouselDot));
                        restartTimer();
                    });
                });

                carousel.addEventListener('mouseenter', () => window.clearInterval(timer));
                carousel.addEventListener('mouseleave', restartTimer);

                if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    restartTimer();
                }
            })();
        </script>
    </body>
</html>
