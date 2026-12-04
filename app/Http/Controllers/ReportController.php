<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\ProjectProgress;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $reportsQuery = $this->filteredReports($request);
        $reportCount = (clone $reportsQuery)->count();
        $projectCount = (clone $reportsQuery)->distinct('project_id')->count('project_id');
        $averageProgress = round((float) ((clone $reportsQuery)->avg('progress_percentage') ?? 0), 1);
        $reports = $reportsQuery->paginate(20)->withQueryString();
        $companies = Company::query()->orderBy('company_name')->get(['id', 'company_name']);

        return view('reports.index', compact(
            'reports',
            'companies',
            'reportCount',
            'projectCount',
            'averageProgress',
        ));
    }

    public function export(Request $request): StreamedResponse
    {
        $reports = $this->filteredReports($request);
        $filename = 'laporan-progres-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($reports): void {
            $stream = fopen('php://output', 'wb');

            if ($stream === false) {
                throw new RuntimeException('File ekspor laporan progres gagal dibuka.');
            }

            try {
                $this->writeCsvRow($stream, [
                    'Tanggal',
                    'Perusahaan',
                    'Kode Proyek',
                    'Proyek',
                    'Progres',
                    'Deskripsi',
                    'Dilaporkan Oleh',
                    'Disetujui Oleh',
                    'Tanggal Persetujuan',
                ]);

                foreach ($reports->lazy(500) as $report) {
                    $this->writeCsvRow($stream, [
                        $report->report_date->format('Y-m-d'),
                        $this->spreadsheetSafe($report->project->company?->company_name ?? 'Belum ditunjuk'),
                        $this->spreadsheetSafe($report->project->project_code),
                        $this->spreadsheetSafe($report->project->project_name),
                        $report->progress_percentage,
                        $this->spreadsheetSafe($report->description ?? ''),
                        $this->spreadsheetSafe($report->reporter->name),
                        $this->spreadsheetSafe($report->approver->name),
                        $report->approved_at?->format('Y-m-d H:i:s') ?? '',
                    ]);
                }
            } finally {
                fclose($stream);
            }
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * @return Builder<ProjectProgress>
     */
    private function filteredReports(Request $request): Builder
    {
        $filters = $request->validate([
            'company_id' => ['nullable', 'integer', 'exists:companies,id'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ], [
            'end_date.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        $query = ProjectProgress::query()
            ->where('approval_status', ProjectProgress::APPROVAL_APPROVED)
            ->with(['project.company', 'reporter', 'approver'])
            ->orderByDesc('report_date')
            ->orderByDesc('id');

        if (isset($filters['company_id'])) {
            $query->whereHas(
                'project',
                fn (Builder $projectQuery): Builder => $projectQuery->where('company_id', $filters['company_id']),
            );
        }

        if (isset($filters['start_date'])) {
            $query->whereDate('report_date', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->whereDate('report_date', '<=', $filters['end_date']);
        }

        return $query;
    }

    /**
     * @param  resource  $stream
     * @param  list<string|int>  $row
     */
    private function writeCsvRow(mixed $stream, array $row): void
    {
        if (fputcsv($stream, $row, ',', '"', '') === false) {
            throw new RuntimeException('Baris ekspor laporan progres gagal ditulis.');
        }
    }

    private function spreadsheetSafe(string $value): string
    {
        if (preg_match('/^[\x00-\x20]*[=+\-@]/', $value) === 1) {
            return "'".$value;
        }

        return $value;
    }
}
