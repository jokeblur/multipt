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

        @vite(['resources/css/app.css', 'resources/js/app.js'])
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
    </body>
</html>
