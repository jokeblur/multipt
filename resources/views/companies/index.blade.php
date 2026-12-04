@extends('layouts.app')

@section('title', 'Manajemen Perusahaan')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light p-3 rounded-2">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item active">Perusahaan</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 fw-bold text-dark">
                <i class="fas fa-building text-primary me-2"></i> Manajemen Perusahaan
            </h1>
            <p class="text-muted mb-0">Kelola data perusahaan/PT di sistem</p>
        </div>
        <div class="col-md-4 text-end">
            @can('create', App\Models\Company::class)
                <a href="{{ route('companies.create') }}" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#createCompanyModal">
                    <i class="fas fa-plus me-2"></i> Tambah Perusahaan
                </a>
            @endcan
        </div>
    </div>

    <!-- Alert Messages -->
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <strong>Validasi Gagal!</strong>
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
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Companies Table -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-light border-bottom">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-list me-2"></i> Daftar Perusahaan
                        <span class="badge bg-primary">{{ $companies->total() }}</span>
                    </h5>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            @if ($companies->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="companiesTable">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Nama Perusahaan</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>Pengguna</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($companies as $company)
                                <tr>
                                    <td>
                                        <span class="badge bg-secondary">{{ $company->company_code }}</span>
                                    </td>
                                    <td>
                                        <strong>{{ $company->company_name }}</strong>
                                        @if ($company->director_name)
                                            <br><small class="text-muted">Direktur: {{ $company->director_name }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="mailto:{{ $company->email }}" class="text-decoration-none">
                                            {{ $company->email }}
                                        </a>
                                    </td>
                                    <td>{{ $company->phone ?? '-' }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $company->users()->count() }} Pengguna</span>
                                    </td>
                                    <td>
                                        @if ($company->status === 'active')
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle"></i> Aktif
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                <i class="fas fa-times-circle"></i> Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            @can('view', $company)
                                                <a href="{{ route('companies.show', $company) }}"
                                                    class="btn btn-outline-primary"
                                                    title="Lihat">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            @endcan
                                            @can('update', $company)
                                                <a href="{{ route('companies.edit', $company) }}"
                                                    class="btn btn-outline-warning"
                                                    data-modal-form data-modal-title="Edit Perusahaan"
                                                    title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endcan
                                            @can('delete', $company)
                                                <button type="button" class="btn btn-outline-danger"
                                                    onclick="deleteCompany({{ $company->id }}, '{{ addslashes($company->company_name) }}')"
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

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center p-3 border-top">
                    <div class="text-muted small">
                        Menampilkan {{ $companies->firstItem() }} hingga {{ $companies->lastItem() }}
                        dari {{ $companies->total() }} perusahaan
                    </div>
                    {{ $companies->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-inbox text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-3">Belum ada data perusahaan</p>
                    @can('create', App\Models\Company::class)
                        <a href="{{ route('companies.create') }}" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createCompanyModal">
                            Buat Perusahaan Pertama
                        </a>
                    @endcan
                </div>
            @endif
        </div>
    </div>
</div>

@can('create', App\Models\Company::class)
    <div class="modal fade" id="createCompanyModal" tabindex="-1" aria-labelledby="createCompanyModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="createCompanyModalTitle">Tambah Perusahaan</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    @include('companies._create-form', ['isModal' => true])
                </div>
            </div>
        </div>
    </div>
@endcan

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

@push('scripts')
    @if ($errors->any() && old('_creation_modal') === 'company')
        <script>
            bootstrap.Modal.getOrCreateInstance(document.getElementById('createCompanyModal')).show();
        </script>
    @endif
@endpush
