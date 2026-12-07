@extends('layouts.app')

@section('title', 'Media Landing Page')

@section('content')
<div class="container-fluid">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light p-3 rounded-2">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item active">Media Landing Page</li>
        </ol>
    </nav>

    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 fw-bold text-dark">
                <i class="fas fa-photo-film text-primary me-2"></i> Media Landing Page
            </h1>
            <p class="text-muted mb-0">Kelola gambar carousel dan video latar halaman awal.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Validasi gagal.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-light">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-images me-2"></i>Tambah Gambar Carousel</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('landing-media.images.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <label class="form-label fw-semibold" for="landing-images">Pilih satu atau beberapa gambar</label>
                        <input class="form-control" id="landing-images" type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple required>
                        <small class="text-muted d-block mt-2">JPG, PNG, atau WebP. Maksimal 10 MB per gambar.</small>
                        <button class="btn btn-primary mt-3" type="submit">
                            <i class="fas fa-upload me-2"></i>Upload Gambar
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-light">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-video me-2"></i>Upload Video</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('landing-media.video.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <label class="form-label fw-semibold" for="landing-video-title">Judul video</label>
                        <input class="form-control mb-3" id="landing-video-title" type="text" name="title" value="{{ old('title') }}" maxlength="150">
                        <label class="form-label fw-semibold" for="landing-video">Pilih video</label>
                        <input class="form-control" id="landing-video" type="file" name="video" accept="video/mp4,video/webm" required>
                        <small class="text-muted d-block mt-2">MP4 atau WebM. Maksimal 100 MB. Upload otomatis dipotong menjadi chunk.</small>
                        <button class="btn btn-primary mt-3" id="upload-video-button" type="submit">
                            <i class="fas fa-upload me-2"></i>Upload Video
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="fas fa-photo-film me-2"></i>Media Aktif</h5>
            <span class="badge bg-primary">{{ $media->count() }} media</span>
        </div>
        <div class="card-body">
            @if ($media->isEmpty())
                <p class="text-muted mb-0">Belum ada media khusus. Halaman awal menggunakan lima gambar default.</p>
            @else
                <div class="row g-3">
                    @foreach ($media as $item)
                        <div class="col-md-6 col-lg-4 col-xl-3">
                            <article class="card h-100 border">
                                <div class="ratio ratio-16x9 bg-dark">
                                    @if ($item->type === 'video')
                                        <video controls muted preload="metadata">
                                            <source src="{{ $item->url() }}">
                                        </video>
                                    @else
                                        <img src="{{ $item->url() }}" alt="{{ $item->title }}" class="object-fit-cover">
                                    @endif
                                </div>
                                <div class="card-body">
                                    <span class="badge {{ $item->type === 'video' ? 'bg-danger' : 'bg-primary' }}">{{ strtoupper($item->type) }}</span>
                                    <h6 class="mt-2 mb-1 text-truncate">{{ $item->title ?: 'Tanpa judul' }}</h6>
                                    <small class="text-muted">Urutan {{ $item->sort_order }}</small>
                                </div>
                                <div class="card-footer bg-white">
                                    <form action="{{ route('landing-media.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus media ini dari halaman awal?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm w-100" type="submit">
                                            <i class="fas fa-trash me-1"></i>Hapus
                                        </button>
                                    </form>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('form[action="{{ route('landing-media.video.store') }}"]');
    if (!form) {
        return;
    }

    const fileInput = form.querySelector('#landing-video');
    const titleInput = form.querySelector('#landing-video-title');
    const button = form.querySelector('#upload-video-button');

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const file = fileInput.files[0];
        if (!file) {
            return;
        }

        const extension = file.name.split('.').pop()?.toLowerCase();
        if (!['mp4', 'webm'].includes(extension)) {
            alert('Pilih video berformat MP4 atau WebM.');
            return;
        }
        if (file.size > 100 * 1024 * 1024) {
            alert('Ukuran video maksimal 100 MB.');
            return;
        }

        const chunkSize = 1024 * 1024;
        const chunkCount = Math.ceil(file.size / chunkSize);
        const uploadId = crypto.randomUUID ? crypto.randomUUID() : `${Date.now()}-${Math.random().toString(36).slice(2)}`;
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Mengunggah 0%';

        try {
            for (let chunkIndex = 0; chunkIndex < chunkCount; chunkIndex++) {
                const start = chunkIndex * chunkSize;
                const chunk = file.slice(start, Math.min(start + chunkSize, file.size));
                const formData = new FormData();
                formData.append('chunk', chunk, `${file.name}.part`);
                formData.append('upload_id', uploadId);
                formData.append('chunk_index', String(chunkIndex));
                formData.append('chunk_count', String(chunkCount));
                formData.append('file_name', file.name);
                formData.append('title', titleInput.value);

                const response = await fetch('{{ route('landing-media.video.chunk') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: formData,
                });

                if (!response.ok) {
                    const result = await response.json().catch(() => ({}));
                    throw new Error(result.message || 'Chunk video gagal diunggah.');
                }

                const percent = Math.round(((chunkIndex + 1) / chunkCount) * 100);
                button.innerHTML = `<i class="fas fa-spinner fa-spin me-2"></i>Mengunggah ${percent}%`;
            }

            window.location.reload();
        } catch (error) {
            alert(error.message);
            button.disabled = false;
            button.innerHTML = '<i class="fas fa-upload me-2"></i>Upload Video';
        }
    });
});
</script>
@endpush
@endsection
