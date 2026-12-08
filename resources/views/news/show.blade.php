<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $news->title }} | PERMIGASTARA</title>
        <link rel="icon" type="image/png" href="{{ asset('images/permigastara-logo.png') }}">
        @include('layouts._display-scale')
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
        <header class="bg-white border-bottom">
            <nav class="container py-3" aria-label="Navigasi utama">
                <a class="text-decoration-none fw-bold" href="{{ auth()->check() ? route('dashboard') : route('home').'#berita' }}">PERMIGASTARA &mdash; Berita</a>
            </nav>
        </header>
        <main class="container py-5" style="max-width: 900px;">
            <article class="bg-white rounded shadow-sm p-4 p-md-5">
                <p class="text-muted">{{ $news->published_at->format('d M Y') }}</p>
                <h1 class="fw-bold mb-4">{{ $news->title }}</h1>
                @if ($news->imageUrl())
                    <img src="{{ $news->imageUrl() }}" alt="" class="img-fluid rounded mb-4">
                @endif
                <div style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $news->body }}</div>
            </article>
            @if ($otherNews->isNotEmpty())
                <section class="mt-5" aria-labelledby="other-news-title">
                    <h2 class="h4 fw-bold mb-3" id="other-news-title">Berita Lainnya</h2>
                    <div class="row g-3">
                        @foreach ($otherNews as $item)
                            <div class="col-md-4">
                                <article class="card h-100 border-0 shadow-sm">
                                    @if ($item->imageUrl())
                                        <img src="{{ $item->imageUrl() }}" alt="" class="card-img-top" style="height: 160px; object-fit: cover;">
                                    @endif
                                    <div class="card-body">
                                        <p class="text-muted small mb-2">{{ $item->published_at->format('d M Y') }}</p>
                                        <h3 class="h6 fw-bold"><a class="text-decoration-none" href="{{ route('news.show', $item) }}">{{ $item->title }}</a></h3>
                                        <p class="text-muted small mb-0">{{ \Illuminate\Support\Str::limit($item->body, 100) }}</p>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
            @auth
                <a class="d-inline-block mt-4" href="{{ route('dashboard') }}">&larr; Kembali ke dashboard</a>
            @else
                <a class="d-inline-block mt-4" href="{{ route('home') }}#berita">&larr; Kembali ke berita</a>
            @endauth
        </main>
    </body>
</html>
