<?php

namespace Tests\Feature;

use App\Models\LandingMedia;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class LandingMediaControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_upload_images_and_video(): void
    {
        Storage::fake('public');

        $superAdmin = $this->superAdmin();

        $this->actingAs($superAdmin)
            ->post(route('landing-media.images.store'), [
                'images' => [
                    $this->imageUpload('carousel-one.jpg'),
                    $this->imageUpload('carousel-two.jpg'),
                ],
            ])
            ->assertRedirect(route('landing-media.index'));

        $this->actingAs($superAdmin)
            ->post(route('landing-media.video.store'), [
                'title' => 'Video Utama',
                'video' => UploadedFile::fake()->create('hero.mp4', 2048, 'video/mp4'),
            ])
            ->assertRedirect(route('landing-media.index'));

        $this->assertDatabaseCount('landing_media', 3);
        $this->assertDatabaseHas('landing_media', [
            'type' => 'video',
            'title' => 'Video Utama',
        ]);

        $media = LandingMedia::query()->get();
        foreach ($media as $item) {
            Storage::disk('public')->assertExists($item->path);
        }

        auth()->logout();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Video Utama')
            ->assertSee('<video controls', false)
            ->assertDontSee('<video muted autoplay loop', false);
    }

    public function test_super_admin_can_delete_landing_media(): void
    {
        Storage::fake('public');
        $path = $this->imageUpload('delete-me.jpg')
            ->store('landing-media/images', 'public');

        $item = LandingMedia::create([
            'type' => 'image',
            'title' => 'Delete Me',
            'path' => $path,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->actingAs($this->superAdmin())
            ->delete(route('landing-media.destroy', $item))
            ->assertRedirect(route('landing-media.index'));

        $this->assertDatabaseMissing('landing_media', ['id' => $item->id]);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_super_admin_can_upload_video_in_chunks(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $uploadId = 'chunk-upload-test-123';

        $this->actingAs($this->superAdmin())
            ->postJson(route('landing-media.video.chunk'), [
                'chunk' => UploadedFile::fake()->create('chunk.part', 128, 'application/octet-stream'),
                'upload_id' => $uploadId,
                'chunk_index' => 0,
                'chunk_count' => 1,
                'file_name' => 'sample-video.mp4',
                'title' => 'Video Chunk',
            ])
            ->assertOk()
            ->assertJson(['complete' => true]);

        $this->assertDatabaseHas('landing_media', [
            'type' => 'video',
            'title' => 'Video Chunk',
        ]);
    }

    public function test_non_super_admin_cannot_open_landing_media_management(): void
    {
        $role = Role::firstOrCreate(['name' => 'staff_pt', 'guard_name' => 'web']);
        $staff = User::factory()->create();
        $staff->assignRole($role);

        $this->actingAs($staff)
            ->get(route('landing-media.index'))
            ->assertForbidden();
    }

    private function superAdmin(): User
    {
        $role = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $permission = Permission::firstOrCreate(['name' => 'manage_landing_media', 'guard_name' => 'web']);
        $role->givePermissionTo($permission);
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    private function imageUpload(string $name): UploadedFile
    {
        $path = public_path('images/public-hero-sarasehan.jpg');

        return new UploadedFile($path, $name, 'image/jpeg', null, true);
    }
}
