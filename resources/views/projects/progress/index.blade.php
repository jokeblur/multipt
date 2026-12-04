@extends('layouts.app')

@section('title', 'Progres Proyek')

@section('content')
<div class="container-fluid">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light p-3 rounded-2">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('projects.index') }}" class="text-decoration-none">Proyek</a></li>
            <li class="breadcrumb-item"><a href="{{ route('projects.show', $project) }}" class="text-decoration-none">{{ $project->project_name }}</a></li>
            <li class="breadcrumb-item active">Progres</li>
        </ol>
    </nav>

    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h1 class="h3 fw-bold text-dark">
                <i class="fas fa-chart-line text-success me-2"></i>Laporan Progres Proyek
            </h1>
            <p class="text-muted mb-0">{{ $project->project_code }} — {{ $project->project_name }}</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <span class="badge bg-success fs-6">{{ $project->progress_percentage }}% disetujui</span>
            <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary ms-2">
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
            <strong>Laporan progres belum dapat diproses.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @can('create', [App\Models\ProjectProgress::class, $project])
        <button type="button" class="btn btn-success mb-4 d-none"
            data-modal-inline="progressReportCard" data-modal-title="Kirim Laporan Progres"
            @if ($errors->any()) data-modal-reopen @endif>
            <i class="fas fa-upload me-2"></i>Kirim Laporan Progres
        </button>
        <div class="card shadow-sm border-0 mb-4" id="progressReportCard">
            <div class="card-header bg-light">
                <h5 class="mb-0 fw-bold"><i class="fas fa-upload text-success me-2"></i>Kirim Laporan Progres</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('projects.progress.store', $project) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label for="progress_percentage" class="form-label">Progres (%)</label>
                            <input
                                type="number"
                                id="progress_percentage"
                                name="progress_percentage"
                                class="form-control @error('progress_percentage') is-invalid @enderror"
                                value="{{ old('progress_percentage') }}"
                                min="0"
                                max="100"
                                step="1"
                                required
                            >
                            @error('progress_percentage')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="report_date" class="form-label">Tanggal laporan</label>
                            <input
                                type="date"
                                id="report_date"
                                name="report_date"
                                class="form-control @error('report_date') is-invalid @enderror"
                                value="{{ old('report_date', now()->toDateString()) }}"
                                max="{{ now()->toDateString() }}"
                                required
                            >
                            @error('report_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="evidence_file" class="form-label">Bukti progres (opsional)</label>
                            <input
                                type="file"
                                id="evidence_file"
                                name="evidence_file"
                                class="form-control @error('evidence_file') is-invalid @enderror"
                                accept=".jpg,.jpeg,.png,.pdf"
                            >
                            <div class="form-text">JPG, JPEG, PNG, atau PDF; maksimal 10 MB.</div>
                            @error('evidence_file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Deskripsi (opsional)</label>
                            <textarea
                                id="description"
                                name="description"
                                class="form-control @error('description') is-invalid @enderror"
                                rows="3"
                                maxlength="2000"
                            >{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-paper-plane me-2"></i>Kirim untuk Persetujuan
                    </button>
                </form>
            </div>
        </div>
    @endcan

    <div class="card shadow-sm border-0">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="fas fa-history text-primary me-2"></i>Riwayat Laporan</h5>
            <span class="badge bg-primary">{{ $reports->total() }}</span>
        </div>
        <div class="card-body p-0">
            @if ($reports->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Progres</th>
                                <th>Deskripsi</th>
                                <th>Dilaporkan oleh</th>
                                <th>Status</th>
                                <th>Bukti</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reports as $report)
                                <tr>
                                    <td>{{ $report->report_date->format('d M Y') }}</td>
                                    <td class="fw-semibold">{{ $report->progress_percentage }}%</td>
                                    <td>{{ $report->description ?: '-' }}</td>
                                    <td>{{ $report->reporter->name }}</td>
                                    <td>
                                        @if ($report->approval_status === \App\Models\ProjectProgress::APPROVAL_APPROVED)
                                            <span class="badge bg-success">Disetujui</span>
                                            @if ($report->approver)
                                                <small class="d-block text-muted mt-1">{{ $report->approver->name }}</small>
                                            @endif
                                        @else
                                            <span class="badge bg-warning text-dark">Menunggu persetujuan</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($report->evidence_file)
                                            @can('downloadEvidence', $report)
                                                <a
                                                    href="{{ route('projects.progress.evidence', [$project, $report]) }}"
                                                    class="btn btn-sm btn-outline-primary"
                                                    aria-label="Unduh bukti progres"
                                                >
                                                    <i class="fas fa-download"></i>
                                                </a>
                                            @endcan
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-end text-nowrap">
                                        @can('approve', $report)
                                            @if ($report->approval_status === \App\Models\ProjectProgress::APPROVAL_PENDING)
                                                <form
                                                    action="{{ route('projects.progress.approve', [$project, $report]) }}"
                                                    method="POST"
                                                    class="d-inline"
                                                    onsubmit="return confirm('Setujui laporan progres ini?')"
                                                >
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-success">
                                                        <i class="fas fa-check me-1"></i>Setujui
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3 border-top">
                    {{ $reports->links() }}
                </div>
            @else
                <div class="text-center text-muted py-5">
                    <i class="fas fa-chart-line fa-2x mb-3"></i>
                    <p class="mb-0">Belum ada laporan progres untuk proyek ini.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
