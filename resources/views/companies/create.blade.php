@extends('layouts.app')

@section('title', 'Tambah Perusahaan')

@section('content')
<div class="container-fluid">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light p-3 rounded-2">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('companies.index') }}" class="text-decoration-none">Perusahaan</a></li>
            <li class="breadcrumb-item active">Tambah Perusahaan</li>
        </ol>
    </nav>

    <div class="mb-4">
        <h1 class="h3 fw-bold text-dark"><i class="fas fa-plus-circle text-primary me-2"></i> Tambah Perusahaan Baru</h1>
        <p class="text-muted mb-0">Tambahkan perusahaan baru ke sistem</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light border-bottom">
                    <h2 class="h5 mb-0 fw-bold">Formulir Perusahaan</h2>
                </div>
                <div class="card-body">
                    @include('companies._create-form', ['isModal' => false])
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 bg-light">
                <div class="card-body">
                    <h2 class="h5 card-title fw-bold mb-3"><i class="fas fa-lightbulb text-warning me-2"></i> Informasi</h2>
                    <ul class="mb-0">
                        <li>Kode perusahaan harus unik.</li>
                        <li>Email adalah kontak utama perusahaan.</li>
                        <li>Pengguna dapat ditambahkan setelah perusahaan dibuat.</li>
                        <li>Semua field bertanda * wajib diisi.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
