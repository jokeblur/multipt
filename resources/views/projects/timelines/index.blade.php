@extends('layouts.app')

@section('title', 'Timeline Proyek')

@section('content')
<div class="container-fluid">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light p-3 rounded-2">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('projects.index') }}" class="text-decoration-none">Proyek</a></li>
            <li class="breadcrumb-item"><a href="{{ route('projects.show', $project) }}" class="text-decoration-none">{{ $project->project_name }}</a></li>
            <li class="breadcrumb-item active">Timeline</li>
        </ol>
    </nav>

    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h1 class="h3 fw-bold text-dark">
                <i class="fas fa-calendar-alt text-info me-2"></i>Timeline Proyek
            </h1>
            <p class="text-muted mb-0">{{ $project->project_code }} — {{ $project->project_name }}</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            @can('update', $project)
                <a href="{{ route('projects.timelines.create', $project) }}" class="btn btn-primary" data-modal-form data-modal-title="Tambah Aktivitas Timeline">
                    <i class="fas fa-plus me-2"></i>Tambah Aktivitas
                </a>
            @endcan
            <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="fas fa-list-alt text-primary me-2"></i>Daftar Aktivitas</h5>
            <span class="badge bg-primary">{{ $timelines->total() }}</span>
        </div>
        <div class="card-body p-0">
            @if ($timelines->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Aktivitas</th>
                                <th>Jadwal</th>
                                <th>Status</th>
                                <th>Deskripsi</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($timelines as $timeline)
                                <tr>
                                    <td class="fw-semibold">{{ $timeline->activity_name }}</td>
                                    <td class="text-nowrap">
                                        {{ $timeline->start_date->format('d M Y') }}
                                        <span class="text-muted">s.d.</span>
                                        {{ $timeline->end_date->format('d M Y') }}
                                    </td>
                                    <td>
                                        @if ($timeline->status === 'selesai')
                                            <span class="badge bg-success">{{ \App\Models\ProjectTimeline::STATUSES[$timeline->status] }}</span>
                                        @elseif ($timeline->status === 'berjalan')
                                            <span class="badge bg-primary">{{ \App\Models\ProjectTimeline::STATUSES[$timeline->status] }}</span>
                                        @elseif ($timeline->status === 'tertunda')
                                            <span class="badge bg-warning text-dark">{{ \App\Models\ProjectTimeline::STATUSES[$timeline->status] }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ \App\Models\ProjectTimeline::STATUSES[$timeline->status] }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $timeline->description ?: '-' }}</td>
                                    <td class="text-end text-nowrap">
                                        @can('update', $project)
                                            <a
                                                href="{{ route('projects.timelines.edit', [$project, $timeline]) }}"
                                                class="btn btn-sm btn-outline-primary"
                                                data-modal-form data-modal-title="Edit Aktivitas Timeline"
                                                aria-label="Edit {{ $timeline->activity_name }}"
                                            >
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form
                                                action="{{ route('projects.timelines.destroy', [$project, $timeline]) }}"
                                                method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Hapus aktivitas timeline ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus aktivitas timeline">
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
                    {{ $timelines->links() }}
                </div>
            @else
                <div class="text-center text-muted py-5">
                    <i class="fas fa-calendar-alt fa-2x mb-3"></i>
                    <p class="mb-0">Belum ada aktivitas pada timeline proyek ini.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
