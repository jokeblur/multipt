@extends('layouts.app')

@section('title', $news->exists ? 'Edit Berita' : 'Tambah Berita')

@section('content')
<div class="container-fluid">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light p-3 rounded-2">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('news.index') }}">Berita</a></li>
            <li class="breadcrumb-item active">{{ $news->exists ? 'Edit' : 'Tambah' }}</li>
        </ol>
    </nav>
    <h1 class="h3 fw-bold mb-4">{{ $news->exists ? 'Edit Berita' : 'Tambah Berita' }}</h1>
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Validasi gagal.</strong>
            <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ $news->exists ? route('news.update', $news) : route('news.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if ($news->exists) @method('PUT') @endif
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="title">Judul</label>
                    <input class="form-control" id="title" name="title" maxlength="200" value="{{ old('title', $news->title) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="body">Isi berita</label>
                    <textarea class="form-control" id="body" name="body" rows="12" required>{{ old('body', $news->body) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="image">Gambar berita (opsional)</label>
                    @if ($news->imageUrl())
                        <div class="mb-2"><img src="{{ $news->imageUrl() }}" alt="Gambar berita saat ini" class="img-thumbnail" style="max-height: 160px;"></div>
                    @endif
                    <input class="form-control" id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp">
                    <small class="text-muted">JPG, PNG, atau WebP, maksimal 10 MB. Gambar baru menggantikan gambar sebelumnya.</small>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold" for="is_published">Status</label>
                    <select class="form-select" id="is_published" name="is_published">
                        <option value="0" @selected((string) old('is_published', $news->published_at ? '1' : '0') === '0')>Draft</option>
                        <option value="1" @selected((string) old('is_published', $news->published_at ? '1' : '0') === '1')>Publikasikan</option>
                    </select>
                </div>
                <button class="btn btn-primary" type="submit">Simpan</button>
                <a class="btn btn-outline-secondary" href="{{ route('news.index') }}">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
