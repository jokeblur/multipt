<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Project;
use App\Models\ProjectDocument;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProjectDocumentControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_invalid_document_upload_reopens_form_with_old_input(): void
    {
        $company = $this->createCompany('PT-DOC-MODAL');
        $admin = $this->createUserWithRole('admin_pt', $company, ['download_document', 'upload_document']);
        $project = $this->createProject($company, $admin);

        $this->actingAs($admin)
            ->followingRedirects()
            ->from(route('projects.documents.index', $project))
            ->post(route('projects.documents.store', $project), [
                'document_name' => 'Dokumen Baru',
                'document_type' => 'dokumen_pendukung',
            ])
            ->assertOk()
            ->assertSee('data-modal-inline="documentUploadCard"', false)
            ->assertSee('data-modal-reopen', false)
            ->assertSee('value="Dokumen Baru"', false);

        $this->assertDatabaseCount('project_documents', 0);
    }

    public function test_project_document_upload_is_private_and_downloaded_as_attachment(): void
    {
        Storage::fake('local');
        $company = $this->createCompany('PT-DOC-001');
        $admin = $this->createUserWithRole('super_admin', null, [
            'download_document',
            'upload_document',
            'delete_document',
        ]);
        $project = $this->createProject($company, $admin);
        $file = UploadedFile::fake()->create('contract.pdf', 10240, 'application/pdf');

        $this->actingAs($admin)
            ->post(route('projects.documents.store', $project), [
                'document_name' => 'Kontrak Utama',
                'document_type' => 'kontrak',
                'document_file' => $file,
                'description' => 'Kontrak proyek yang telah disetujui.',
            ])
            ->assertRedirect(route('projects.documents.index', $project));

        $document = ProjectDocument::query()->firstOrFail();
        $this->assertModelExists($document);
        Storage::disk('local')->assertExists($document->document_file);
        $this->assertDatabaseHas('project_documents', [
            'project_id' => $project->id,
            'document_name' => 'Kontrak Utama',
            'document_type' => 'kontrak',
            'uploaded_by' => $admin->id,
        ]);

        $this->get(route('projects.documents.download', [$project, $document]))
            ->assertDownload('kontrak-utama.pdf');

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'activity' => 'Dokumen proyek diunggah',
            'description' => "Dokumen #{$document->id} pada proyek #{$project->id} diunggah.",
        ]);
    }

    public function test_staff_can_upload_documentation_photos(): void
    {
        Storage::fake('local');
        $company = $this->createCompany('PT-DOC-002');
        $staff = $this->createUserWithRole('staff_pt', $company, [
            'download_document',
            'upload_documentation',
        ]);
        $project = $this->createProject($company, $staff);

        $this->actingAs($staff)
            ->post(route('projects.documents.store', $project), [
                'document_name' => 'Foto Lapangan',
                'document_type' => 'dokumentasi_foto',
                'document_file' => UploadedFile::fake()->create('lapangan.jpg', 300, 'image/jpeg'),
            ])
            ->assertRedirect(route('projects.documents.index', $project));

        $document = ProjectDocument::query()->firstOrFail();
        $this->assertDatabaseHas('project_documents', [
            'id' => $document->id,
            'document_type' => 'dokumentasi_foto',
            'uploaded_by' => $staff->id,
        ]);
        Storage::disk('local')->assertExists($document->document_file);
    }

    public function test_staff_cannot_upload_non_documentation_documents(): void
    {
        Storage::fake('local');
        $company = $this->createCompany('PT-DOC-003');
        $staff = $this->createUserWithRole('staff_pt', $company, [
            'download_document',
            'upload_documentation',
        ]);
        $project = $this->createProject($company, $staff);

        $this->actingAs($staff)
            ->from(route('projects.documents.index', $project))
            ->post(route('projects.documents.store', $project), [
                'document_name' => 'Kontrak',
                'document_type' => 'kontrak',
                'document_file' => UploadedFile::fake()->create('contract.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect(route('projects.documents.index', $project))
            ->assertSessionHasErrors(['document_type']);

        $this->assertDatabaseCount('project_documents', 0);
        $this->assertDatabaseCount('activity_logs', 0);
        Storage::disk('local')->assertEmpty();
    }

    public function test_invalid_document_file_is_rejected_without_storage_or_record(): void
    {
        Storage::fake('local');
        $company = $this->createCompany('PT-DOC-004');
        $admin = $this->createUserWithRole('admin_pt', $company, [
            'download_document',
            'upload_document',
        ]);
        $project = $this->createProject($company, $admin);

        $this->actingAs($admin)
            ->from(route('projects.documents.index', $project))
            ->post(route('projects.documents.store', $project), [
                'document_name' => 'File Tidak Diizinkan',
                'document_type' => 'dokumen_pendukung',
                'document_file' => UploadedFile::fake()->create('payload.exe', 100, 'application/pdf'),
            ])
            ->assertRedirect(route('projects.documents.index', $project))
            ->assertSessionHasErrors([
                'document_file' => 'Ekstensi file dokumen tidak diizinkan.',
            ]);

        $this->assertDatabaseCount('project_documents', 0);
        Storage::disk('local')->assertEmpty();
    }

    public function test_document_larger_than_ten_megabytes_is_rejected_before_storage(): void
    {
        Storage::fake('local');
        $company = $this->createCompany('PT-DOC-011');
        $admin = $this->createUserWithRole('admin_pt', $company, [
            'download_document',
            'upload_document',
        ]);
        $project = $this->createProject($company, $admin);

        $this->actingAs($admin)
            ->from(route('projects.documents.index', $project))
            ->post(route('projects.documents.store', $project), [
                'document_name' => 'File Terlalu Besar',
                'document_type' => 'dokumen_pendukung',
                'document_file' => UploadedFile::fake()->create('large.pdf', 10241, 'application/pdf'),
            ])
            ->assertRedirect(route('projects.documents.index', $project))
            ->assertSessionHasErrors([
                'document_file' => 'Ukuran file maksimal 10 MB.',
            ]);

        $this->assertDatabaseCount('project_documents', 0);
        Storage::disk('local')->assertEmpty();
    }

    public function test_project_document_routes_require_authentication(): void
    {
        $company = $this->createCompany('PT-DOC-005');
        $creator = $this->createUserWithRole('super_admin', null, []);
        $project = $this->createProject($company, $creator);

        $this->get(route('projects.documents.index', $project))
            ->assertRedirect(route('login'));
    }

    public function test_user_from_another_company_cannot_download_project_document(): void
    {
        Storage::fake('local');
        $ownerCompany = $this->createCompany('PT-DOC-006');
        $otherCompany = $this->createCompany('PT-DOC-007');
        $owner = $this->createUserWithRole('admin_pt', $ownerCompany, ['download_document']);
        $otherAdmin = $this->createUserWithRole('admin_pt', $otherCompany, ['download_document']);
        $project = $this->createProject($ownerCompany, $owner);
        $document = $this->createDocument($project, $owner, 'projects/private/contract.pdf');
        Storage::disk('local')->put($document->document_file, 'private document contents');

        $this->actingAs($otherAdmin)
            ->get(route('projects.documents.download', [$project, $document]))
            ->assertNotFound();

        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_user_without_delete_permission_cannot_delete_project_document(): void
    {
        Storage::fake('local');
        $company = $this->createCompany('PT-DOC-008');
        $admin = $this->createUserWithRole('admin_pt', $company, [
            'download_document',
            'upload_document',
        ]);
        $project = $this->createProject($company, $admin);
        $document = $this->createDocument($project, $admin, 'projects/private/contract.pdf');
        Storage::disk('local')->put($document->document_file, 'private document contents');

        $this->actingAs($admin)
            ->delete(route('projects.documents.destroy', [$project, $document]))
            ->assertForbidden();

        $this->assertModelExists($document);
        Storage::disk('local')->assertExists($document->document_file);
        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_super_admin_can_delete_project_document_and_private_file(): void
    {
        Storage::fake('local');
        $company = $this->createCompany('PT-DOC-009');
        $superAdmin = $this->createUserWithRole('super_admin', null, ['delete_document']);
        $project = $this->createProject($company, $superAdmin);
        $document = $this->createDocument($project, $superAdmin, 'projects/private/contract.pdf');
        Storage::disk('local')->put($document->document_file, 'private document contents');

        $this->actingAs($superAdmin)
            ->delete(route('projects.documents.destroy', [$project, $document]))
            ->assertRedirect(route('projects.documents.index', $project));

        $this->assertModelMissing($document);
        Storage::disk('local')->assertMissing('projects/private/contract.pdf');
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $superAdmin->id,
            'activity' => 'Dokumen proyek dihapus',
            'description' => "Dokumen #{$document->id} pada proyek #{$project->id} dihapus.",
        ]);
    }

    public function test_deleting_project_removes_attached_document_files(): void
    {
        Storage::fake('local');
        $company = $this->createCompany('PT-DOC-012');
        $superAdmin = $this->createUserWithRole('super_admin', null, []);
        $project = $this->createProject($company, $superAdmin);
        $document = $this->createDocument($project, $superAdmin, 'projects/private/project-file.pdf');
        Storage::disk('local')->put($document->document_file, 'private document contents');

        $this->actingAs($superAdmin)
            ->delete(route('projects.destroy', $project))
            ->assertRedirect(route('projects.index'));

        $this->assertModelMissing($project);
        $this->assertDatabaseCount('project_documents', 0);
        Storage::disk('local')->assertMissing('projects/private/project-file.pdf');
    }

    public function test_deleting_company_removes_files_for_cascaded_project_documents(): void
    {
        Storage::fake('local');
        $company = $this->createCompany('PT-DOC-013');
        $superAdmin = $this->createUserWithRole('super_admin', null, ['manage_companies']);
        $project = $this->createProject($company, $superAdmin);
        $document = $this->createDocument($project, $superAdmin, 'projects/private/company-file.pdf');
        Storage::disk('local')->put($document->document_file, 'private document contents');

        $this->actingAs($superAdmin)
            ->delete(route('companies.destroy', $company))
            ->assertRedirect(route('companies.index'));

        $this->assertModelMissing($company);
        $this->assertDatabaseCount('project_documents', 0);
        Storage::disk('local')->assertMissing('projects/private/company-file.pdf');
    }

    public function test_document_index_escapes_user_provided_metadata(): void
    {
        Storage::fake('local');
        $company = $this->createCompany('PT-DOC-010');
        $admin = $this->createUserWithRole('admin_pt', $company, ['download_document']);
        $project = $this->createProject($company, $admin);
        $document = $this->createDocument(
            $project,
            $admin,
            'projects/private/contract.pdf',
            '<script>alert(1)</script>',
            '<img src=x onerror=alert(1)>',
        );
        Storage::disk('local')->put($document->document_file, 'private document contents');

        $this->actingAs($admin)
            ->get(route('projects.documents.index', $project))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertSee('&lt;img src=x onerror=alert(1)&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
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
    private function createUserWithRole(
        string $roleName,
        ?Company $company,
        array $permissions,
    ): User {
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

    private function createProject(Company $company, User $creator): Project
    {
        return Project::create([
            'company_id' => $company->id,
            'project_code' => 'PRJ-'.$company->company_code,
            'project_name' => 'Proyek Dokumen',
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

    private function createDocument(
        Project $project,
        User $uploader,
        string $path,
        string $name = 'Dokumen Proyek',
        string $description = 'Deskripsi dokumen.',
    ): ProjectDocument {
        return ProjectDocument::create([
            'project_id' => $project->id,
            'document_name' => $name,
            'document_type' => 'dokumen_pendukung',
            'document_file' => $path,
            'description' => $description,
            'uploaded_by' => $uploader->id,
        ]);
    }
}
