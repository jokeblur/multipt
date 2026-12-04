@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-th-large"></i> Dashboard</h1>
    <p class="text-muted mb-0">
        Selamat datang, {{ auth()->user()->name }}!
        @if ($isSuperAdmin)
            Ringkasan seluruh perusahaan dan proyek.
        @elseif ($companyName)
            Ringkasan proyek {{ $companyName }}.
        @else
            Akun Anda belum terhubung dengan perusahaan.
        @endif
    </p>
</div>

<div class="row">
    @if ($isSuperAdmin)
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card primary">
                <div class="stat-label">Total Perusahaan</div>
                <div class="stat-number">{{ number_format($totalCompanies) }}</div>
                <i class="fas fa-building text-primary"></i>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card primary">
                <div class="stat-label">Total Proyek</div>
                <div class="stat-number">{{ number_format($totalProjects) }}</div>
                <i class="fas fa-tasks text-primary"></i>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card success">
                <div class="stat-label">Proyek Berjalan</div>
                <div class="stat-number">{{ number_format($runningProjects) }}</div>
                <i class="fas fa-play-circle text-success"></i>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card danger">
                <div class="stat-label">Proyek Tertunda</div>
                <div class="stat-number">{{ number_format($pausedProjects) }}</div>
                <i class="fas fa-pause-circle text-danger"></i>
            </div>
        </div>
    @else
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card primary">
                <div class="stat-label">Total Proyek</div>
                <div class="stat-number">{{ number_format($totalProjects) }}</div>
                <i class="fas fa-tasks text-primary"></i>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card success">
                <div class="stat-label">Proyek Berjalan</div>
                <div class="stat-number">{{ number_format($runningProjects) }}</div>
                <i class="fas fa-play-circle text-success"></i>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card warning">
                <div class="stat-label">Proyek Persiapan</div>
                <div class="stat-number">{{ number_format($preparatoryProjects) }}</div>
                <i class="fas fa-cog text-warning"></i>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card primary">
                <div class="stat-label">Total Nilai Kontrak</div>
                <div class="stat-number" style="font-size: 20px;">
                    Rp {{ number_format($totalContractValue, 0, ',', '.') }}
                </div>
                <i class="fas fa-money-bill text-primary"></i>
            </div>
        </div>
    @endif
</div>

<div class="row">
    @if ($isSuperAdmin)
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-chart-pie me-2"></i> Status Proyek
                </div>
                <div class="card-body">
                    @if ($totalProjects === 0)
                        <p class="text-muted text-center">Belum ada data proyek.</p>
                    @endif
                    <canvas id="projectStatusChart" aria-label="Grafik status proyek"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-chart-bar me-2"></i> Proyek per Perusahaan
                </div>
                <div class="card-body">
                    @if ($companyProjectLabels === [])
                        <p class="text-muted text-center">Belum ada data perusahaan.</p>
                    @endif
                    <canvas id="projectPerCompanyChart" aria-label="Grafik proyek per perusahaan"></canvas>
                </div>
            </div>
        </div>
    @else
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-chart-line me-2"></i> Progres 10 Proyek Terbaru
                </div>
                <div class="card-body">
                    @if (! $canViewProjects || $totalProjects === 0)
                        <p class="text-muted text-center">Belum ada data proyek untuk ditampilkan.</p>
                    @endif
                    <canvas id="companyProgressChart" aria-label="Grafik progres proyek"></canvas>
                </div>
            </div>
        </div>
    @endif
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-clock me-2"></i> Proyek Terbaru</span>
        @can('viewAny', App\Models\Project::class)
            <a href="{{ route('projects.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
        @endcan
    </div>
    <div class="card-body p-0">
        @if ($latestProjects->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode / Proyek</th>
                            @if ($isSuperAdmin)
                                <th>Perusahaan</th>
                            @endif
                            <th>Nilai Kontrak</th>
                            <th>Progres</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($latestProjects as $project)
                            @php
                                $statusColor = match ($project->status) {
                                    'selesai' => 'success',
                                    'berjalan' => 'primary',
                                    'tertunda' => 'warning',
                                    'dibatalkan' => 'danger',
                                    default => 'secondary',
                                };
                            @endphp
                            <tr>
                                <td>
                                    <span class="badge bg-secondary">{{ $project->project_code }}</span>
                                    <div class="fw-semibold mt-1">{{ $project->project_name }}</div>
                                </td>
                                @if ($isSuperAdmin)
                                    <td>{{ $project->company?->company_name ?? 'Belum ditunjuk' }}</td>
                                @endif
                                <td>Rp {{ number_format((float) $project->contract_value, 0, ',', '.') }}</td>
                                <td>{{ $project->progress_percentage }}%</td>
                                <td>
                                    <span class="badge bg-{{ $statusColor }}">
                                        {{ $projectStatusNames[$project->status] ?? $project->status }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-outline-primary" aria-label="Lihat proyek {{ $project->project_code }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted text-center my-4">Belum ada proyek untuk ditampilkan.</p>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if ($isSuperAdmin)
            new Chart(document.getElementById('projectStatusChart'), {
                type: 'doughnut',
                data: {
                    labels: {{ Illuminate\Support\Js::from($projectStatusLabels) }},
                    datasets: [{
                        data: {{ Illuminate\Support\Js::from($projectStatusValues) }},
                        backgroundColor: ['#6c757d', '#ffc107', '#28a745', '#fd7e14', '#17a2b8', '#dc3545']
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: 'bottom' } }
                }
            });

            new Chart(document.getElementById('projectPerCompanyChart'), {
                type: 'bar',
                data: {
                    labels: {{ Illuminate\Support\Js::from($companyProjectLabels) }},
                    datasets: [{
                        label: 'Jumlah Proyek',
                        data: {{ Illuminate\Support\Js::from($companyProjectCounts) }},
                        backgroundColor: '#0084d6'
                    }]
                },
                options: {
                    responsive: true,
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
                    plugins: { legend: { display: false } }
                }
            });
        @else
            new Chart(document.getElementById('companyProgressChart'), {
                type: 'bar',
                data: {
                    labels: {{ Illuminate\Support\Js::from($projectProgressLabels) }},
                    datasets: [{
                        label: 'Progres (%)',
                        data: {{ Illuminate\Support\Js::from($projectProgressValues) }},
                        backgroundColor: '#0084d6'
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    scales: { x: { beginAtZero: true, max: 100 } },
                    plugins: { legend: { display: false } }
                }
            });
        @endif
    });
</script>
@endpush
