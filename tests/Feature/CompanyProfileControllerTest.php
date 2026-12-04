<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CompanyProfileControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_modal_can_update_company_profile_with_logo(): void
    {
        Storage::fake('public');
        $company = $this->createCompany('PT-PROFILE-MODAL');
        $admin = $this->createUserWithRole('admin_pt', $company, [
            'view_company_profile',
            'edit_company_profile',
        ]);

        $this->actingAs($admin)
            ->withHeaders(['Accept' => 'application/json', 'X-Modal-Form' => '1'])
            ->post(route('company-profile.update'), [
                '_method' => 'PUT',
                'company_name' => 'Profil Modal',
                'email' => 'profil-modal@example.test',
                'logo' => UploadedFile::fake()->image('logo.png'),
            ])
            ->assertOk()
            ->assertJsonPath('redirect', route('company-profile.edit'));

        $company->refresh();
        $this->assertSame('Profil Modal', $company->company_name);
        Storage::disk('public')->assertExists($company->logo_path);
        $this->get(route('company-profile.edit'))
            ->assertOk()
            ->assertSee('Profil perusahaan berhasil diperbarui.');
    }

    public function test_admin_pt_can_view_and_update_own_company_profile_with_logo(): void
    {
        Storage::fake('public');
        $company = $this->createCompany('PT-PROFILE-001');
        $admin = $this->createUserWithRole('admin_pt', $company, [
            'view_company_profile',
            'edit_company_profile',
        ]);
        $oldLogoPath = 'company-logos/old-logo.png';
        Storage::disk('public')->put($oldLogoPath, 'old logo');
        $company->update(['logo_path' => $oldLogoPath]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('company-profile.edit'), false);

        $this->actingAs($admin)
            ->get(route('company-profile.edit'))
            ->assertOk()
            ->assertSee('Profil Perusahaan')
            ->assertSee('Logo perusahaan');

        $this->actingAs($admin)
            ->put(route('company-profile.update'), [
                'company_name' => 'PT Energi Baru',
                'email' => 'profil-baru@example.test',
                'phone' => '+62 21 5551234',
                'npwp' => '123456789012345',
                'director_name' => 'Direktur Baru',
                'address' => 'Jakarta Selatan',
                'company_code' => 'PT-DIUBAH',
                'company_id' => 999,
                'status' => 'inactive',
                'logo' => UploadedFile::fake()->image('logo.png'),
            ])
            ->assertRedirect(route('company-profile.edit'))
            ->assertSessionHas('success', 'Profil perusahaan berhasil diperbarui.');

        $company->refresh();

        $this->assertDatabaseHas('companies', [
            'id' => $company->id,
            'company_code' => 'PT-PROFILE-001',
            'company_name' => 'PT Energi Baru',
            'email' => 'profil-baru@example.test',
            'phone' => '+62 21 5551234',
            'npwp' => '123456789012345',
            'director_name' => 'Direktur Baru',
            'address' => 'Jakarta Selatan',
            'status' => 'active',
        ]);
        $this->assertNotSame($oldLogoPath, $company->logo_path);
        Storage::disk('public')->assertExists($company->logo_path);
        Storage::disk('public')->assertMissing($oldLogoPath);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'activity' => 'Profil perusahaan diperbarui',
        ]);
    }

    public function test_users_without_company_profile_permissions_are_forbidden(): void
    {
        $company = $this->createCompany('PT-PROFILE-002');
        $staff = $this->createUserWithRole('staff_pt', $company, ['view_dashboard']);

        $this->actingAs($staff)
            ->get(route('company-profile.edit'))
            ->assertForbidden();

        $this->actingAs($staff)
            ->put(route('company-profile.update'), [
                'company_name' => 'Nama Tidak Sah',
                'email' => 'tidak-sah@example.test',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('companies', [
            'id' => $company->id,
            'company_name' => $company->company_name,
        ]);
        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_invalid_company_logo_is_rejected_without_changing_the_profile(): void
    {
        Storage::fake('public');
        $company = $this->createCompany('PT-PROFILE-003');
        $admin = $this->createUserWithRole('admin_pt', $company, ['edit_company_profile']);

        $this->actingAs($admin)
            ->from(route('company-profile.edit'))
            ->put(route('company-profile.update'), [
                'company_name' => 'Nama Tidak Tersimpan',
                'email' => $company->email,
                'logo' => UploadedFile::fake()->create('logo.exe', 100, 'application/octet-stream'),
            ])
            ->assertRedirect(route('company-profile.edit'))
            ->assertSessionHasErrors('logo');

        $this->assertDatabaseHas('companies', [
            'id' => $company->id,
            'company_name' => $company->company_name,
        ]);
        $this->assertDatabaseCount('activity_logs', 0);
        Storage::disk('public')->assertEmpty();
    }

    public function test_super_admin_company_deletion_removes_the_stored_logo(): void
    {
        Storage::fake('public');
        $company = $this->createCompany('PT-PROFILE-004');
        $logoPath = 'company-logos/company-to-delete.png';
        Storage::disk('public')->put($logoPath, 'logo');
        $company->update(['logo_path' => $logoPath]);
        $superAdmin = $this->createUserWithRole('super_admin', null, ['manage_companies']);

        $this->actingAs($superAdmin)
            ->delete(route('companies.destroy', $company))
            ->assertRedirect(route('companies.index'));

        $this->assertDatabaseMissing('companies', ['id' => $company->id]);
        Storage::disk('public')->assertMissing($logoPath);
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
}
