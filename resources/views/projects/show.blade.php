@extends('layouts.app')

@section('title', 'Detail Proyek')

@section('content')
<div class="container-fluid">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light p-3 rounded-2">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('projects.index') }}" class="text-decoration-none">Proyek</a></li>
            <li class="breadcrumb-item active">{{ $project->project_name }}</li>
        </ol>
    </nav>

    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <span class="badge bg-secondary">{{ $project->project_code }}</span>
            <h1 class="h3 fw-bold text-dark mt-2">{{ $project->project_name }}</h1>
            <p class="text-muted mb-0">
                <i class="fas fa-building me-1"></i>{{ $project->company?->company_name ?? 'Belum ditunjuk' }}
                @if ($project->project_location)
                    <span class="mx-2">·</span><i class="fas fa-map-marker-alt me-1"></i>{{ $project->project_location }}
                @endif
            </p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            @can('viewAny', [App\Models\ProjectDocument::class, $project])
                <a href="{{ route('projects.documents.index', $project) }}" class="btn btn-primary">
                    <i class="fas fa-folder-open me-2"></i>Dokumen
                </a>
            @endcan
            @can('viewAny', [App\Models\ProjectProgress::class, $project])
                <a href="{{ route('projects.progress.index', $project) }}" class="btn btn-success">
                    <i class="fas fa-chart-line me-2"></i>Progres
                </a>
            @endcan
            @can('view', $project)
                <a href="{{ route('projects.timelines.index', $project) }}" class="btn btn-info">
                    <i class="fas fa-calendar-alt me-2"></i>Timeline
                </a>
            @endcan
            @can('update', $project)
                <a href="{{ route('projects.edit', $project) }}" class="btn btn-warning" data-modal-form data-modal-title="Edit Proyek">
                    <i class="fas fa-edit me-2"></i>Edit
                </a>
            @endcan
            <a href="{{ route('projects.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-info-circle text-primary me-2"></i>Informasi Proyek</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">Nomor Kontrak</small>
                            <strong>{{ $project->contract_number ?: '-' }}</strong>
                        </div>
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">Nilai Kontrak</small>
                            <strong>Rp {{ number_format((float) $project->contract_value, 0, ',', '.') }}</strong>
                        </div>
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">Tanggal Mulai</small>
                            <strong>{{ $project->start_date?->format('d M Y') ?? '-' }}</strong>
                        </div>
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">Tanggal Selesai</small>
                            <strong>{{ $project->end_date?->format('d M Y') ?? '-' }}</strong>
                        </div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Deskripsi</small>
                        <p class="mb-0">{{ $project->description ?: 'Belum ada deskripsi.' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-chart-line text-primary me-2"></i>Ringkasan</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Progres</span>
                            <strong>{{ $project->progress_percentage }}%</strong>
                        </div>
                        <div class="progress" role="progressbar" aria-label="Progres proyek"
                            aria-valuenow="{{ $project->progress_percentage }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" style="width: {{ $project->progress_percentage }}%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Status</small>
                        <strong>{{ ucfirst(str_replace('_', ' ', $project->status)) }}</strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Dibuat oleh</small>
                        <strong>{{ $project->creator->name }}</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between small mb-2">
                        <span>Dokumen</span><strong>{{ $project->documents_count }}</strong>
                    </div>
                    <div class="d-flex justify-content-between small mb-2">
                        <span>Laporan progres</span><strong>{{ $project->progress_count }}</strong>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span>Aktivitas timeline</span><strong>{{ $project->timelines_count }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (auth()->user()->hasRole('super_admin'))
        <div class="card mt-4">
            <div class="card-header">
                <h2 class="h5 mb-0">Pengajuan Perusahaan</h2>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif
                @if ($project->company_id !== null)
                    <p class="text-muted">PT sudah ditunjuk. Pengajuan ditutup dan penunjukan tidak dapat diubah.</p>
                @else
                    <p class="text-muted">Pilih satu PT yang sudah mengajukan proposal. Penunjukan tidak dapat diubah.</p>
                @endif
                @if ($applications->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>Perusahaan</th><th>Diajukan oleh</th><th>Tanggal</th><th>Proposal</th><th>Status / Aksi</th></tr></thead>
                            <tbody>
                                @foreach ($applications as $application)
                                    <tr>
                                        <td>{{ $application->company->company_name }}</td>
                                        <td>{{ $application->submitter?->name ?? '-' }}</td>
                                        <td>{{ $application->created_at->format('d M Y H:i') }}</td>
                                        <td><a href="{{ route('project-applications.download', [$project, $application]) }}" class="btn btn-sm btn-outline-primary">Unduh</a></td>
                                        <td>
                                            @if ($project->company_id === null)
                                                <form method="POST" action="{{ route('project-applications.select', [$project, $application]) }}"
                                                    onsubmit="return confirm('Tunjuk PT ini? Penunjukan tidak dapat diubah.')">
                                                    @csrf
                                                    <button class="btn btn-sm btn-success" type="submit">Tunjuk PT</button>
                                                </form>
                                            @elseif ($project->company_id === $application->company_id)
                                                <span class="badge bg-success">Ditunjuk</span>
                                            @else
                                                <span class="badge bg-secondary">Tidak terpilih</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $applications->links('pagination::bootstrap-5') }}
                @else
                    <p class="text-muted mb-0">Belum ada pengajuan untuk proyek ini.</p>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
