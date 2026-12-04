@extends('layouts.app')

@section('title', 'Detail Pengguna')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light p-3 rounded-2">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('users.index') }}" class="text-decoration-none">Pengguna</a></li>
            <li class="breadcrumb-item active">{{ $user->name }}</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 fw-bold text-dark">
                <i class="fas fa-user text-primary me-2"></i> {{ $user->name }}
            </h1>
            <p class="text-muted mb-0">
                <code>{{ $user->username }}</code>
                @if ($user->status === 'active')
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
                @can('update', $user)
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-warning" data-modal-form data-modal-title="Edit Pengguna">
                        <i class="fas fa-edit me-2"></i> Edit
                    </a>
                @endcan
                @can('delete', $user)
                    @if ($user->id !== auth()->id())
                        <button type="button" class="btn btn-danger"
                            onclick="deleteUser({{ $user->id }}, '{{ addslashes($user->name) }}')">
                            <i class="fas fa-trash me-2"></i> Hapus
                        </button>
                    @endif
                @endcan
                <a href="{{ route('users.index') }}" class="btn btn-secondary">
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
        <!-- User Information -->
        <div class="col-lg-8">
            <!-- Basic Information Card -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-user-circle text-primary me-2"></i> Informasi Pengguna
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">Nama Lengkap</small>
                            <strong>{{ $user->name }}</strong>
                        </div>
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">Username</small>
                            <code>{{ $user->username }}</code>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">Email</small>
                            <strong>
                                <a href="mailto:{{ $user->email }}" class="text-decoration-none">
                                    {{ $user->email }}
                                </a>
                            </strong>
                        </div>
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">Perusahaan</small>
                            @if ($user->company)
                                <strong>
                                    <a href="{{ route('companies.show', $user->company) }}" class="text-decoration-none">
                                        {{ $user->company->company_name }}
                                    </a>
                                </strong>
                            @else
                                <strong class="text-muted">-</strong>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Role & Permissions Card -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-shield-alt text-primary me-2"></i> Hak Akses
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block">Role</small>
                        @forelse ($user->roles as $role)
                            <span class="badge bg-success" style="font-size: 0.95rem; padding: 0.5rem 0.75rem;">
                                {{ ucfirst(str_replace('_', ' ', $role->name)) }}
                            </span>
                        @empty
                            <span class="text-muted small">Tidak ada role</span>
                        @endforelse
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block">Permissions</small>
                        @php
                            $permissions = $user->getAllPermissions();
                        @endphp
                        @if ($permissions->count() > 0)
                            <div class="row">
                                @foreach ($permissions->chunk(3) as $permissionChunk)
                                    <div class="col-md-6">
                                        @foreach ($permissionChunk as $permission)
                                            <div class="form-check">
                                                <i class="fas fa-check text-success me-2"></i>
                                                <small>{{ ucfirst(str_replace('_', ' ', $permission->name)) }}</small>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <span class="text-muted small">Tidak ada permissions</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Activity Logs Card -->
            @if ($activityCount > 0)
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-light border-bottom">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-history text-primary me-2"></i> Aktivitas Terbaru
                            <span class="badge bg-primary">{{ $activityCount }}</span>
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Aktivitas</th>
                                        <th>Waktu</th>
                                        <th>IP Address</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($activityLogs as $log)
                                        <tr>
                                            <td>
                                                <small>{{ $log->activity }}</small>
                                                @if ($log->description)
                                                    <div class="small text-muted">{{ $log->description }}</div>
                                                @endif
                                            </td>
                                            <td><small>{{ $log->created_at->format('d M Y H:i') }}</small></td>
                                            <td><code>{{ $log->ip_address ?? '-' }}</code></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Status Card -->
            <div class="card shadow-sm border-0 mb-4 @if ($user->status === 'active') border-success @else border-danger @endif">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-2">
                        <i class="fas fa-info-circle me-2"></i> Status Akun
                    </h5>
                    @if ($user->status === 'active')
                        <p class="text-success mb-0">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>Akun Aktif</strong>
                        </p>
                        <small class="text-muted">Pengguna dapat menggunakan sistem</small>
                    @else
                        <p class="text-danger mb-0">
                            <i class="fas fa-times-circle me-2"></i>
                            <strong>Akun Nonaktif</strong>
                        </p>
                        <small class="text-muted">Pengguna tidak dapat menggunakan sistem</small>
                    @endif
                </div>
            </div>

            <!-- Email Verification Card -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-envelope text-primary me-2"></i> Email
                    </h5>
                </div>
                <div class="card-body">
                    <small class="text-muted d-block">Email Terverifikasi</small>
                    @if ($user->email_verified_at)
                        <strong class="text-success">
                            <i class="fas fa-check-circle"></i> Terverifikasi
                        </strong>
                        <small class="text-muted d-block">{{ $user->email_verified_at->format('d M Y H:i') }}</small>
                    @else
                        <strong class="text-warning">
                            <i class="fas fa-clock"></i> Belum Terverifikasi
                        </strong>
                    @endif
                </div>
            </div>

            <!-- Timeline Card -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-clock text-primary me-2"></i> Timeline
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block">ID Pengguna</small>
                        <code>{{ $user->id }}</code>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Dibuat Pada</small>
                        <strong>{{ $user->created_at->format('d M Y H:i') }}</strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Diperbarui Pada</small>
                        <strong>{{ $user->updated_at->format('d M Y H:i') }}</strong>
                    </div>
                </div>
            </div>

            <!-- Statistics Card -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-chart-bar text-primary me-2"></i> Statistik
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <div class="h6 fw-bold text-primary">{{ $user->projects->count() }}</div>
                                <small class="text-muted d-block">Proyek</small>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <div class="h6 fw-bold text-success">{{ $activityCount }}</div>
                                <small class="text-muted d-block">Aktivitas</small>
                            </div>
                        </div>
                    </div>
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
function deleteUser(id, name) {
    Swal.fire({
        title: 'Hapus Pengguna?',
        text: `Anda akan menghapus pengguna "${name}". Tindakan ini tidak dapat dibatalkan.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.getElementById('deleteForm');
            form.action = `/users/${id}`;
            form.submit();
        }
    });
}
</script>
@endsection
