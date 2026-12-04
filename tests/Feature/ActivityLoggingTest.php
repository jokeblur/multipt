<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Company;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ActivityLoggingTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_company_and_user_lifecycle_records_only_safe_activity_details(): void
    {
        $superAdmin = $this->createSuperAdmin();
        $companyAttributes = [
            'company_code' => 'PT-LOG-001',
            'company_name' => 'Perusahaan Log',
            'email' => 'company-log@example.test',
            'status' => 'active',
        ];

        $this->actingAs($superAdmin)
            ->post(route('companies.store'), $companyAttributes)
            ->assertRedirect(route('companies.index'));

        $company = Company::query()->where('company_code', 'PT-LOG-001')->firstOrFail();

        $this->put(route('companies.update', $company), array_merge($companyAttributes, [
            'company_name' => 'Nama Baru',
        ]))->assertRedirect(route('companies.index'));

        $userAttributes = [
            'name' => 'Pengguna Log',
            'username' => 'pengguna-log',
            'email' => 'user-log@example.test',
            'password' => 'SecretPassword123!',
            'password_confirmation' => 'SecretPassword123!',
            'company_id' => $company->id,
            'role' => 'staff_pt',
            'status' => 'active',
        ];
        Role::firstOrCreate(['name' => 'staff_pt', 'guard_name' => 'web']);

        $this->post(route('users.store'), $userAttributes)
            ->assertRedirect(route('users.index'));

        $user = User::query()->where('username', 'pengguna-log')->firstOrFail();

        $this->put(route('users.update', $user), [
            'name' => 'Pengguna Diperbarui',
            'username' => 'pengguna-log',
            'email' => 'user-log@example.test',
            'company_id' => $company->id,
            'role' => 'staff_pt',
            'status' => 'active',
        ])->assertRedirect(route('users.index'));

        $this->delete(route('users.destroy', $user))
            ->assertRedirect(route('users.index'));

        $this->delete(route('companies.destroy', $company))
            ->assertRedirect(route('companies.index'));

        $this->assertDatabaseCount('activity_logs', 6);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $superAdmin->id,
            'activity' => 'Perusahaan dibuat',
            'description' => "Perusahaan #{$company->id} ditambahkan.",
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $superAdmin->id,
            'activity' => 'Perusahaan diperbarui',
            'description' => "Perusahaan #{$company->id} diperbarui.",
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $superAdmin->id,
            'activity' => 'Pengguna dibuat',
            'description' => "Pengguna #{$user->id} ditambahkan.",
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $superAdmin->id,
            'activity' => 'Pengguna diperbarui',
            'description' => "Pengguna #{$user->id} diperbarui.",
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $superAdmin->id,
            'activity' => 'Pengguna dihapus',
            'description' => "Pengguna #{$user->id} dihapus.",
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $superAdmin->id,
            'activity' => 'Perusahaan dihapus',
            'description' => "Perusahaan #{$company->id} dihapus.",
        ]);
        $this->assertDatabaseMissing('activity_logs', [
            'description' => 'SecretPassword123!',
        ]);
    }

    public function test_successful_project_lifecycle_records_activity(): void
    {
        $company = $this->createCompany();
        $superAdmin = $this->createSuperAdmin();
        $projectAttributes = $this->projectAttributes($company);
        unset($projectAttributes['company_id']);

        $this->actingAs($superAdmin)
            ->post(route('projects.store'), $projectAttributes)
            ->assertRedirect(route('projects.index'));

        $project = Project::query()->where('project_code', 'PRJ-LOG-001')->firstOrFail();

        $this->put(route('projects.update', $project), array_merge($projectAttributes, [
            'project_name' => 'Proyek Diperbarui',
        ]))->assertRedirect(route('projects.index'));

        $this->delete(route('projects.destroy', $project))
            ->assertRedirect(route('projects.index'));

        $this->assertDatabaseCount('activity_logs', 3);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $superAdmin->id,
            'activity' => 'Proyek dibuat',
            'description' => "Proyek #{$project->id} ditambahkan.",
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $superAdmin->id,
            'activity' => 'Proyek diperbarui',
            'description' => "Proyek #{$project->id} diperbarui.",
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $superAdmin->id,
            'activity' => 'Proyek dihapus',
            'description' => "Proyek #{$project->id} dihapus.",
        ]);
    }

    public function test_invalid_company_submission_does_not_record_activity(): void
    {
        $superAdmin = $this->createSuperAdmin();

        $this->actingAs($superAdmin)
            ->from(route('companies.create'))
            ->post(route('companies.store'), [])
            ->assertRedirect(route('companies.create'))
            ->assertSessionHasErrors(['company_code', 'company_name', 'email', 'status']);

        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_company_delete_blocked_by_associated_users_does_not_record_activity(): void
    {
        $superAdmin = $this->createSuperAdmin();
        $company = $this->createCompany();
        User::factory()->create([
            'company_id' => $company->id,
            'username' => 'dependent-user',
        ]);

        $this->actingAs($superAdmin)
            ->delete(route('companies.destroy', $company))
            ->assertRedirect(route('companies.index'))
            ->assertSessionHas('error', 'Tidak dapat menghapus perusahaan yang masih memiliki pengguna.');

        $this->assertDatabaseCount('activity_logs', 0);
        $this->assertModelExists($company);
    }

    public function test_forbidden_project_update_does_not_record_activity(): void
    {
        $company = $this->createCompany();
        $staff = $this->createUserWithRole('staff_pt', $company);
        $project = Project::create($this->projectAttributes($company) + [
            'created_by' => $staff->id,
        ]);

        $this->actingAs($staff)
            ->put(route('projects.update', $project), $this->projectAttributes($company, [
                'project_name' => 'Tidak Diizinkan',
            ]))
            ->assertForbidden();

        $this->assertDatabaseCount('activity_logs', 0);
        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'project_name' => 'Proyek Logging',
        ]);
    }

    public function test_user_activity_history_shows_only_ten_recent_rows_and_total_count(): void
    {
        $superAdmin = $this->createSuperAdmin();

        for ($index = 0; $index < 12; $index++) {
            $createdAt = now()->subMinutes($index);

            $activityLog = ActivityLog::create([
                'user_id' => $superAdmin->id,
                'activity' => "Aktivitas {$index}",
                'description' => $index === 0
                    ? '<script>alert(1)</script>'
                    : "Detail aktivitas {$index}",
                'ip_address' => '127.0.0.1',
            ]);
            $activityLog->created_at = $createdAt;
            $activityLog->saveQuietly();
        }

        $this->actingAs($superAdmin)
            ->get(route('users.show', $superAdmin))
            ->assertOk()
            ->assertSee('<span class="badge bg-primary">12</span>', false)
            ->assertSee('Aktivitas 9')
            ->assertDontSee('Aktivitas 10')
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    private function createSuperAdmin(): User
    {
        $role = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);

        foreach (['manage_companies', 'manage_users'] as $permissionName) {
            $permission = Permission::firstOrCreate([
                'name' => $permissionName,
                'guard_name' => 'web',
            ]);

            $role->givePermissionTo($permission);
        }

        return $this->createUserWithRole('super_admin');
    }

    private function createUserWithRole(string $roleName, ?Company $company = null): User
    {
        Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);

        $user = User::factory()->create([
            'company_id' => $company?->id,
            'username' => strtolower($roleName).'-'.fake()->unique()->numerify('####'),
        ]);
        $user->assignRole($roleName);

        return $user;
    }

    private function createCompany(): Company
    {
        return Company::create([
            'company_code' => 'PT-LOG-001',
            'company_name' => 'Perusahaan Log',
            'email' => 'company-log@example.test',
            'status' => 'active',
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function projectAttributes(Company $company, array $overrides = []): array
    {
        return array_merge([
            'company_id' => $company->id,
            'project_code' => 'PRJ-LOG-001',
            'project_name' => 'Proyek Logging',
            'project_location' => 'Jakarta',
            'contract_number' => 'KONTRAK-LOG-001',
            'contract_value' => 1000000,
            'start_date' => '2026-03-01',
            'end_date' => '2026-09-01',
            'description' => 'Pembangunan gedung.',
            'status' => 'persiapan',
            'progress_percentage' => 20,
        ], $overrides);
    }
}
