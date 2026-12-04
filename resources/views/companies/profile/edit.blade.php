@extends('layouts.app')

@section('title', 'Profil Perusahaan')
@section('breadcrumb', 'Profil Perusahaan')

@section('content')
<div class="container-fluid">
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h1 class="h3 fw-bold text-dark mb-1">
                <i class="fas fa-building text-primary me-2" aria-hidden="true"></i> Profil Perusahaan
            </h1>
            <p class="text-muted mb-0">Kelola informasi dan logo perusahaan Anda.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light border-bottom">
                    <h2 class="h5 mb-0 fw-bold">Informasi perusahaan</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('company-profile.update') }}" method="POST" enctype="multipart/form-data" data-modal-source-form>
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="logo" class="form-label fw-bold">Logo perusahaan</label>
                            <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 mb-3">
                                @if ($logoUrl)
                                    <img
                                        src="{{ $logoUrl }}"
                                        alt="Logo {{ $company->company_name }}"
                                        class="img-thumbnail"
                                        style="width: 144px; height: 144px; object-fit: contain;"
                                    >
                                @else
                                    <div class="d-flex align-items-center justify-content-center bg-light rounded border text-muted"
                                        style="width: 144px; height: 144px;">
                                        <i class="fas fa-image fa-2x" aria-hidden="true"></i>
                                    </div>
                                @endif
                                <div class="flex-grow-1">
                                    <input
                                        type="file"
                                        id="logo"
                                        name="logo"
                                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                        class="form-control @error('logo') is-invalid @enderror"
                                        aria-describedby="logo-help"
                                    >
                                    <div id="logo-help" class="form-text">JPG, PNG, atau WebP. Maksimal 2 MB dan 2000 x 2000 piksel.</div>
                                    @error('logo')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="company_name" class="form-label fw-bold">Nama perusahaan <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    id="company_name"
                                    name="company_name"
                                    value="{{ old('company_name', $company->company_name) }}"
                                    class="form-control @error('company_name') is-invalid @enderror"
                                    maxlength="100"
                                    required
                                >
                                @error('company_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-bold">Email perusahaan <span class="text-danger">*</span></label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email', $company->email) }}"
                                    class="form-control @error('email') is-invalid @enderror"
                                    maxlength="100"
                                    required
                                >
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label fw-bold">Nomor telepon</label>
                                <input
                                    type="text"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone', $company->phone) }}"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    maxlength="20"
                                >
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="npwp" class="form-label fw-bold">NPWP</label>
                                <input
                                    type="text"
                                    id="npwp"
                                    name="npwp"
                                    value="{{ old('npwp', $company->npwp) }}"
                                    class="form-control @error('npwp') is-invalid @enderror"
                                    maxlength="15"
                                >
                                @error('npwp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="director_name" class="form-label fw-bold">Nama direktur</label>
                            <input
                                type="text"
                                id="director_name"
                                name="director_name"
                                value="{{ old('director_name', $company->director_name) }}"
                                class="form-control @error('director_name') is-invalid @enderror"
                                maxlength="100"
                            >
                            @error('director_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="address" class="form-label fw-bold">Alamat perusahaan</label>
                            <textarea
                                id="address"
                                name="address"
                                rows="3"
                                maxlength="255"
                                class="form-control @error('address') is-invalid @enderror"
                            >{{ old('address', $company->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 border-top pt-3">
                            <small class="text-muted">Kode perusahaan dan status dikelola oleh Super Admin.</small>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2" aria-hidden="true"></i> Simpan profil
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h2 class="h5 fw-bold mb-3">Detail perusahaan</h2>
                    <div class="mb-3">
                        <small class="text-muted d-block">Kode perusahaan</small>
                        <strong>{{ $company->company_code }}</strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Status</small>
                        <span class="badge bg-{{ $company->status === 'active' ? 'success' : 'secondary' }}">
                            {{ $company->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    <p class="small text-muted mb-0">
                        Informasi kode dan status perusahaan hanya dapat diubah oleh Super Admin.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
