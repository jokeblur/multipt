<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Project;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();
        $isSuperAdmin = $user->hasRole('super_admin');
        $canViewProjects = $isSuperAdmin
            || ($user->company_id !== null && $user->hasAnyRole(['admin_pt', 'staff_pt']));
        $projectQuery = Project::query();

        if (! $isSuperAdmin) {
            if ($canViewProjects) {
                $projectQuery->where('company_id', $user->company_id);
            } else {
                $projectQuery->whereRaw('1 = 0');
            }
        }

        $projectStatusNames = [
            'draft' => 'Draft',
            'persiapan' => 'Persiapan',
            'berjalan' => 'Berjalan',
            'tertunda' => 'Tertunda',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];

        $projectStatusCounts = (clone $projectQuery)
            ->select('status')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalProjects = (int) $projectStatusCounts->sum();
        $totalContractValue = (float) (clone $projectQuery)->sum('contract_value');
        $runningProjects = (int) $projectStatusCounts->get('berjalan', 0);
        $preparatoryProjects = (int) $projectStatusCounts->get('persiapan', 0);
        $pausedProjects = (int) $projectStatusCounts->get('tertunda', 0);
        $totalCompanies = $isSuperAdmin ? Company::query()->count() : null;

        $companyProjectStats = $isSuperAdmin
            ? Company::query()
                ->withCount('projects')
                ->orderByDesc('projects_count')
                ->orderBy('company_name')
                ->limit(10)
                ->get()
            : collect();

        $latestProjects = (clone $projectQuery)
            ->with('company')
            ->latest()
            ->limit(5)
            ->get();

        $progressProjects = $isSuperAdmin
            ? collect()
            : (clone $projectQuery)
                ->latest()
                ->limit(10)
                ->get(['id', 'project_name', 'progress_percentage']);

        $projectStatusLabels = array_values($projectStatusNames);
        $projectStatusValues = array_map(
            fn (string $status): int => (int) $projectStatusCounts->get($status, 0),
            array_keys($projectStatusNames),
        );
        $companyProjectLabels = $companyProjectStats
            ->pluck('company_name')
            ->all();
        $companyProjectCounts = $companyProjectStats
            ->pluck('projects_count')
            ->map(fn (int|string $count): int => (int) $count)
            ->all();
        $projectProgressLabels = $progressProjects
            ->pluck('project_name')
            ->all();
        $projectProgressValues = $progressProjects
            ->pluck('progress_percentage')
            ->map(fn (int|string $progress): int => (int) $progress)
            ->all();
        $companyName = $isSuperAdmin ? null : $user->company?->company_name;

        return view('dashboard', compact(
            'companyName',
            'companyProjectCounts',
            'companyProjectLabels',
            'canViewProjects',
            'isSuperAdmin',
            'latestProjects',
            'pausedProjects',
            'preparatoryProjects',
            'projectProgressLabels',
            'projectProgressValues',
            'projectStatusLabels',
            'projectStatusNames',
            'projectStatusValues',
            'runningProjects',
            'totalCompanies',
            'totalContractValue',
            'totalProjects',
        ));
    }
}
