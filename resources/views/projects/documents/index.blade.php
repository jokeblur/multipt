@extends('layouts.app')

@section('title', 'Dokumen Proyek')

@section('content')
<div class="container-fluid">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light p-3 rounded-2">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('projects.index') }}" class="text-decoration-none">Proyek</a></li>
            <li class="breadcrumb-item"><a href="{{ route('projects.show', $project) }}" class="text-decoration-none">{{ $project->project_name }}</a></li>
            <li class="breadcrumb-item active">Dokumen</li>
        </ol>
    </nav>

    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h1 class="h3 fw-bold text-dark">
                <i class="fas fa-folder-open text-primary me-2"></i>Dokumen Proyek
            </h1>
            <p class="text-muted mb-0">{{ $project->project_code }} — {{ $project->project_name }}</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Proyek
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Dokumen belum dapat diproses.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @can('create', [App\Models\ProjectDocument::class, $project])
        <button type="button" class="btn btn-primary mb-4 d-none"
            data-modal-inline="documentUploadCard" data-modal-title="Unggah Dokumen"
            @if ($errors->any()) data-modal-reopen @endif>
            <i class="fas fa-upload me-2"></i>Unggah Dokumen
        </button>
        <div class="card shadow-sm border-0 mb-4" id="documentUploadCard">
            <div class="card-header bg-light">
                <h5 class="mb-0 fw-bold"><i class="fas fa-upload text-primary me-2"></i>Unggah Dokumen</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('projects.documents.store', $project) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-lg-4 mb-3">
                            <label for="document_name" class="form-label">Nama dokumen</label>
                            <input
                                type="text"
                                id="document_name"
                                name="document_name"
                                class="form-control @error('document_name') is-invalid @enderror"
                                value="{{ old('document_name') }}"
                                maxlength="255"
                                required
                            >
                            @error('document_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-lg-3 mb-3">
                            <label for="document_type" class="form-label">Kategori</label>
                            <select
                                id="document_type"
                                name="document_type"
                                class="form-select @error('document_type') is-invalid @enderror"
                                required
                            >
                                <option value="">Pilih kategori</option>
                                @foreach ($uploadableDocumentTypes as $type => $label)
                                    <option value="{{ $type }}" @selected(old('document_type') === $type)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('document_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-lg-5 mb-3">
                            <label for="document_file" class="form-label">File</label>
                            <input
                                type="file"
                                id="document_file"
                                name="document_file"
                                class="form-control @error('document_file') is-invalid @enderror"
                                accept="{{ count($uploadableDocumentTypes) === 1 ? '.jpg,.jpeg,.png' : '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png' }}"
                                required
                            >
                            <div class="form-text">PDF, Office, JPG, JPEG, atau PNG; maksimal 10 MB.</div>
                            @error('document_file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Deskripsi (opsional)</label>
                            <textarea
                                id="description"
                                name="description"
                                class="form-control @error('description') is-invalid @enderror"
                                rows="2"
                                maxlength="2000"
                            >{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload me-2"></i>Unggah
                    </button>
                </form>
            </div>
        </div>
    @endcan

    <div class="card shadow-sm border-0">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="fas fa-file-alt text-primary me-2"></i>Daftar Dokumen</h5>
            <span class="badge bg-primary">{{ $documents->total() }}</span>
        </div>
        <div class="card-body p-0">
            @if ($documents->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama</th>
                                <th>Kategori</th>
                                <th>Deskripsi</th>
                                <th>Diunggah oleh</th>
                                <th>Waktu</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($documents as $document)
                                <tr>
                                    <td class="fw-semibold">{{ $document->document_name }}</td>
                                    <td>{{ $documentTypes[$document->document_type] ?? $document->document_type }}</td>
                                    <td>{{ $document->description ?: '-' }}</td>
                                    <td>{{ $document->uploader->name }}</td>
                                    <td>{{ $document->created_at->format('d M Y H:i') }}</td>
                                    <td class="text-end text-nowrap">
                                        @can('download', $document)
                                            <a
                                                href="{{ route('projects.documents.download', [$project, $document]) }}"
                                                class="btn btn-sm btn-outline-primary"
                                                aria-label="Unduh {{ $document->document_name }}"
                                            >
                                                <i class="fas fa-download"></i>
                                            </a>
                                        @endcan
                                        @can('delete', $document)
                                            <form
                                                action="{{ route('projects.documents.destroy', [$project, $document]) }}"
                                                method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Hapus dokumen ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus dokumen">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3 border-top">
                    {{ $documents->links() }}
                </div>
            @else
                <div class="text-center text-muted py-5">
                    <i class="fas fa-folder-open fa-2x mb-3"></i>
                    <p class="mb-0">Belum ada dokumen untuk proyek ini.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
