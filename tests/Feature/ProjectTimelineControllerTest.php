<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Project;
use App\Models\ProjectTimeline;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProjectTimelineControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_modal_timeline_submission_returns_redirect_and_preserves_success_message(): void
    {
        $company = $this->createCompany('PT-TIMELINE-MODAL');
        $admin = $this->createUserWithRole('admin_pt', $company);
        $project = $this->createProject($company, $admin);

        $this->actingAs($admin)
            ->withHeaders(['Accept' => 'application/json', 'X-Modal-Form' => '1'])
            ->post(route('projects.timelines.store', $project), $this->timelineAttributes())
            ->assertOk()
            ->assertJsonPath('redirect', route('projects.timelines.index', $project));

        $this->assertDatabaseHas('project_timelines', [
            'project_id' => $project->id,
            'activity_name' => 'Pekerjaan pondasi',
        ]);
        $this->get(route('projects.timelines.index', $project))
            ->assertOk()
            ->assertSee('Aktivitas timeline berhasil ditambahkan.');
    }

    public function test_modal_timeline_validation_returns_errors_without_saving(): void
    {
        $company = $this->createCompany('PT-TIMELINE-MODAL-INVALID');
        $admin = $this->createUserWithRole('admin_pt', $company);
        $project = $this->createProject($company, $admin);

        $this->actingAs($admin)
            ->withHeaders(['Accept' => 'application/json', 'X-Modal-Form' => '1'])
            ->post(route('projects.timelines.store', $project), $this->timelineAttributes([
                'end_date' => '2026-02-01',
            ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['end_date']);

        $this->assertDatabaseCount('project_timelines', 0);
    }

    public function test_admin_pt_can_render_timeline_create_form(): void
    {
        $company = $this->createCompany('PT-TIMELINE-010');
        $admin = $this->createUserWithRole('admin_pt', $company);
        $project = $this->createProject($company, $admin);

        $this->actingAs($admin)
            ->get(route('projects.timelines.create', $project))
            ->assertOk()
            ->assertSee('Tambah Aktivitas Timeline')
            ->assertSee('activity_name', false);
    }

    public function test_admin_pt_can_render_timeline_edit_form(): void
    {
        $company = $this->createCompany('PT-TIMELINE-011');
        $admin = $this->createUserWithRole('admin_pt', $company);
        $project = $this->createProject($company, $admin);
        $timeline = $this->createTimeline($project);

        $this->actingAs($admin)
            ->get(route('projects.timelines.edit', [$project, $timeline]))
            ->assertOk()
            ->assertSee('Edit Aktivitas Timeline')
            ->assertSee($timeline->activity_name);
    }

    public function test_admin_pt_can_create_a_timeline_activity(): void
    {
        $company = $this->createCompany('PT-TIMELINE-001');
        $admin = $this->createUserWithRole('admin_pt', $company);
        $project = $this->createProject($company, $admin);

        $this->actingAs($admin)
            ->post(route('projects.timelines.store', $project), $this->timelineAttributes())
            ->assertRedirect(route('projects.timelines.index', $project));

        $timeline = ProjectTimeline::query()->firstOrFail();
        $this->assertModelExists($timeline);
        $this->assertSame('2026-03-01', $timeline->start_date->toDateString());
        $this->assertSame('2026-04-15', $timeline->end_date->toDateString());
        $this->assertDatabaseHas('project_timelines', [
            'project_id' => $project->id,
            'activity_name' => 'Pekerjaan pondasi',
            'status' => 'belum_dimulai',
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'activity' => 'Timeline proyek dibuat',
            'description' => "Aktivitas timeline #{$timeline->id} pada proyek #{$project->id} ditambahkan.",
        ]);
    }

    public function test_admin_pt_can_update_a_timeline_activity(): void
    {
        $company = $this->createCompany('PT-TIMELINE-002');
        $admin = $this->createUserWithRole('admin_pt', $company);
        $project = $this->createProject($company, $admin);
        $timeline = $this->createTimeline($project);

        $this->actingAs($admin)
            ->put(route('projects.timelines.update', [$project, $timeline]), $this->timelineAttributes([
                'activity_name' => 'Pekerjaan pondasi diperbarui',
                'status' => 'berjalan',
            ]))
            ->assertRedirect(route('projects.timelines.index', $project));

        $this->assertDatabaseHas('project_timelines', [
            'id' => $timeline->id,
            'activity_name' => 'Pekerjaan pondasi diperbarui',
            'status' => 'berjalan',
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'activity' => 'Timeline proyek diperbarui',
            'description' => "Aktivitas timeline #{$timeline->id} pada proyek #{$project->id} diperbarui.",
        ]);
    }

    public function test_admin_pt_can_delete_a_timeline_activity(): void
    {
        $company = $this->createCompany('PT-TIMELINE-003');
        $admin = $this->createUserWithRole('admin_pt', $company);
        $project = $this->createProject($company, $admin);
        $timeline = $this->createTimeline($project);

        $this->actingAs($admin)
            ->delete(route('projects.timelines.destroy', [$project, $timeline]))
            ->assertRedirect(route('projects.timelines.index', $project));

        $this->assertModelMissing($timeline);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'activity' => 'Timeline proyek dihapus',
            'description' => "Aktivitas timeline #{$timeline->id} pada proyek #{$project->id} dihapus.",
        ]);
    }

    public function test_staff_can_view_timeline_but_cannot_manage_activities(): void
    {
        $company = $this->createCompany('PT-TIMELINE-004');
        $staff = $this->createUserWithRole('staff_pt', $company);
        $project = $this->createProject($company, $staff);
        $timeline = $this->createTimeline($project);

        $this->actingAs($staff)
            ->get(route('projects.timelines.index', $project))
            ->assertOk()
            ->assertSee($timeline->activity_name);

        $this->get(route('projects.timelines.create', $project))
            ->assertForbidden();

        $this->post(route('projects.timelines.store', $project), $this->timelineAttributes())
            ->assertForbidden();

        $this->assertDatabaseCount('project_timelines', 1);
    }

    public function test_user_from_another_company_cannot_view_project_timeline(): void
    {
        $company = $this->createCompany('PT-TIMELINE-005');
        $otherCompany = $this->createCompany('PT-TIMELINE-006');
        $owner = $this->createUserWithRole('admin_pt', $company);
        $otherAdmin = $this->createUserWithRole('admin_pt', $otherCompany);
        $project = $this->createProject($company, $owner);

        $this->actingAs($otherAdmin)
            ->get(route('projects.timelines.index', $project))
            ->assertNotFound();
    }

    public function test_timeline_end_date_cannot_precede_start_date_and_status_must_be_valid(): void
    {
        $company = $this->createCompany('PT-TIMELINE-007');
        $admin = $this->createUserWithRole('admin_pt', $company);
        $project = $this->createProject($company, $admin);

        $this->actingAs($admin)
            ->from(route('projects.timelines.create', $project))
            ->post(route('projects.timelines.store', $project), $this->timelineAttributes([
                'start_date' => '2026-04-15',
                'end_date' => '2026-04-14',
                'status' => 'not-a-status',
            ]))
            ->assertRedirect(route('projects.timelines.create', $project))
            ->assertSessionHasErrors([
                'end_date' => 'Tanggal selesai aktivitas tidak boleh sebelum tanggal mulai.',
                'status' => 'Status aktivitas timeline tidak valid.',
            ]);

        $this->assertDatabaseCount('project_timelines', 0);
    }

    public function test_timeline_nested_binding_rejects_an_activity_from_another_project(): void
    {
        $company = $this->createCompany('PT-TIMELINE-008');
        $admin = $this->createUserWithRole('admin_pt', $company);
        $project = $this->createProject($company, $admin, 'PRJ-TIMELINE-OWNER');
        $otherProject = $this->createProject($company, $admin, 'PRJ-TIMELINE-OTHER');
        $timeline = $this->createTimeline($project);

        $this->actingAs($admin)
            ->get(route('projects.timelines.edit', [$otherProject, $timeline]))
            ->assertNotFound();
    }

    public function test_project_detail_links_to_timeline_for_authorized_users(): void
    {
        $company = $this->createCompany('PT-TIMELINE-009');
        $staff = $this->createUserWithRole('staff_pt', $company);
        $project = $this->createProject($company, $staff);

        $this->actingAs($staff)
            ->get(route('projects.show', $project))
            ->assertOk()
            ->assertSee(route('projects.timelines.index', $project));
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

    private function createUserWithRole(string $roleName, ?Company $company = null): User
    {
        $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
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
            'project_name' => 'Proyek Timeline',
            'project_location' => 'Jakarta',
            'contract_number' => 'KONTRAK-'.$company->company_code,
            'contract_value' => 1000000,
            'start_date' => '2026-03-01',
            'end_date' => '2026-09-01',
            'description' => 'Pembangunan gedung.',
            'status' => 'persiapan',
            'progress_percentage' => 20,
            'created_by' => $creator->id,
        ]);
    }

    private function createTimeline(Project $project): ProjectTimeline
    {
        return ProjectTimeline::create(array_merge(
            ['project_id' => $project->id],
            $this->timelineAttributes(),
        ));
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function timelineAttributes(array $overrides = []): array
    {
        return array_merge([
            'activity_name' => 'Pekerjaan pondasi',
            'start_date' => '2026-03-01',
            'end_date' => '2026-04-15',
            'status' => 'belum_dimulai',
            'description' => 'Pekerjaan pondasi bangunan.',
        ], $overrides);
    }
}
