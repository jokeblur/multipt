@extends('layouts.app')

@section('title', 'Tambah Proyek')

@section('content')
<div class="container-fluid">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light p-3 rounded-2">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('projects.index') }}" class="text-decoration-none">Proyek</a></li>
            <li class="breadcrumb-item active">Tambah Proyek</li>
        </ol>
    </nav>

    <div class="mb-4">
        <h1 class="h3 fw-bold text-dark"><i class="fas fa-plus-circle text-primary me-2"></i> Tambah Proyek</h1>
        <p class="text-muted mb-0">Masukkan informasi proyek dan kontrak</p>
    </div>

    @include('projects._form', ['isEditing' => false])
</div>
@endsection
