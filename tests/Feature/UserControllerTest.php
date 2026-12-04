<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_modal_can_create_a_user_and_redirect_with_a_success_message(): void
    {
        $permission = Permission::firstOrCreate(['name' => 'manage_users', 'guard_name' => 'web']);
        $role = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $role->syncPermissions([$permission]);
        $manager = User::factory()->create();
        $manager->assignRole($role);
        $company = Company::create([
            'company_code' => 'PT-MODAL',
            'company_name' => 'Perusahaan Modal',
            'email' => 'modal@example.test',
            'status' => 'active',
        ]);
        Role::firstOrCreate(['name' => 'staff_pt', 'guard_name' => 'web']);

        $this->actingAs($manager)
            ->withHeaders(['Accept' => 'application/json', 'X-Modal-Form' => '1'])
            ->post(route('users.store'), [
                'name' => 'Pengguna Modal',
                'username' => 'pengguna-modal',
                'email' => 'pengguna-modal@example.test',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'company_id' => $company->id,
                'role' => 'staff_pt',
                'status' => 'active',
            ])
            ->assertOk()
            ->assertJsonPath('redirect', route('users.index'));

        $this->assertDatabaseHas('users', ['username' => 'pengguna-modal', 'company_id' => $company->id]);
        $this->get(route('users.index'))
            ->assertOk()
            ->assertSee('Pengguna berhasil ditambahkan.')
            ->assertSee('data-modal-form', false)
            ->assertSee('id="formModal"', false);
    }

    public function test_super_admin_can_open_user_management_from_the_sidebar(): void
    {
        $permission = Permission::firstOrCreate(['name' => 'manage_users', 'guard_name' => 'web']);
        $role = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $role->syncPermissions([$permission]);
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole($role);

        $this->actingAs($superAdmin)
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee('href="'.route('users.index').'"', false)
            ->assertSee('<span>Pengguna</span>', false);
    }

    public function test_deleting_a_user_removes_their_database_notifications(): void
    {
        $permission = Permission::firstOrCreate(['name' => 'manage_users', 'guard_name' => 'web']);
        $role = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $role->syncPermissions([$permission]);
        $manager = User::factory()->create();
        $manager->assignRole($role);
        $user = User::factory()->create();
        $notification = $user->notifications()->create([
            'id' => (string) Str::uuid(),
            'type' => 'progress_report_approved',
            'data' => ['title' => 'Laporan disetujui'],
        ]);

        $this->actingAs($manager)
            ->delete(route('users.destroy', $user))
            ->assertRedirect(route('users.index'));

        $this->assertDatabaseMissing('notifications', ['id' => $notification->id]);
    }
}
