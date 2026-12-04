@extends('layouts.app')

@section('title', 'Detail Perusahaan')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light p-3 rounded-2">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('companies.index') }}" class="text-decoration-none">Perusahaan</a></li>
            <li class="breadcrumb-item active">{{ $company->company_name }}</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 fw-bold text-dark">
                <i class="fas fa-building text-primary me-2"></i> {{ $company->company_name }}
            </h1>
            <p class="text-muted mb-0">
                <span class="badge bg-secondary">{{ $company->company_code }}</span>
                @if ($company->status === 'active')
                    <span class="badge bg-success ms-2">
                        <i class="fas fa-check-circle"></i> Aktif
                    </span>
                @else
                    <span class="badge bg-danger ms-2">
                        <i class="fas fa-times-circle"></i> Nonaktif
                    </span>
                @endif
            </p>
        </div>
        <div class="col-md-4 text-end">
            <div class="btn-group" role="group">
                @can('update', $company)
                    <a href="{{ route('companies.edit', $company) }}" class="btn btn-warning" data-modal-form data-modal-title="Edit Perusahaan">
                        <i class="fas fa-edit me-2"></i> Edit
                    </a>
                @endcan
                @can('delete', $company)
                    <button type="button" class="btn btn-danger"
                        onclick="deleteCompany({{ $company->id }}, '{{ addslashes($company->company_name) }}')">
                        <i class="fas fa-trash me-2"></i> Hapus
                    </button>
                @endcan
                <a href="{{ route('companies.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Company Information -->
        <div class="col-lg-8">
            <!-- Basic Information Card -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-info-circle text-primary me-2"></i> Informasi Perusahaan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">Kode Perusahaan</small>
                            <strong>{{ $company->company_code }}</strong>
                        </div>
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">Nama Perusahaan</small>
                            <strong>{{ $company->company_name }}</strong>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">Email</small>
                            <strong>
                                <a href="mailto:{{ $company->email }}" class="text-decoration-none">
                                    {{ $company->email }}
                                </a>
                            </strong>
                        </div>
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">Telepon</small>
                            <strong>{{ $company->phone ?? '-' }}</strong>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">NPWP</small>
                            <strong>{{ $company->npwp ?? '-' }}</strong>
                        </div>
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">Nama Direktur</small>
                            <strong>{{ $company->director_name ?? '-' }}</strong>
                        </div>
                    </div>
                    @if ($company->address)
                        <div class="mb-3">
                            <small class="text-muted d-block">Alamat</small>
                            <strong>{{ $company->address }}</strong>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Users List Card -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light border-bottom">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-users text-primary me-2"></i> Pengguna Perusahaan
                                <span class="badge bg-primary">{{ $company->users()->count() }}</span>
                            </h5>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if ($company->users()->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nama</th>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($company->users as $user)
                                        <tr>
                                            <td>
                                                <strong>{{ $user->name }}</strong>
                                            </td>
                                            <td>{{ $user->username }}</td>
                                            <td>
                                                <a href="mailto:{{ $user->email }}" class="text-decoration-none">
                                                    {{ $user->email }}
                                                </a>
                                            </td>
                                            <td>
                                                @forelse ($user->roles as $role)
                                                    <span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $role->name)) }}</span>
                                                @empty
                                                    <span class="text-muted small">Tidak ada role</span>
                                                @endforelse
                                            </td>
                                            <td>
                                                @if ($user->status === 'active')
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check-circle"></i> Aktif
                                                    </span>
                                                @else
                                                    <span class="badge bg-danger">
                                                        <i class="fas fa-times-circle"></i> Nonaktif
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-user-slash text-muted" style="font-size: 2rem;"></i>
                            <p class="text-muted mt-2">Belum ada pengguna di perusahaan ini</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Statistics Card -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-chart-bar text-primary me-2"></i> Statistik
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center mb-3">
                        <div class="col-6">
                            <div class="p-3 bg-light rounded">
                                <div class="h5 fw-bold text-primary">{{ $company->users()->count() }}</div>
                                <small class="text-muted d-block">Total Pengguna</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-light rounded">
                                <div class="h5 fw-bold text-success">{{ $company->projects()->count() }}</div>
                                <small class="text-muted d-block">Total Proyek</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Details Card -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-clock text-primary me-2"></i> Detail
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block">ID</small>
                        <code>{{ $company->id }}</code>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Dibuat Pada</small>
                        <strong>{{ $company->created_at->format('d M Y H:i') }}</strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Diperbarui Pada</small>
                        <strong>{{ $company->updated_at->format('d M Y H:i') }}</strong>
                    </div>
                </div>
            </div>

            <!-- Status Card -->
            <div class="card shadow-sm border-0 @if ($company->status === 'active') border-success @else border-danger @endif">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-2">
                        <i class="fas fa-info-circle me-2"></i> Status Perusahaan
                    </h5>
                    @if ($company->status === 'active')
                        <p class="text-success mb-0">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>Perusahaan Aktif</strong>
                        </p>
                        <small class="text-muted">Perusahaan ini dapat menggunakan semua fitur sistem</small>
                    @else
                        <p class="text-danger mb-0">
                            <i class="fas fa-times-circle me-2"></i>
                            <strong>Perusahaan Nonaktif</strong>
                        </p>
                        <small class="text-muted">Perusahaan ini tidak dapat menggunakan fitur sistem</small>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Form (Hidden) -->
<form id="deleteForm" method="POST" style="display: none;">
    @method('DELETE')
    @csrf
</form>

<script>
function deleteCompany(id, name) {
    Swal.fire({
        title: 'Hapus Perusahaan?',
        text: `Anda akan menghapus perusahaan "${name}". Tindakan ini tidak dapat dibatalkan.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.getElementById('deleteForm');
            form.action = `/companies/${id}`;
            form.submit();
        }
    });
}
</script>
@endsection
