@extends('layouts.app')

@section('title', 'Tambah Aktivitas Timeline')

@section('content')
<div class="container-fluid">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light p-3 rounded-2">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('projects.index') }}" class="text-decoration-none">Proyek</a></li>
            <li class="breadcrumb-item"><a href="{{ route('projects.show', $project) }}" class="text-decoration-none">{{ $project->project_name }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('projects.timelines.index', $project) }}" class="text-decoration-none">Timeline</a></li>
            <li class="breadcrumb-item active">Tambah Aktivitas</li>
        </ol>
    </nav>

    <div class="mb-4">
        <h1 class="h3 fw-bold text-dark">Tambah Aktivitas Timeline</h1>
        <p class="text-muted mb-0">{{ $project->project_code }} — {{ $project->project_name }}</p>
    </div>

    @include('projects.timelines._form', ['isEditing' => false])
</div>
@endsection
