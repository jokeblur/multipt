<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProjectControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_project_index(): void
    {
        $this->get(route('projects.index'))
            ->assertRedirect(route('login'));
    }

    public function test_super_admin_can_render_project_create_and_edit_forms(): void
    {
        $company = $this->createCompany('PT001');
        $superAdmin = $this->createUserWithRole('super_admin');
        $project = Project::create($this->projectAttributes($company) + [
            'created_by' => $superAdmin->id,
        ]);

        $this->actingAs($superAdmin)
            ->get(route('projects.index'))
            ->assertOk()
            ->assertSee('Tambah Proyek')
            ->assertSee('data-bs-target="#createProjectModal"', false)
            ->assertSee('action="'.route('projects.store').'"', false)
            ->assertSee('value="" maxlength="50" required', false);

        $this->get(route('projects.create'))
            ->assertOk()
            ->assertSee('Tambah Proyek')
            ->assertDontSee('name="company_id"', false);

        $this->get(route('projects.edit', $project))
            ->assertOk()
            ->assertSee('Simpan Perubahan');
    }

    public function test_super_admin_can_create_a_project_without_selecting_a_company(): void
    {
        $company = $this->createCompany('PT001');
        $superAdmin = $this->createUserWithRole('super_admin');

        $this->actingAs($superAdmin)
            ->post(route('projects.store'), $this->formAttributes($company, [
                '_creation_modal' => 'project',
            ]))
            ->assertRedirect(route('projects.index'));

        $this->assertDatabaseHas('projects', [
            'company_id' => null,
            'project_code' => 'PRJ-001',
            'project_name' => 'Proyek Gedung',
            'created_by' => $superAdmin->id,
        ]);
    }

    public function test_company_cannot_be_set_through_project_create_or_edit(): void
    {
        $company = $this->createCompany('PT001');
        $superAdmin = $this->createUserWithRole('super_admin');
        $project = Project::create($this->projectAttributes($company) + ['created_by' => $superAdmin->id]);

        $this->actingAs($superAdmin)
            ->from(route('projects.create'))
            ->post(route('projects.store'), $this->projectAttributes($company, ['project_code' => 'PRJ-NEW']))
            ->assertSessionHasErrors('company_id');

        $this->put(route('projects.update', $project), $this->projectAttributes($company, [
            'company_id' => null,
        ]))->assertSessionHasErrors('company_id');

        $this->assertSame($company->id, $project->fresh()->company_id);
        $this->assertDatabaseCount('projects', 1);
    }

    public function test_admin_pt_cannot_see_or_submit_project_creation(): void
    {
        $company = $this->createCompany('PT001');
        $admin = $this->createUserWithRole('admin_pt', $company);

        $this->actingAs($admin)
            ->get(route('projects.index'))
            ->assertOk()
            ->assertDontSee('Tambah Proyek')
            ->assertDontSee('Tambahkan Proyek Pertama')
            ->assertDontSee('createProjectModal');

        $this->get(route('projects.create'))
            ->assertForbidden();

        $this->post(route('projects.store'), $this->formAttributes($company))
            ->assertForbidden();

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_staff_pt_cannot_see_or_submit_project_creation(): void
    {
        $company = $this->createCompany('PT001');
        $staff = $this->createUserWithRole('staff_pt', $company);

        $this->actingAs($staff)
            ->get(route('projects.index'))
            ->assertOk()
            ->assertDontSee('Tambah Proyek')
            ->assertDontSee('Tambahkan Proyek Pertama')
            ->assertDontSee('createProjectModal');

        $this->get(route('projects.create'))
            ->assertForbidden();

        $this->post(route('projects.store'), $this->formAttributes($company))
            ->assertForbidden();

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_project_index_only_shows_projects_from_the_users_company(): void
    {
        $company = $this->createCompany('PT001');
        $otherCompany = $this->createCompany('PT002');
        $admin = $this->createUserWithRole('admin_pt', $company);

        $ownProject = Project::create($this->projectAttributes($company, [
            'project_code' => 'PRJ-OWN',
        ]) + ['created_by' => $admin->id]);
        Project::create($this->projectAttributes($otherCompany, [
            'project_code' => 'PRJ-OTHER',
        ]) + ['created_by' => $admin->id]);

        $this->actingAs($admin)
            ->get(route('projects.index'))
            ->assertOk()
            ->assertSee($ownProject->project_code)
            ->assertDontSee('PRJ-OTHER');
    }

    public function test_admin_pt_cannot_view_another_company_project(): void
    {
        $company = $this->createCompany('PT001');
        $otherCompany = $this->createCompany('PT002');
        $admin = $this->createUserWithRole('admin_pt', $company);
        $project = Project::create($this->projectAttributes($otherCompany, [
            'project_code' => 'PRJ-OTHER',
        ]) + ['created_by' => $admin->id]);

        $this->actingAs($admin)
            ->get(route('projects.show', $project))
            ->assertNotFound();
    }

    public function test_admin_pt_cannot_update_another_company_project(): void
    {
        $company = $this->createCompany('PT001');
        $otherCompany = $this->createCompany('PT002');
        $admin = $this->createUserWithRole('admin_pt', $company);
        $project = Project::create($this->projectAttributes($otherCompany, [
            'project_code' => 'PRJ-OTHER',
        ]) + ['created_by' => $admin->id]);

        $this->actingAs($admin)
            ->put(route('projects.update', $project), $this->formAttributes($otherCompany, [
                'project_code' => 'PRJ-OTHER',
            ]))
            ->assertNotFound();

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'project_name' => 'Proyek Gedung',
        ]);
    }

    public function test_staff_cannot_update_a_project(): void
    {
        $company = $this->createCompany('PT001');
        $staff = $this->createUserWithRole('staff_pt', $company);
        $project = Project::create($this->projectAttributes($company) + [
            'created_by' => $staff->id,
        ]);

        $this->actingAs($staff)
            ->get(route('projects.show', $project))
            ->assertOk();

        $this->actingAs($staff)
            ->put(route('projects.update', $project), $this->formAttributes($company, [
                'project_name' => 'Nama Tidak Diizinkan',
            ]))
            ->assertForbidden();

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'project_name' => 'Proyek Gedung',
        ]);
    }

    public function test_project_end_date_cannot_precede_its_start_date(): void
    {
        $company = $this->createCompany('PT001');
        $superAdmin = $this->createUserWithRole('super_admin');

        $this->actingAs($superAdmin)
            ->from(route('projects.create'))
            ->post(route('projects.store'), $this->formAttributes($company, [
                'start_date' => '2026-03-20',
                'end_date' => '2026-03-19',
            ]))
            ->assertRedirect(route('projects.create'))
            ->assertSessionHasErrors([
                'end_date' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            ]);

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_project_modal_restores_invalid_input_and_reopens_after_validation(): void
    {
        $company = $this->createCompany('PT001');
        $superAdmin = $this->createUserWithRole('super_admin');

        $this->actingAs($superAdmin)
            ->from(route('projects.index'))
            ->followingRedirects()
            ->post(route('projects.store'), $this->formAttributes($company, [
                '_creation_modal' => 'project',
                'project_name' => 'Proyek Modal',
                'start_date' => '2026-03-20',
                'end_date' => '2026-03-19',
            ]))
            ->assertOk()
            ->assertSee('value="Proyek Modal"', false)
            ->assertSee('Tanggal selesai tidak boleh sebelum tanggal mulai.')
            ->assertSee("bootstrap.Modal.getOrCreateInstance(document.getElementById('createProjectModal')).show()", false);

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_super_admin_can_update_a_project_without_changing_its_unique_code(): void
    {
        $company = $this->createCompany('PT001');
        $superAdmin = $this->createUserWithRole('super_admin');
        $project = Project::create($this->projectAttributes($company) + [
            'created_by' => $superAdmin->id,
        ]);

        $this->actingAs($superAdmin)
            ->put(route('projects.update', $project), $this->formAttributes($company, [
                'project_name' => 'Proyek Gedung Diperbarui',
            ]))
            ->assertRedirect(route('projects.index'));

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'project_code' => 'PRJ-001',
            'project_name' => 'Proyek Gedung Diperbarui',
        ]);
    }

    public function test_super_admin_can_delete_a_project(): void
    {
        $company = $this->createCompany('PT001');
        $superAdmin = $this->createUserWithRole('super_admin');
        $project = Project::create($this->projectAttributes($company) + [
            'created_by' => $superAdmin->id,
        ]);

        $this->actingAs($superAdmin)
            ->delete(route('projects.destroy', $project))
            ->assertRedirect(route('projects.index'));

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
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

    private function createUserWithRole(string $role, ?Company $company = null): User
    {
        Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);

        $user = User::factory()->create([
            'company_id' => $company?->id,
            'username' => strtolower($role).'-'.fake()->unique()->numerify('####'),
        ]);

        $user->assignRole($role);

        return $user;
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function projectAttributes(Company $company, array $overrides = []): array
    {
        return array_merge([
            'company_id' => $company->id,
            'project_code' => 'PRJ-001',
            'project_name' => 'Proyek Gedung',
            'project_location' => 'Jakarta',
            'contract_number' => 'KONTRAK-001',
            'contract_value' => 1250000000,
            'start_date' => '2026-03-01',
            'end_date' => '2026-09-01',
            'description' => 'Pembangunan gedung perkantoran.',
            'status' => 'persiapan',
            'progress_percentage' => 20,
        ], $overrides);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function formAttributes(Company $company, array $overrides = []): array
    {
        $attributes = $this->projectAttributes($company, $overrides);
        unset($attributes['company_id']);

        return $attributes;
    }
}
