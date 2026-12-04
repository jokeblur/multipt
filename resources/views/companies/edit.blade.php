@extends('layouts.app')

@section('title', 'Edit Perusahaan')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light p-3 rounded-2">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('companies.index') }}" class="text-decoration-none">Perusahaan</a></li>
            <li class="breadcrumb-item"><a href="{{ route('companies.show', $company) }}" class="text-decoration-none">{{ $company->company_name }}</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="h3 fw-bold text-dark">
                <i class="fas fa-edit text-primary me-2"></i> Edit Perusahaan
            </h1>
            <p class="text-muted mb-0">{{ $company->company_name }}</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-form me-2"></i> Formulir Perusahaan
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('companies.update', $company) }}" method="POST" id="companyForm" data-modal-source-form>
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Kode Perusahaan -->
                            <div class="col-md-6 mb-3">
                                <label for="company_code" class="form-label fw-bold">
                                    <i class="fas fa-hashtag text-primary"></i> Kode Perusahaan
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('company_code') is-invalid @enderror"
                                    id="company_code" name="company_code" value="{{ old('company_code', $company->company_code) }}"
                                    placeholder="Misal: PT001" required>
                                @error('company_code')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Nama Perusahaan -->
                            <div class="col-md-6 mb-3">
                                <label for="company_name" class="form-label fw-bold">
                                    <i class="fas fa-building text-primary"></i> Nama Perusahaan
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('company_name') is-invalid @enderror"
                                    id="company_name" name="company_name" value="{{ old('company_name', $company->company_name) }}"
                                    placeholder="Nama perusahaan lengkap" required>
                                @error('company_name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <!-- Email -->
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-bold">
                                    <i class="fas fa-envelope text-primary"></i> Email Perusahaan
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    id="email" name="email" value="{{ old('email', $company->email) }}"
                                    placeholder="email@perusahaan.com" required>
                                @error('email')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Telepon -->
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label fw-bold">
                                    <i class="fas fa-phone text-primary"></i> Nomor Telepon
                                </label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                    id="phone" name="phone" value="{{ old('phone', $company->phone) }}"
                                    placeholder="Misal: 02112345678">
                                @error('phone')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <!-- NPWP -->
                            <div class="col-md-6 mb-3">
                                <label for="npwp" class="form-label fw-bold">
                                    <i class="fas fa-id-card text-primary"></i> NPWP
                                </label>
                                <input type="text" class="form-control @error('npwp') is-invalid @enderror"
                                    id="npwp" name="npwp" value="{{ old('npwp', $company->npwp) }}"
                                    placeholder="Misal: 12.345.678.9-012.345">
                                @error('npwp')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Nama Direktur -->
                            <div class="col-md-6 mb-3">
                                <label for="director_name" class="form-label fw-bold">
                                    <i class="fas fa-user-tie text-primary"></i> Nama Direktur
                                </label>
                                <input type="text" class="form-control @error('director_name') is-invalid @enderror"
                                    id="director_name" name="director_name" value="{{ old('director_name', $company->director_name) }}"
                                    placeholder="Nama direktur perusahaan">
                                @error('director_name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Alamat -->
                        <div class="mb-3">
                            <label for="address" class="form-label fw-bold">
                                <i class="fas fa-map-marker-alt text-primary"></i> Alamat Perusahaan
                            </label>
                            <textarea class="form-control @error('address') is-invalid @enderror"
                                id="address" name="address" rows="3"
                                placeholder="Masukkan alamat lengkap perusahaan">{{ old('address', $company->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="mb-3">
                            <label for="status" class="form-label fw-bold">
                                <i class="fas fa-info-circle text-primary"></i> Status
                                <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('status') is-invalid @enderror"
                                id="status" name="status" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="active" {{ old('status', $company->status) === 'active' ? 'selected' : '' }}>
                                    <i class="fas fa-check-circle"></i> Aktif
                                </option>
                                <option value="inactive" {{ old('status', $company->status) === 'inactive' ? 'selected' : '' }}>
                                    <i class="fas fa-times-circle"></i> Nonaktif
                                </option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('companies.index') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-arrow-left me-2"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Card -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 bg-light">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">
                        <i class="fas fa-info-circle text-info me-2"></i> Informasi
                    </h5>
                    <div class="mb-3">
                        <small class="text-muted d-block">ID Perusahaan</small>
                        <strong>{{ $company->id }}</strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Dibuat Pada</small>
                        <strong>{{ $company->created_at->format('d M Y H:i') }}</strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Diperbarui Pada</small>
                        <strong>{{ $company->updated_at->format('d M Y H:i') }}</strong>
                    </div>
                    <hr>
                    <h5 class="card-title fw-bold mb-3">
                        <i class="fas fa-users text-success me-2"></i> Pengguna
                    </h5>
                    <p class="mb-2">
                        Total pengguna: <strong>{{ $company->users()->count() }}</strong>
                    </p>
                    <small class="text-muted d-block">Admin PT: <strong>{{ $company->users()->whereHas('roles', fn($q) => $q->where('name', 'admin_pt'))->count() }}</strong></small>
                    <small class="text-muted d-block">Staff PT: <strong>{{ $company->users()->whereHas('roles', fn($q) => $q->where('name', 'staff_pt'))->count() }}</strong></small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
