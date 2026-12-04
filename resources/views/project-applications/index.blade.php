@extends('layouts.app')

@section('title', 'Proyek Tersedia')
@section('breadcrumb', 'Proyek Tersedia')

@section('content')
<div class="container-fluid">
    <h1 class="h3 fw-bold">Proyek Tersedia</h1>
    <p class="text-muted">Ajukan proposal atas nama perusahaan Anda. Setiap PT hanya dapat mengajukan satu proposal per proyek.</p>

    @if ($projects->isNotEmpty())
        <div class="row g-3">
            @foreach ($projects as $project)
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100">
                        <div class="card-body">
                            @include('projects._public-info', ['publicInfo' => $project->public_snapshot ?? []])
                            @if ($project->already_applied)
                                <span class="badge bg-secondary mt-2">Sudah diajukan</span>
                            @else
                                <a href="{{ route('project-applications.create', $project) }}" class="btn btn-primary mt-2"
                                    data-modal-form data-modal-title="Ajukan Proposal">Ajukan Proposal</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-3">{{ $projects->links('pagination::bootstrap-5') }}</div>
    @else
        <div class="alert alert-light border">Belum ada proyek yang terbuka untuk pengajuan.</div>
    @endif

    <div class="card mt-4">
        <div class="card-header"><h2 class="h5 mb-0">Pengajuan PT Anda</h2></div>
        <div class="card-body">
            @if ($applications->isNotEmpty())
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Proyek</th><th>Tanggal</th><th>Status</th><th>Proposal</th></tr></thead>
                        <tbody>
                            @foreach ($applications as $application)
                                <tr>
                                    <td>{{ $application->project->is_public ? ($application->project->public_snapshot['project_name'] ?? 'Proyek tersedia') : 'Proyek tidak lagi dipublikasikan' }}</td>
                                    <td>{{ $application->created_at->format('d M Y H:i') }}</td>
                                    <td>
                                        @if ($application->project->company_id === null)
                                            <span class="badge bg-warning text-dark">Menunggu penunjukan</span>
                                        @elseif ($application->project->company_id === $application->company_id)
                                            <span class="badge bg-success">PT ditunjuk</span>
                                        @else
                                            <span class="badge bg-secondary">Tidak terpilih</span>
                                        @endif
                                    </td>
                                    <td><a href="{{ route('project-applications.download', [$application->project, $application]) }}" class="btn btn-sm btn-outline-primary">Unduh</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $applications->links('pagination::bootstrap-5') }}
            @else
                <p class="text-muted mb-0">PT Anda belum mengajukan proyek.</p>
            @endif
        </div>
    </div>
</div>
@endsection
