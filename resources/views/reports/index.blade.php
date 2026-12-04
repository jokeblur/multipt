@extends('layouts.app')

@section('title', 'Laporan Progres')
@section('breadcrumb', 'Laporan')

@section('content')
<div class="container-fluid">
    <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1>Laporan Progres</h1>
            <p class="text-muted mb-0">Ringkasan laporan progres yang telah disetujui.</p>
        </div>
        <a href="{{ route('reports.export', request()->only(['company_id', 'start_date', 'end_date'])) }}" class="btn btn-success">
            <i class="fas fa-file-csv me-2"></i>Ekspor CSV
        </a>
    </div>

    <div class="card">
        <div class="card-header">Filter Laporan</div>
        <div class="card-body">
            <form method="GET" action="{{ route('reports.index') }}">
                <div class="row align-items-end">
                    <div class="col-md-4 mb-3">
                        <label for="company_id" class="form-label">Perusahaan</label>
                        <select id="company_id" name="company_id" class="form-select">
                            <option value="">Semua perusahaan</option>
                            @foreach ($companies as $company)
                                <option value="{{ $company->id }}" @selected((string) request('company_id') === (string) $company->id)>
                                    {{ $company->company_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="start_date" class="form-label">Dari tanggal</label>
                        <input id="start_date" name="start_date" type="date" class="form-control" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="end_date" class="form-label">Sampai tanggal</label>
                        <input id="end_date" name="end_date" type="date" class="form-control" value="{{ request('end_date') }}">
                    </div>
                    <div class="col-md-2 mb-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">Terapkan</button>
                        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Laporan disetujui</div>
                <div class="stat-number">{{ $reportCount }}</div>
                <span>{{ $reportCount }} laporan</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Proyek dilaporkan</div>
                <div class="stat-number">{{ $projectCount }}</div>
                <span>proyek</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Rata-rata progres</div>
                <div class="stat-number">{{ $averageProgress }}%</div>
                <span>dari laporan yang disetujui</span>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Riwayat Laporan</span>
            <span class="badge bg-primary">{{ $reports->total() }}</span>
        </div>
        <div class="card-body p-0">
            @if ($reports->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Perusahaan</th>
                                <th>Proyek</th>
                                <th>Progres</th>
                                <th>Deskripsi</th>
                                <th>Dilaporkan oleh</th>
                                <th>Disetujui oleh</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reports as $report)
                                <tr>
                                    <td>{{ $report->report_date->format('d M Y') }}</td>
                                    <td>{{ $report->project->company?->company_name ?? 'Belum ditunjuk' }}</td>
                                    <td>
                                        <a href="{{ route('projects.progress.index', $report->project) }}">
                                            {{ $report->project->project_name }}
                                        </a>
                                        <small class="d-block text-muted">{{ $report->project->project_code }}</small>
                                    </td>
                                    <td>{{ $report->progress_percentage }}%</td>
                                    <td>{{ $report->description ?: '-' }}</td>
                                    <td>{{ $report->reporter->name }}</td>
                                    <td>
                                        {{ $report->approver->name }}
                                        <small class="d-block text-muted">{{ $report->approved_at?->format('d M Y H:i') }}</small>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3 border-top">
                    {{ $reports->links() }}
                </div>
            @else
                <div class="text-center text-muted py-5">
                    <i class="fas fa-chart-bar fa-2x mb-3"></i>
                    <p class="mb-0">Tidak ada laporan progres disetujui untuk filter ini.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
