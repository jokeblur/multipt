<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Project;
use App\Models\ProjectApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProjectApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_and_staff_can_submit_one_private_proposal_per_company(): void
    {
        Storage::fake('local');
        $superAdmin = $this->user('super_admin');
        $project = $this->project($superAdmin);
        $firstCompany = $this->company('PT-ONE');
        $secondCompany = $this->company('PT-TWO');
        $admin = $this->user('admin_pt', $firstCompany);
        $staff = $this->user('staff_pt', $secondCompany);

        $this->actingAs($admin)
            ->get(route('project-applications.index'))
            ->assertOk()
            ->assertSee('Proyek Terbuka')
            ->assertDontSee('Nomor Kontrak Rahasia')
            ->assertSee('data-modal-form', false);

        $this->get(route('project-applications.create', $project))
            ->assertOk()
            ->assertSee('data-modal-source-form', false)
            ->assertSee('name="proposal"', false)
            ->assertSee('maksimal 2 MB')
            ->assertDontSee('Nomor Kontrak Rahasia');

        $this->withHeaders(['Accept' => 'application/json', 'X-Modal-Form' => '1'])
            ->post(route('project-applications.store', $project), [
                'proposal' => UploadedFile::fake()->create('proposal.pdf', 2048, 'application/pdf'),
                'company_id' => $secondCompany->id,
            ])
            ->assertOk()
            ->assertJsonPath('redirect', route('project-applications.index'));

        $this->actingAs($staff)
            ->post(route('project-applications.store', $project), [
                'proposal' => UploadedFile::fake()->create('proposal.doc', 100, 'application/msword'),
            ])
            ->assertOk();

        $this->assertDatabaseCount('project_applications', 2);
        $this->assertDatabaseHas('project_applications', [
            'project_id' => $project->id,
            'company_id' => $firstCompany->id,
            'submitted_by' => $admin->id,
        ]);
        foreach (ProjectApplication::query()->get() as $application) {
            Storage::disk('local')->assertExists($application->proposal_path);
        }
        $this->assertNull($project->fresh()->company_id);
    }

    public function test_duplicate_company_application_is_rejected_without_storing_another_file(): void
    {
        Storage::fake('local');
        $project = $this->project($this->user('super_admin'));
        $company = $this->company('PT-DUP');
        $admin = $this->user('admin_pt', $company);
        $staff = $this->user('staff_pt', $company);
        $file = UploadedFile::fake()->create('proposal.pdf', 20, 'application/pdf');

        $this->actingAs($admin)
            ->post(route('project-applications.store', $project), ['proposal' => $file])
            ->assertRedirect(route('project-applications.index'));

        $this->actingAs($staff)
            ->from(route('project-applications.index'))
            ->post(route('project-applications.store', $project), [
                'proposal' => UploadedFile::fake()->create('again.pdf', 20, 'application/pdf'),
            ])
            ->assertSessionHasErrors(['proposal' => 'PT Anda sudah mengajukan proyek ini.']);

        $this->assertDatabaseCount('project_applications', 1);
        $this->assertCount(1, Storage::disk('local')->allFiles("projects/{$project->id}/proposals"));
    }

    public function test_invalid_proposal_and_unpublished_project_are_rejected(): void
    {
        Storage::fake('local');
        $superAdmin = $this->user('super_admin');
        $project = $this->project($superAdmin);
        $privateProject = $this->project($superAdmin, ['is_public' => false]);
        $admin = $this->user('admin_pt', $this->company('PT-INVALID'));

        $this->actingAs($admin)
            ->from(route('project-applications.create', $project))
            ->post(route('project-applications.store', $project), [
                'proposal' => UploadedFile::fake()->create('proposal.exe', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors(['proposal' => 'Ekstensi proposal harus PDF, DOC, atau DOCX.']);

        $this->post(route('project-applications.store', $project), [
            'proposal' => UploadedFile::fake()->create('large.pdf', 2049, 'application/pdf'),
        ])->assertSessionHasErrors(['proposal' => 'Ukuran proposal maksimal 2 MB.']);

        $file = UploadedFile::fake()->create('upload.pdf', 1, 'application/pdf');
        $this->post(route('project-applications.store', $project), [
            'proposal' => new UploadedFile($file->getPathname(), 'upload.pdf', 'application/pdf', UPLOAD_ERR_INI_SIZE, true),
        ])->assertSessionHasErrors(['proposal' => 'Proposal gagal diunggah. Ukuran maksimal 2 MB.']);

        $this->post(route('project-applications.store', $privateProject), [
            'proposal' => UploadedFile::fake()->create('proposal.pdf', 20, 'application/pdf'),
        ])->assertNotFound();

        $this->assertDatabaseCount('project_applications', 0);
        Storage::disk('local')->assertEmpty();
    }

    public function test_super_admin_selects_one_applicant_and_closes_the_project_to_further_applications(): void
    {
        Storage::fake('local');
        $superAdmin = $this->user('super_admin');
        $project = $this->project($superAdmin);
        $firstCompany = $this->company('PT-CHOSEN');
        $secondCompany = $this->company('PT-OTHER');
        $first = $this->application($project, $firstCompany);
        $second = $this->application($project, $secondCompany);
        $staff = $this->user('staff_pt', $secondCompany);

        $this->actingAs($staff)
            ->post(route('project-applications.select', [$project, $first]))
            ->assertForbidden();

        $this->actingAs($superAdmin)
            ->get(route('projects.show', $project))
            ->assertOk()
            ->assertSee('PT-CHOSEN')
            ->assertSee('Tunjuk PT');

        $this->post(route('project-applications.select', [$project, $first]))
            ->assertRedirect(route('projects.show', $project));
        $this->assertSame($firstCompany->id, $project->fresh()->company_id);

        $this->from(route('projects.show', $project))
            ->post(route('project-applications.select', [$project, $second]))
            ->assertSessionHasErrors(['selection']);
        $this->assertSame($firstCompany->id, $project->fresh()->company_id);

        $this->actingAs($staff)
            ->post(route('project-applications.store', $project), [
                'proposal' => UploadedFile::fake()->create('late.pdf', 20, 'application/pdf'),
            ])->assertSessionHasErrors(['proposal' => 'Pengajuan proyek ini sudah ditutup.']);
        $this->get(route('project-applications.index'))
            ->assertOk()
            ->assertSee('Tidak terpilih')
            ->assertDontSee('Ajukan Proposal');

        auth()->logout();
        $this->get(route('home'))->assertSee('Pengajuan ditutup');
    }

    public function test_only_own_company_and_super_admin_can_download_a_proposal(): void
    {
        Storage::fake('local');
        $superAdmin = $this->user('super_admin');
        $project = $this->project($superAdmin);
        $company = $this->company('PT-OWNER');
        $other = $this->company('PT-FOREIGN');
        $application = $this->application($project, $company);
        $staff = $this->user('staff_pt', $company);
        $outsider = $this->user('admin_pt', $other);
        $otherProject = $this->project($superAdmin);

        $this->get(route('project-applications.download', [$project, $application]))
            ->assertRedirect(route('login'));
        $this->actingAs($outsider)
            ->get(route('project-applications.download', [$project, $application]))
            ->assertNotFound();
        $this->actingAs($staff)
            ->get(route('project-applications.download', [$project, $application]))
            ->assertDownload("proposal-{$application->id}.pdf");
        $this->actingAs($superAdmin)
            ->get(route('project-applications.download', [$otherProject, $application]))
            ->assertNotFound();
        $this->get(route('project-applications.download', [$project, $application]))
            ->assertDownload("proposal-{$application->id}.pdf");
        $this->post(route('project-applications.select', [$otherProject, $application]))
            ->assertNotFound();
    }

    public function test_unassigned_projects_are_not_visible_in_the_internal_dashboard_to_unassigned_users(): void
    {
        $project = $this->project($this->user('super_admin'), ['project_name' => 'Proyek Internal Rahasia']);
        $user = $this->user('staff_pt');

        $this->actingAs($user)
            ->get(route('projects.show', $project))
            ->assertNotFound();
        $this->get(route('project-applications.index'))->assertForbidden();
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('totalProjects', 0)
            ->assertDontSee('Proyek Internal Rahasia');
    }

    public function test_project_deletion_removes_private_proposals(): void
    {
        Storage::fake('local');
        $superAdmin = $this->user('super_admin');
        $project = $this->project($superAdmin);
        $application = $this->application($project, $this->company('PT-DELETE'));

        $this->actingAs($superAdmin)
            ->delete(route('projects.destroy', $project))
            ->assertRedirect(route('projects.index'));

        $this->assertModelMissing($application);
        Storage::disk('local')->assertMissing($application->proposal_path);
    }

    public function test_company_deletion_cleans_proposals_for_its_assigned_projects_and_own_applications(): void
    {
        Storage::fake('local');
        $superAdmin = $this->user('super_admin', permissions: ['manage_companies']);
        $company = $this->company('PT-DELETE-COMPANY');
        $otherCompany = $this->company('PT-OTHER-COMPANY');
        $assignedProject = $this->project($superAdmin, ['company_id' => $company->id]);
        $openProject = $this->project($superAdmin);
        $otherCompanyProposal = $this->application($assignedProject, $otherCompany);
        $ownProposal = $this->application($openProject, $company);

        $this->actingAs($superAdmin)
            ->delete(route('companies.destroy', $company))
            ->assertRedirect(route('companies.index'));

        $this->assertModelMissing($otherCompanyProposal);
        $this->assertModelMissing($ownProposal);
        Storage::disk('local')->assertMissing($otherCompanyProposal->proposal_path);
        Storage::disk('local')->assertMissing($ownProposal->proposal_path);
    }

    public function test_deleting_a_project_creator_cleans_proposals_of_cascaded_projects(): void
    {
        Storage::fake('local');
        $manager = $this->user('super_admin', permissions: ['manage_users']);
        $creator = $this->user('super_admin');
        $project = $this->project($creator);
        $application = $this->application($project, $this->company('PT-CREATOR-DELETE'));

        $this->actingAs($manager)
            ->delete(route('users.destroy', $creator))
            ->assertRedirect(route('users.index'));

        $this->assertModelMissing($project);
        $this->assertModelMissing($application);
        Storage::disk('local')->assertMissing($application->proposal_path);
    }

    private function company(string $code): Company
    {
        return Company::create([
            'company_code' => $code,
            'company_name' => $code,
            'email' => strtolower($code).'@example.test',
            'status' => 'active',
        ]);
    }

    /** @param list<string> $permissions */
    private function user(string $roleName, ?Company $company = null, array $permissions = []): User
    {
        $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        foreach ($permissions as $permission) {
            $role->givePermissionTo(Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']));
        }
        $user = User::factory()->create(['company_id' => $company?->id]);
        $user->assignRole($role);

        return $user;
    }

    /** @param array<string, mixed> $overrides */
    private function project(User $creator, array $overrides = []): Project
    {
        $project = Project::create(array_merge([
            'project_code' => fake()->unique()->uuid(),
            'project_name' => 'Proyek Terbuka',
            'contract_number' => 'Nomor Kontrak Rahasia',
            'contract_value' => 1000,
            'status' => 'persiapan',
            'progress_percentage' => 0,
            'is_public' => true,
            'public_fields' => ['project_name'],
            'created_by' => $creator->id,
        ], $overrides));
        $project->refreshPublicSnapshot();
        $project->save();

        return $project;
    }

    private function application(Project $project, Company $company): ProjectApplication
    {
        $application = ProjectApplication::factory()->for($project)->for($company)->create();
        Storage::disk('local')->put($application->proposal_path, 'proposal');

        return $application;
    }
}
