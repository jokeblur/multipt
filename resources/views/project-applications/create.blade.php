@extends('layouts.app')

@section('title', 'Ajukan Proposal')
@section('breadcrumb', 'Ajukan Proposal')

@section('content')
<div class="container-fluid">
    <h1 class="h3 fw-bold">Ajukan Proposal</h1>
    <p class="text-muted">{{ $project->public_snapshot['project_name'] ?? 'Proyek tersedia' }}</p>
    <div class="card">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            <form action="{{ route('project-applications.store', $project) }}" method="POST" enctype="multipart/form-data" data-modal-source-form>
                @csrf
                <p class="fw-semibold">{{ $project->public_snapshot['project_name'] ?? 'Proyek tersedia' }}</p>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="proposal">File proposal</label>
                    <input class="form-control @error('proposal') is-invalid @enderror" type="file" id="proposal" name="proposal"
                        accept=".pdf,.doc,.docx" aria-describedby="proposal-help" required>
                    <div id="proposal-help" class="form-text">PDF, DOC, atau DOCX, maksimal 2 MB. Satu pengajuan untuk setiap PT.</div>
                    @error('proposal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('project-applications.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Kirim Proposal</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
