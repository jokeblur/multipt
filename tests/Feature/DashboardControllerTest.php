<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_super_admin_dashboard_uses_global_database_totals(): void
    {
        $firstCompany = $this->createCompany('PT001', 'Perusahaan Satu');
        $secondCompany = $this->createCompany('PT002', 'Perusahaan Dua');
        $superAdmin = $this->createUserWithRole('super_admin');

        $this->createProject($firstCompany, $superAdmin, 'PRJ-001', 'draft', 100.00, 0);
        $this->createProject($firstCompany, $superAdmin, 'PRJ-002', 'berjalan', 200.00, 35);
        $this->createProject($firstCompany, $superAdmin, 'PRJ-003', 'tertunda', 300.00, 50);
        $this->createProject($secondCompany, $superAdmin, 'PRJ-004', 'selesai', 400.00, 100);

        $this->actingAs($superAdmin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewIs('dashboard')
            ->assertViewHas('totalCompanies', 2)
            ->assertViewHas('totalProjects', 4)
            ->assertViewHas('runningProjects', 1)
            ->assertViewHas('pausedProjects', 1)
            ->assertViewHas('totalContractValue', 1000.0)
            ->assertViewHas('projectStatusValues', [1, 0, 1, 1, 1, 0])
            ->assertViewHas('companyProjectCounts', [3, 1]);
    }

    public function test_company_dashboard_excludes_other_companies_from_metrics_and_lists(): void
    {
        $company = $this->createCompany('PT001', 'Perusahaan Satu');
        $otherCompany = $this->createCompany('PT002', 'Perusahaan Rahasia');
        $admin = $this->createUserWithRole('admin_pt', $company);
        $this->createProject($company, $admin, 'OWN-001', 'berjalan', 125.00, 30);
        $this->createProject($company, $admin, 'OWN-002', 'persiapan', 275.00, 10);
        $this->createProject($otherCompany, $admin, 'OTHER-001', 'selesai', 900.00, 100, 'Proyek Rahasia');

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('totalProjects', 2)
            ->assertViewHas('runningProjects', 1)
            ->assertViewHas('totalContractValue', 400.0)
            ->assertSee('OWN-001')
            ->assertDontSee('Proyek Rahasia')
            ->assertDontSee('OTHER-001');
    }

    public function test_user_without_a_company_sees_empty_project_metrics(): void
    {
        $company = $this->createCompany('PT001', 'Perusahaan Satu');
        $superAdmin = $this->createUserWithRole('super_admin');
        $unassignedUser = $this->createUserWithRole('staff_pt');
        $this->createProject($company, $superAdmin, 'PRJ-SECRET', 'berjalan', 900.00, 50);

        $this->actingAs($unassignedUser)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('totalProjects', 0)
            ->assertViewHas('totalContractValue', 0.0)
            ->assertDontSee('PRJ-SECRET');
    }

    public function test_user_without_a_project_role_cannot_see_company_statistics(): void
    {
        $company = $this->createCompany('PT001', 'Perusahaan Satu');
        $admin = $this->createUserWithRole('admin_pt', $company);
        $unprivilegedUser = User::factory()->create([
            'company_id' => $company->id,
            'username' => 'without-project-role',
        ]);
        $this->createProject($company, $admin, 'PRJ-PRIVATE', 'berjalan', 500.00, 25);

        $this->actingAs($unprivilegedUser)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('totalProjects', 0)
            ->assertViewHas('totalContractValue', 0.0)
            ->assertDontSee('PRJ-PRIVATE');
    }

    private function createCompany(string $code, string $name): Company
    {
        return Company::create([
            'company_code' => $code,
            'company_name' => $name,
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

    private function createProject(
        Company $company,
        User $creator,
        string $code,
        string $status,
        float $contractValue,
        int $progress,
        string $name = 'Proyek Dashboard',
    ): Project {
        return Project::create([
            'company_id' => $company->id,
            'project_code' => $code,
            'project_name' => $name,
            'contract_value' => $contractValue,
            'status' => $status,
            'progress_percentage' => $progress,
            'created_by' => $creator->id,
        ]);
    }
}
