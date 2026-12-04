@extends('layouts.app')

@section('title', 'Manajemen Proyek')

@section('content')
<div class="container-fluid">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light p-3 rounded-2">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item active">Proyek</li>
        </ol>
    </nav>

    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h1 class="h3 fw-bold text-dark">
                <i class="fas fa-tasks text-primary me-2"></i> Manajemen Proyek
            </h1>
            <p class="text-muted mb-0">Kelola proyek dan informasi kontrak perusahaan</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            @can('create', App\Models\Project::class)
                <a href="{{ route('projects.create') }}" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createProjectModal">
                    <i class="fas fa-plus me-2"></i> Tambah Proyek
                </a>
            @endcan
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-light border-bottom">
            <h5 class="mb-0 fw-bold">
                <i class="fas fa-list me-2"></i> Daftar Proyek
                <span class="badge bg-primary">{{ $projects->total() }}</span>
            </h5>
        </div>
        <div class="card-body p-0">
            @if ($projects->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode / Proyek</th>
                                @if (auth()->user()->hasRole('super_admin'))
                                    <th>Perusahaan</th>
                                @endif
                                <th>Kontrak</th>
                                <th>Progres</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($projects as $project)
                                <tr>
                                    <td>
                                        <span class="badge bg-secondary">{{ $project->project_code }}</span>
                                        <div class="fw-semibold mt-1">{{ $project->project_name }}</div>
                                        <small class="text-muted">{{ $project->project_location ?: 'Lokasi belum diisi' }}</small>
                                        @if (auth()->user()->hasRole('super_admin'))
                                            <div><span class="badge {{ $project->is_public ? 'bg-success' : 'bg-secondary' }} mt-1">{{ $project->is_public ? 'Publik' : 'Privat' }}</span></div>
                                            <a class="small" href="{{ route('projects.show', $project) }}">{{ $project->applications_count }} pengajuan</a>
                                        @endif
                                    </td>
                                    @if (auth()->user()->hasRole('super_admin'))
                                        <td>{{ $project->company?->company_name ?? 'Belum ditunjuk' }}</td>
                                    @endif
                                    <td>
                                        <div>Rp {{ number_format((float) $project->contract_value, 0, ',', '.') }}</div>
                                        <small class="text-muted">{{ $project->contract_number ?: 'Nomor kontrak belum diisi' }}</small>
                                    </td>
                                    <td style="min-width: 130px;">
                                        <div class="d-flex justify-content-between small mb-1">
                                            <span>Progres</span>
                                            <strong>{{ $project->progress_percentage }}%</strong>
                                        </div>
                                        <div class="progress" role="progressbar"
                                            aria-label="Progres {{ $project->project_name }}"
                                            aria-valuenow="{{ $project->progress_percentage }}"
                                            aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar" style="width: {{ $project->progress_percentage }}%"></div>
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $statusColor = match ($project->status) {
                                                'selesai' => 'success',
                                                'berjalan' => 'primary',
                                                'tertunda' => 'warning',
                                                'dibatalkan' => 'danger',
                                                default => 'secondary',
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $statusColor }}">
                                            {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            @can('view', $project)
                                                <a href="{{ route('projects.show', $project) }}"
                                                    class="btn btn-outline-primary" title="Lihat">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            @endcan
                                            @can('update', $project)
                                                <a href="{{ route('projects.edit', $project) }}"
                                                    class="btn btn-outline-warning" title="Edit"
                                                    data-modal-form data-modal-title="Edit Proyek">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endcan
                                            @can('delete', $project)
                                                <button type="button" class="btn btn-outline-danger"
                                                    data-project-name="{{ $project->project_name }}"
                                                    data-delete-url="{{ route('projects.destroy', $project) }}"
                                                    title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 border-top">
                    <div class="text-muted small">
                        Menampilkan {{ $projects->firstItem() }} hingga {{ $projects->lastItem() }}
                        dari {{ $projects->total() }} proyek
                    </div>
                    {{ $projects->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-folder-open text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-3">Belum ada proyek untuk ditampilkan.</p>
                    @can('create', App\Models\Project::class)
                        <a href="{{ route('projects.create') }}" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createProjectModal">
                            Tambahkan Proyek Pertama
                        </a>
                    @endcan
                </div>
            @endif
        </div>
    </div>
</div>

@can('create', App\Models\Project::class)
    <div class="modal fade" id="createProjectModal" tabindex="-1" aria-labelledby="createProjectModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="createProjectModalTitle">Tambah Proyek</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    @include('projects._form', ['isEditing' => false, 'isModal' => true, 'project' => null])
                </div>
            </div>
        </div>
    </div>
@endcan

<form id="deleteProjectForm" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('scripts')
<script>
    @if ($errors->any() && old('_creation_modal') === 'project')
        bootstrap.Modal.getOrCreateInstance(document.getElementById('createProjectModal')).show();
    @endif

    document.querySelectorAll('[data-delete-url]').forEach((button) => {
        button.addEventListener('click', () => {
            Swal.fire({
                title: 'Hapus proyek?',
                text: `Proyek "${button.dataset.projectName}" beserta data dokumen, progres, dan timeline terkait akan dihapus.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.getElementById('deleteProjectForm');
                    form.action = button.dataset.deleteUrl;
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
