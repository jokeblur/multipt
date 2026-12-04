<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Project;
use App\Models\ProjectProgress;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ReportControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_filter_approved_reports_by_company_and_date(): void
    {
        $company = $this->createCompany('PT-REPORT-001');
        $otherCompany = $this->createCompany('PT-REPORT-002');
        $reporter = User::factory()->create(['company_id' => $company->id]);
        $superAdmin = $this->createUserWithRole('super_admin', ['view_reports']);
        $project = $this->createProject($company, $reporter, 'PRJ-REPORT-001');
        $otherProject = $this->createProject($otherCompany, $reporter, 'PRJ-REPORT-002');
        $this->createProgress($project, $reporter, $superAdmin, '2026-04-10', 45, 'Laporan yang sesuai.');
        $this->createProgress($project, $reporter, $superAdmin, '2026-05-10', 55, 'Di luar rentang tanggal.');
        $this->createProgress($otherProject, $reporter, $superAdmin, '2026-04-15', 65, 'Perusahaan lain.');
        $this->createProgress($project, $reporter, $superAdmin, '2026-04-12', 50, 'Belum disetujui.', 'pending');

        $this->actingAs($superAdmin)
            ->get(route('reports.index', [
                'company_id' => $company->id,
                'start_date' => '2026-04-01',
                'end_date' => '2026-04-30',
            ]))
            ->assertOk()
            ->assertSee('Laporan yang sesuai.')
            ->assertDontSee('Di luar rentang tanggal.')
            ->assertDontSee('Perusahaan lain.')
            ->assertDontSee('Belum disetujui.')
            ->assertSee('1 laporan');
    }

    public function test_report_view_escapes_user_supplied_descriptions(): void
    {
        $company = $this->createCompany('PT-REPORT-004');
        $reporter = User::factory()->create(['company_id' => $company->id]);
        $superAdmin = $this->createUserWithRole('super_admin', ['view_reports']);
        $project = $this->createProject($company, $reporter, 'PRJ-REPORT-004');
        $this->createProgress(
            $project,
            $reporter,
            $superAdmin,
            '2026-04-10',
            45,
            '<script>alert("xss")</script>',
        );

        $this->actingAs($superAdmin)
            ->get(route('reports.index'))
            ->assertOk()
            ->assertDontSee('<script>alert("xss")</script>', false)
            ->assertSee('&lt;script&gt;', false);
    }

    public function test_super_admin_can_export_filtered_reports_as_formula_safe_csv(): void
    {
        $company = $this->createCompany('PT-REPORT-003');
        $reporter = User::factory()->create(['company_id' => $company->id]);
        $superAdmin = $this->createUserWithRole('super_admin', ['view_reports']);
        $project = $this->createProject($company, $reporter, 'PRJ-REPORT-003');
        $otherCompany = $this->createCompany('PT-REPORT-005');
        $otherProject = $this->createProject($otherCompany, $reporter, 'PRJ-REPORT-005');
        $this->createProgress(
            $project,
            $reporter,
            $superAdmin,
            '2026-04-10',
            45,
            '=HYPERLINK("https://example.test","open")',
        );
        $this->createProgress(
            $otherProject,
            $reporter,
            $superAdmin,
            '2026-04-10',
            55,
            'Perusahaan yang tidak diminta.',
        );

        $filename = 'laporan-progres-'.now()->format('Ymd-His').'.csv';

        $response = $this->actingAs($superAdmin)
            ->get(route('reports.export', [
                'company_id' => $company->id,
                'start_date' => '2026-04-01',
                'end_date' => '2026-04-30',
            ]));

        $response->assertOk()
            ->assertDownload($filename)
            ->assertStreamed();

        $csv = $response->streamedContent();
        $rows = array_values(array_filter(explode("\n", trim($csv))));
        $this->assertSame([
            'Tanggal',
            'Perusahaan',
            'Kode Proyek',
            'Proyek',
            'Progres',
            'Deskripsi',
            'Dilaporkan Oleh',
            'Disetujui Oleh',
            'Tanggal Persetujuan',
        ], str_getcsv($rows[0]));
        $this->assertStringContainsString("'=HYPERLINK", $rows[1]);
        $this->assertStringNotContainsString('Perusahaan yang tidak diminta.', $csv);
    }

    public function test_report_filters_reject_an_end_date_before_the_start_date(): void
    {
        $superAdmin = $this->createUserWithRole('super_admin', ['view_reports']);

        $this->actingAs($superAdmin)
            ->from(route('reports.index'))
            ->get(route('reports.index', [
                'start_date' => '2026-04-30',
                'end_date' => '2026-04-01',
            ]))
            ->assertRedirect(route('reports.index'))
            ->assertSessionHasErrors([
                'end_date' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
            ]);
    }

    public function test_user_without_report_permission_is_forbidden_from_reports(): void
    {
        $admin = $this->createUserWithRole('admin_pt', []);

        $this->actingAs($admin)
            ->get(route('reports.index'))
            ->assertForbidden();

        $this->get(route('reports.export'))
            ->assertForbidden();
    }

    private function createCompany(string $code): Company
    {
        return Company::create([
            'company_code' => $code,
            'company_name' => "Perusahaan {$code}",
            'email' => strtolower($code).'@example.test',
            'status' => 'active',
        ]);
    }

    /**
     * @param  list<string>  $permissions
     */
    private function createUserWithRole(string $roleName, array $permissions): User
    {
        $permissionModels = collect($permissions)
            ->map(fn (string $permission): Permission => Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]))
            ->all();
        $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        $role->syncPermissions($permissionModels);

        $user = User::factory()->create([
            'username' => strtolower($roleName).'-'.fake()->unique()->numerify('####'),
        ]);
        $user->assignRole($role);

        return $user;
    }

    private function createProject(Company $company, User $creator, string $projectCode): Project
    {
        return Project::create([
            'company_id' => $company->id,
            'project_code' => $projectCode,
            'project_name' => "Proyek {$projectCode}",
            'project_location' => 'Jakarta',
            'contract_number' => "KONTRAK-{$projectCode}",
            'contract_value' => 1000000,
            'start_date' => '2026-03-01',
            'end_date' => '2026-09-01',
            'description' => 'Pembangunan gedung.',
            'status' => 'berjalan',
            'progress_percentage' => 20,
            'created_by' => $creator->id,
        ]);
    }

    private function createProgress(
        Project $project,
        User $reporter,
        User $approver,
        string $reportDate,
        int $progressPercentage,
        string $description,
        string $approvalStatus = 'approved',
    ): ProjectProgress {
        return ProjectProgress::create([
            'project_id' => $project->id,
            'progress_percentage' => $progressPercentage,
            'report_date' => $reportDate,
            'description' => $description,
            'created_by' => $reporter->id,
            'approval_status' => $approvalStatus,
            'approved_by' => $approvalStatus === 'approved' ? $approver->id : null,
            'approved_at' => $approvalStatus === 'approved' ? now() : null,
        ]);
    }
}
