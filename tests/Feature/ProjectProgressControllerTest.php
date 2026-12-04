<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Project;
use App\Models\ProjectDocument;
use App\Models\ProjectProgress;
use App\Models\User;
use App\Notifications\ProgressReportApproved;
use App\Notifications\ProgressReportSubmitted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProjectProgressControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_invalid_progress_report_reopens_form_with_old_input(): void
    {
        $company = $this->createCompany('PT-PROGRESS-MODAL');
        $admin = $this->createUserWithRole('admin_pt', $company, [
            'upload_progress_report',
            'view_progress_history',
        ]);
        $project = $this->createProject($company, $admin);

        $this->actingAs($admin)
            ->followingRedirects()
            ->from(route('projects.progress.index', $project))
            ->post(route('projects.progress.store', $project), [
                'progress_percentage' => 101,
                'report_date' => now()->toDateString(),
                'description' => 'Laporan baru',
            ])
            ->assertOk()
            ->assertSee('data-modal-inline="progressReportCard"', false)
            ->assertSee('data-modal-reopen', false)
            ->assertSee('Laporan baru');

        $this->assertDatabaseCount('project_progress', 0);
    }

    public function test_admin_pt_can_submit_a_progress_report_and_notify_super_admin_with_private_evidence_for_approval(): void
    {
        Storage::fake('local');
        $company = $this->createCompany('PT-PROGRESS-001');
        $admin = $this->createUserWithRole('admin_pt', $company, [
            'upload_progress_report',
            'view_progress_history',
        ]);
        $superAdmin = $this->createUserWithRole('super_admin', null, ['view_all_progress']);
        $project = $this->createProject($company, $admin);
        $evidence = UploadedFile::fake()->create('lapangan.jpg', 10, 'image/jpeg');

        $this->actingAs($admin)
            ->post(route('projects.progress.store', $project), [
                'progress_percentage' => 45,
                'report_date' => now()->toDateString(),
                'description' => 'Pekerjaan pondasi selesai.',
                'evidence_file' => $evidence,
            ])
            ->assertRedirect(route('projects.progress.index', $project));

        $report = ProjectProgress::query()->firstOrFail();
        $this->assertModelExists($report);
        $this->assertSame('pending', $report->approval_status);
        $this->assertSame($admin->id, $report->created_by);
        $this->assertNull($report->approved_by);
        Storage::disk('local')->assertExists($report->evidence_file);
        $this->assertSame(20, (int) $project->fresh()->progress_percentage);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'activity' => 'Laporan progres dikirim',
            'description' => "Laporan progres #{$report->id} pada proyek #{$project->id} dikirim untuk persetujuan.",
        ]);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $superAdmin->id,
            'notifiable_type' => User::class,
            'type' => ProgressReportSubmitted::class,
        ]);
    }

    public function test_admin_pt_can_submit_a_progress_report_without_evidence(): void
    {
        $company = $this->createCompany('PT-PROGRESS-012');
        $admin = $this->createUserWithRole('admin_pt', $company, ['upload_progress_report']);
        $project = $this->createProject($company, $admin);

        $this->actingAs($admin)
            ->post(route('projects.progress.store', $project), [
                'progress_percentage' => 45,
                'report_date' => now()->toDateString(),
            ])
            ->assertRedirect(route('projects.progress.index', $project));

        $report = ProjectProgress::query()->firstOrFail();
        $this->assertSame('pending', $report->approval_status);
        $this->assertNull($report->evidence_file);
        $this->assertSame(20, (int) $project->fresh()->progress_percentage);
    }

    public function test_super_admin_can_approve_a_report_and_update_project_progress(): void
    {
        $company = $this->createCompany('PT-PROGRESS-002');
        $admin = $this->createUserWithRole('admin_pt', $company, ['upload_progress_report']);
        $superAdmin = $this->createUserWithRole('super_admin', null, [
            'approve_progress',
            'view_all_progress',
        ]);
        $project = $this->createProject($company, $admin);
        $report = $this->createProgress($project, $admin, now()->toDateString(), 55);

        $this->actingAs($superAdmin)
            ->post(route('projects.progress.approve', [$project, $report]))
            ->assertRedirect(route('projects.progress.index', $project));

        $report->refresh();
        $this->assertSame('approved', $report->approval_status);
        $this->assertSame($superAdmin->id, $report->approved_by);
        $this->assertNotNull($report->approved_at);
        $this->assertSame(55, (int) $project->fresh()->progress_percentage);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $superAdmin->id,
            'activity' => 'Laporan progres disetujui',
            'description' => "Laporan progres #{$report->id} pada proyek #{$project->id} disetujui.",
        ]);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $admin->id,
            'notifiable_type' => User::class,
            'type' => ProgressReportApproved::class,
        ]);
    }

    public function test_approving_an_older_report_does_not_replace_newer_approved_progress(): void
    {
        $company = $this->createCompany('PT-PROGRESS-003');
        $admin = $this->createUserWithRole('admin_pt', $company, ['upload_progress_report']);
        $superAdmin = $this->createUserWithRole('super_admin', null, [
            'approve_progress',
            'view_all_progress',
        ]);
        $project = $this->createProject($company, $admin);
        $this->createProgress(
            $project,
            $admin,
            now()->toDateString(),
            70,
            approvalStatus: 'approved',
            approver: $superAdmin,
        );
        $olderReport = $this->createProgress(
            $project,
            $admin,
            now()->subDay()->toDateString(),
            50,
        );

        $this->actingAs($superAdmin)
            ->post(route('projects.progress.approve', [$project, $olderReport]))
            ->assertRedirect(route('projects.progress.index', $project));

        $this->assertSame(70, (int) $project->fresh()->progress_percentage);
    }

    public function test_an_approved_report_cannot_be_approved_again(): void
    {
        $company = $this->createCompany('PT-PROGRESS-013');
        $admin = $this->createUserWithRole('admin_pt', $company, ['upload_progress_report']);
        $superAdmin = $this->createUserWithRole('super_admin', null, [
            'approve_progress',
            'view_all_progress',
        ]);
        $project = $this->createProject($company, $admin);
        $report = $this->createProgress(
            $project,
            $admin,
            now()->toDateString(),
            55,
            approvalStatus: 'approved',
            approver: $superAdmin,
        );

        $this->actingAs($superAdmin)
            ->post(route('projects.progress.approve', [$project, $report]))
            ->assertConflict();

        $this->assertSame($superAdmin->id, $report->fresh()->approved_by);
        $this->assertSame(20, (int) $project->fresh()->progress_percentage);
        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_staff_can_view_progress_history_but_cannot_submit_reports(): void
    {
        $company = $this->createCompany('PT-PROGRESS-004');
        $staff = $this->createUserWithRole('staff_pt', $company, ['view_progress_history']);
        $project = $this->createProject($company, $staff);
        $report = $this->createProgress($project, $staff, now()->toDateString(), 30);

        $this->actingAs($staff)
            ->get(route('projects.progress.index', $project))
            ->assertOk()
            ->assertSee($report->description);

        $this->post(route('projects.progress.store', $project), [
            'progress_percentage' => 45,
            'report_date' => now()->toDateString(),
        ])->assertForbidden();

        $this->assertDatabaseCount('project_progress', 1);
    }

    public function test_admin_pt_cannot_approve_a_progress_report(): void
    {
        $company = $this->createCompany('PT-PROGRESS-005');
        $admin = $this->createUserWithRole('admin_pt', $company, [
            'upload_progress_report',
            'view_progress_history',
        ]);
        $project = $this->createProject($company, $admin);
        $report = $this->createProgress($project, $admin, now()->toDateString(), 55);

        $this->actingAs($admin)
            ->post(route('projects.progress.approve', [$project, $report]))
            ->assertForbidden();

        $this->assertSame('pending', $report->fresh()->approval_status);
        $this->assertSame(20, (int) $project->fresh()->progress_percentage);
    }

    public function test_user_from_another_company_cannot_view_progress_history(): void
    {
        $company = $this->createCompany('PT-PROGRESS-006');
        $otherCompany = $this->createCompany('PT-PROGRESS-007');
        $owner = $this->createUserWithRole('admin_pt', $company, ['view_progress_history']);
        $otherAdmin = $this->createUserWithRole('admin_pt', $otherCompany, ['view_progress_history']);
        $project = $this->createProject($company, $owner);

        $this->actingAs($otherAdmin)
            ->get(route('projects.progress.index', $project))
            ->assertNotFound();
    }

    public function test_guest_is_redirected_from_progress_history(): void
    {
        $company = $this->createCompany('PT-PROGRESS-014');
        $creator = $this->createUserWithRole('admin_pt', $company, []);
        $project = $this->createProject($company, $creator);

        $this->get(route('projects.progress.index', $project))
            ->assertRedirect(route('login'));
    }

    public function test_invalid_progress_percentage_and_evidence_are_rejected(): void
    {
        Storage::fake('local');
        $company = $this->createCompany('PT-PROGRESS-008');
        $admin = $this->createUserWithRole('admin_pt', $company, ['upload_progress_report']);
        $project = $this->createProject($company, $admin);

        $this->actingAs($admin)
            ->from(route('projects.progress.index', $project))
            ->post(route('projects.progress.store', $project), [
                'progress_percentage' => 101,
                'report_date' => now()->addDay()->toDateString(),
                'evidence_file' => UploadedFile::fake()->create('payload.exe', 10, 'application/pdf'),
            ])
            ->assertRedirect(route('projects.progress.index', $project))
            ->assertSessionHasErrors([
                'progress_percentage' => 'Persentase progres harus antara 0 dan 100.',
                'report_date' => 'Tanggal laporan tidak boleh di masa depan.',
                'evidence_file' => 'Ekstensi bukti progres tidak diizinkan.',
            ]);

        $this->assertDatabaseCount('project_progress', 0);
        Storage::disk('local')->assertEmpty();
    }

    public function test_report_evidence_download_requires_access_to_its_project(): void
    {
        Storage::fake('local');
        $company = $this->createCompany('PT-PROGRESS-009');
        $admin = $this->createUserWithRole('admin_pt', $company, ['view_progress_history']);
        $project = $this->createProject($company, $admin);
        $report = $this->createProgress(
            $project,
            $admin,
            now()->toDateString(),
            30,
            evidenceFile: 'projects/1/progress/private-evidence.jpg',
        );
        Storage::disk('local')->put($report->evidence_file, 'private evidence');

        $this->actingAs($admin)
            ->get(route('projects.progress.evidence', [$project, $report]))
            ->assertDownload('bukti-progres.jpg');
    }

    public function test_user_from_another_company_cannot_download_progress_evidence(): void
    {
        Storage::fake('local');
        $company = $this->createCompany('PT-PROGRESS-015');
        $otherCompany = $this->createCompany('PT-PROGRESS-016');
        $owner = $this->createUserWithRole('admin_pt', $company, ['view_progress_history']);
        $otherAdmin = $this->createUserWithRole('admin_pt', $otherCompany, ['view_progress_history']);
        $project = $this->createProject($company, $owner);
        $report = $this->createProgress(
            $project,
            $owner,
            now()->toDateString(),
            30,
            evidenceFile: 'projects/1/progress/private-evidence.jpg',
        );
        Storage::disk('local')->put($report->evidence_file, 'private evidence');

        $this->actingAs($otherAdmin)
            ->get(route('projects.progress.evidence', [$project, $report]))
            ->assertNotFound();

        Storage::disk('local')->assertExists($report->evidence_file);
    }

    public function test_evidence_download_requires_the_report_to_belong_to_the_route_project(): void
    {
        Storage::fake('local');
        $company = $this->createCompany('PT-PROGRESS-018');
        $admin = $this->createUserWithRole('admin_pt', $company, ['view_progress_history']);
        $project = $this->createProject($company, $admin, 'PRJ-PROGRESS-EVIDENCE-OWNER');
        $otherProject = $this->createProject($company, $admin, 'PRJ-PROGRESS-EVIDENCE-OTHER');
        $report = $this->createProgress(
            $project,
            $admin,
            now()->toDateString(),
            30,
            evidenceFile: 'projects/1/progress/private-evidence.jpg',
        );
        Storage::disk('local')->put($report->evidence_file, 'private evidence');

        $this->actingAs($admin)
            ->get(route('projects.progress.evidence', [$otherProject, $report]))
            ->assertNotFound();

        Storage::disk('local')->assertExists($report->evidence_file);
    }

    public function test_approval_requires_the_report_to_belong_to_the_route_project(): void
    {
        $company = $this->createCompany('PT-PROGRESS-019');
        $admin = $this->createUserWithRole('admin_pt', $company, ['upload_progress_report']);
        $superAdmin = $this->createUserWithRole('super_admin', null, ['approve_progress']);
        $project = $this->createProject($company, $admin, 'PRJ-PROGRESS-APPROVAL-OWNER');
        $otherProject = $this->createProject($company, $admin, 'PRJ-PROGRESS-APPROVAL-OTHER');
        $report = $this->createProgress($project, $admin, now()->toDateString(), 30);

        $this->actingAs($superAdmin)
            ->post(route('projects.progress.approve', [$otherProject, $report]))
            ->assertNotFound();

        $this->assertSame('pending', $report->fresh()->approval_status);
    }

    public function test_deleting_project_removes_progress_evidence_file(): void
    {
        Storage::fake('local');
        $company = $this->createCompany('PT-PROGRESS-010');
        $superAdmin = $this->createUserWithRole('super_admin', null, []);
        $project = $this->createProject($company, $superAdmin);
        $report = $this->createProgress(
            $project,
            $superAdmin,
            now()->toDateString(),
            30,
            evidenceFile: 'projects/1/progress/project-evidence.jpg',
        );
        Storage::disk('local')->put($report->evidence_file, 'private evidence');

        $this->actingAs($superAdmin)
            ->delete(route('projects.destroy', $project))
            ->assertRedirect(route('projects.index'));

        Storage::disk('local')->assertMissing($report->evidence_file);
        $this->assertDatabaseCount('project_progress', 0);
    }

    public function test_deleting_company_removes_cascaded_progress_evidence_file(): void
    {
        Storage::fake('local');
        $company = $this->createCompany('PT-PROGRESS-011');
        $superAdmin = $this->createUserWithRole('super_admin', null, ['manage_companies']);
        $project = $this->createProject($company, $superAdmin);
        $report = $this->createProgress(
            $project,
            $superAdmin,
            now()->toDateString(),
            30,
            evidenceFile: 'projects/1/progress/company-evidence.jpg',
        );
        Storage::disk('local')->put($report->evidence_file, 'private evidence');

        $this->actingAs($superAdmin)
            ->delete(route('companies.destroy', $company))
            ->assertRedirect(route('companies.index'));

        Storage::disk('local')->assertMissing($report->evidence_file);
        $this->assertDatabaseCount('project_progress', 0);
    }

    public function test_deleting_user_removes_files_for_owned_and_authored_project_records(): void
    {
        Storage::fake('local');
        $company = $this->createCompany('PT-PROGRESS-017');
        $superAdmin = $this->createUserWithRole('super_admin', null, ['manage_users']);
        $deletedUser = $this->createUserWithRole('admin_pt', $company, ['upload_progress_report']);
        $otherUser = $this->createUserWithRole('staff_pt', $company, []);
        $projectOwnedByOtherUser = $this->createProject($company, $superAdmin, 'PRJ-PROGRESS-OTHER');
        $projectOwnedByDeletedUser = $this->createProject($company, $deletedUser, 'PRJ-PROGRESS-OWNED');
        $authoredDocument = ProjectDocument::create([
            'project_id' => $projectOwnedByOtherUser->id,
            'document_name' => 'Bukti dokumen',
            'document_type' => 'dokumen_pendukung',
            'document_file' => 'projects/private/authored-document.pdf',
            'uploaded_by' => $deletedUser->id,
        ]);
        $authoredReport = $this->createProgress(
            $projectOwnedByOtherUser,
            $deletedUser,
            now()->toDateString(),
            30,
            evidenceFile: 'projects/private/authored-progress.jpg',
        );
        $ownedDocument = ProjectDocument::create([
            'project_id' => $projectOwnedByDeletedUser->id,
            'document_name' => 'Bukti proyek',
            'document_type' => 'dokumen_pendukung',
            'document_file' => 'projects/private/owned-document.pdf',
            'uploaded_by' => $otherUser->id,
        ]);
        $ownedReport = $this->createProgress(
            $projectOwnedByDeletedUser,
            $otherUser,
            now()->toDateString(),
            40,
            evidenceFile: 'projects/private/owned-progress.jpg',
        );
        $filePaths = [
            $authoredDocument->document_file,
            $authoredReport->evidence_file,
            $ownedDocument->document_file,
            $ownedReport->evidence_file,
        ];

        foreach ($filePaths as $filePath) {
            Storage::disk('local')->put($filePath, 'private file contents');
        }

        $this->actingAs($superAdmin)
            ->delete(route('users.destroy', $deletedUser))
            ->assertRedirect(route('users.index'));

        Storage::disk('local')->assertMissing($filePaths);
        $this->assertDatabaseCount('project_documents', 0);
        $this->assertDatabaseCount('project_progress', 0);
        $this->assertModelExists($projectOwnedByOtherUser);
        $this->assertModelMissing($projectOwnedByDeletedUser);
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
    private function createUserWithRole(string $roleName, ?Company $company, array $permissions): User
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
            'company_id' => $company?->id,
            'username' => strtolower($roleName).'-'.fake()->unique()->numerify('####'),
        ]);
        $user->assignRole($role);

        return $user;
    }

    private function createProject(Company $company, User $creator, ?string $projectCode = null): Project
    {
        return Project::create([
            'company_id' => $company->id,
            'project_code' => $projectCode ?? 'PRJ-'.$company->company_code,
            'project_name' => 'Proyek Progres',
            'project_location' => 'Jakarta',
            'contract_number' => 'KONTRAK-'.$company->company_code,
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
        string $reportDate,
        int $progressPercentage,
        ?string $evidenceFile = null,
        string $approvalStatus = 'pending',
        ?User $approver = null,
    ): ProjectProgress {
        return ProjectProgress::create([
            'project_id' => $project->id,
            'progress_percentage' => $progressPercentage,
            'report_date' => $reportDate,
            'description' => 'Laporan progres.',
            'evidence_file' => $evidenceFile,
            'created_by' => $reporter->id,
            'approval_status' => $approvalStatus,
            'approved_by' => $approver?->id,
            'approved_at' => $approver === null ? null : now(),
        ]);
    }
}
