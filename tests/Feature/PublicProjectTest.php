<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PublicProjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_only_published_projects_and_selected_information(): void
    {
        $company = $this->company();
        $admin = $this->user('super_admin');
        $private = $this->project($company, $admin, ['project_code' => 'PRIVATE', 'project_name' => 'Proyek Privat']);
        $public = $this->project($company, $admin, [
            'project_code' => 'PUBLIC',
            'project_name' => 'Proyek Publik <script>alert(1)</script>',
            'is_public' => true,
            'public_fields' => ['project_name', 'project_location'],
        ]);
        $public->refreshPublicSnapshot();
        $public->save();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="#proyek"', false)
            ->assertSee('Proyek Publik &lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertSee('Lokasi Rahasia')
            ->assertDontSee('Proyek Privat')
            ->assertDontSee('Deskripsi Rahasia')
            ->assertDontSee('1.234.567,00')
            ->assertDontSee('01 Mar 2026')
            ->assertDontSee('KONTRAK-RAHASIA')
            ->assertDontSee($company->company_name)
            ->assertDontSee('<script>alert(1)</script>', false);

        $this->assertFalse($private->fresh()->is_public);
    }

    public function test_super_admin_can_publish_selected_fields_and_then_unpublish(): void
    {
        $company = $this->company();
        $admin = $this->user('super_admin');

        $this->actingAs($admin)
            ->post(route('projects.store'), $this->formAttributes($company, [
                'is_public' => '1',
                'public_fields' => ['project_name', 'contract_value', 'project_dates'],
            ]))
            ->assertRedirect(route('projects.index'));

        $project = Project::query()->firstOrFail();
        $this->assertTrue($project->is_public);
        $this->assertSame(['project_name', 'contract_value', 'project_dates'], $project->public_fields);
        $this->assertSame([
            'project_name' => 'Proyek Internal',
            'contract_value' => '1234567.00',
            'project_dates' => ['start' => '01 Mar 2026', 'end' => '01 Sep 2026'],
        ], $project->public_snapshot);

        auth()->logout();
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Proyek Internal')
            ->assertSee('1.234.567,00')
            ->assertSee('01 Mar 2026')
            ->assertDontSee('Lokasi Rahasia')
            ->assertDontSee('Deskripsi Rahasia');

        $this->actingAs($admin)
            ->put(route('projects.update', $project), $this->formAttributes($company, ['is_public' => '0']))
            ->assertRedirect(route('projects.index'));

        $this->assertFalse($project->fresh()->is_public);
        $this->assertNull($project->fresh()->public_snapshot);
        auth()->logout();
        $this->get(route('home'))->assertDontSee('Proyek Internal');
    }

    public function test_publication_requires_valid_selected_fields(): void
    {
        $company = $this->company();
        $admin = $this->user('super_admin');

        $this->actingAs($admin)
            ->from(route('projects.create'))
            ->post(route('projects.store'), $this->formAttributes($company, ['is_public' => '1']))
            ->assertSessionHasErrors(['public_fields']);

        $this->post(route('projects.store'), $this->formAttributes($company, [
            'is_public' => '1',
            'public_fields' => ['contract_number'],
        ]))->assertSessionHasErrors(['public_fields.0']);

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_super_admin_can_change_which_information_is_public_in_the_edit_modal(): void
    {
        $company = $this->company();
        $admin = $this->user('super_admin');
        $project = $this->project($company, $admin, [
            'is_public' => true,
            'public_fields' => ['project_name', 'contract_value'],
        ]);
        $project->refreshPublicSnapshot();
        $project->save();

        $this->actingAs($admin)
            ->get(route('projects.edit', $project))
            ->assertOk()
            ->assertSee('Publikasi di Halaman Awal')
            ->assertSee('name="public_fields[]"', false);

        $this->withHeaders(['Accept' => 'application/json', 'X-Modal-Form' => '1'])
            ->put(route('projects.update', $project), $this->formAttributes($company, [
                'is_public' => '1',
                'public_fields' => ['description'],
            ]))
            ->assertOk()
            ->assertJsonPath('redirect', route('projects.index'));

        $this->assertSame(['description' => 'Deskripsi Rahasia'], $project->fresh()->public_snapshot);
        auth()->logout();
        $this->get(route('home'))
            ->assertSee('Deskripsi Rahasia')
            ->assertDontSee('Proyek Internal')
            ->assertDontSee('1.234.567,00');
    }

    public function test_company_admin_cannot_change_publication_and_internal_edits_do_not_change_public_snapshot(): void
    {
        $company = $this->company();
        $superAdmin = $this->user('super_admin');
        $admin = $this->user('admin_pt', $company);
        $project = $this->project($company, $superAdmin, [
            'is_public' => true,
            'public_fields' => ['project_name'],
        ]);
        $project->refreshPublicSnapshot();
        $project->save();
        $attributes = $this->attributes($company, ['project_name' => 'Nama Baru Internal']);
        unset($attributes['company_id']);

        $this->actingAs($admin)
            ->get(route('projects.edit', $project))
            ->assertOk()
            ->assertDontSee('Publikasi di Halaman Awal');

        $this->actingAs($admin)
            ->from(route('projects.edit', $project))
            ->put(route('projects.update', $project), $attributes + ['is_public' => null])
            ->assertSessionHasErrors('is_public');

        $this->put(route('projects.update', $project), $attributes + ['public_fields' => []])
            ->assertSessionHasErrors('public_fields');

        $this->put(route('projects.update', $project), $attributes + [
            'public_snapshot' => ['project_name' => 'Posting Tanpa Persetujuan'],
        ])
            ->assertRedirect(route('projects.index'));

        $this->assertSame('Nama Baru Internal', $project->fresh()->project_name);
        $this->assertSame(['project_name' => 'Proyek Internal'], $project->fresh()->public_snapshot);
        auth()->logout();
        $this->get(route('home'))
            ->assertSee('Proyek Internal')
            ->assertDontSee('Nama Baru Internal');
    }

    public function test_published_projects_are_paginated(): void
    {
        $company = $this->company();
        $admin = $this->user('super_admin');

        for ($number = 1; $number <= 10; $number++) {
            $project = $this->project($company, $admin, [
                'project_code' => "PUBLIC-{$number}",
                'project_name' => sprintf('Proyek Unik %02d', $number),
                'is_public' => true,
                'public_fields' => ['project_name'],
            ]);
            $project->refreshPublicSnapshot();
            $project->save();
        }

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Proyek Unik 10')
            ->assertDontSee('Proyek Unik 01')
            ->assertSee('proyek=2#proyek', false);

        $this->get(route('home', ['proyek' => 2]))
            ->assertOk()
            ->assertSee('Proyek Unik 01')
            ->assertDontSee('Proyek Unik 10');
    }

    private function company(): Company
    {
        return Company::create([
            'company_code' => 'PUBLIC-PT',
            'company_name' => 'Perusahaan Rahasia',
            'email' => 'perusahaan@example.test',
            'status' => 'active',
        ]);
    }

    private function user(string $roleName, ?Company $company = null): User
    {
        $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        $user = User::factory()->create(['company_id' => $company?->id]);
        $user->assignRole($role);

        return $user;
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function project(Company $company, User $creator, array $overrides = []): Project
    {
        return Project::create($this->attributes($company, $overrides) + ['created_by' => $creator->id]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function attributes(Company $company, array $overrides = []): array
    {
        return array_merge([
            'company_id' => $company->id,
            'project_code' => 'PUBLIC-001',
            'project_name' => 'Proyek Internal',
            'project_location' => 'Lokasi Rahasia',
            'contract_number' => 'KONTRAK-RAHASIA',
            'contract_value' => 1234567,
            'start_date' => '2026-03-01',
            'end_date' => '2026-09-01',
            'description' => 'Deskripsi Rahasia',
            'status' => 'persiapan',
            'progress_percentage' => 0,
        ], $overrides);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function formAttributes(Company $company, array $overrides = []): array
    {
        $attributes = $this->attributes($company, $overrides);
        unset($attributes['company_id']);

        return $attributes;
    }
}
