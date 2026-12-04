<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CompanyControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_open_company_management_from_the_sidebar(): void
    {
        $permission = Permission::firstOrCreate(['name' => 'manage_companies', 'guard_name' => 'web']);
        $role = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $role->syncPermissions([$permission]);
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole($role);

        $this->actingAs($superAdmin)
            ->get(route('companies.index'))
            ->assertOk()
            ->assertSee('href="'.route('companies.index').'"', false)
            ->assertSee('<span>Perusahaan</span>', false)
            ->assertSee('data-bs-target="#createCompanyModal"', false)
            ->assertSee('action="'.route('companies.store').'"', false);

        $this->get(route('companies.create'))
            ->assertOk()
            ->assertSee('action="'.route('companies.store').'"', false);
    }

    public function test_company_modal_restores_invalid_input_and_can_create_a_company(): void
    {
        $permission = Permission::firstOrCreate(['name' => 'manage_companies', 'guard_name' => 'web']);
        $role = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $role->syncPermissions([$permission]);
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole($role);

        $this->actingAs($superAdmin)
            ->from(route('companies.index'))
            ->followingRedirects()
            ->post(route('companies.store'), [
                '_creation_modal' => 'company',
                'company_code' => 'PT-MODAL',
                'company_name' => 'Perusahaan Modal',
                'email' => 'email-tidak-valid',
                'status' => 'active',
            ])
            ->assertOk()
            ->assertSee('value="Perusahaan Modal"', false)
            ->assertSee('Format email tidak valid.')
            ->assertSee("bootstrap.Modal.getOrCreateInstance(document.getElementById('createCompanyModal')).show()", false);

        $this->from(route('companies.index'))
            ->post(route('companies.store'), [
                '_creation_modal' => 'company',
                'company_code' => 'PT-MODAL',
                'company_name' => 'Perusahaan Modal',
                'email' => 'modal@example.test',
                'status' => 'active',
            ])
            ->assertRedirect(route('companies.index'));

        $this->assertDatabaseHas('companies', [
            'company_code' => 'PT-MODAL',
            'company_name' => 'Perusahaan Modal',
        ]);
    }
}
