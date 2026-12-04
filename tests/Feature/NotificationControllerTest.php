<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Str;
use Tests\TestCase;

class NotificationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_only_their_own_notifications(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $this->createNotification($user, [
            'title' => 'Laporan disetujui',
            'message' => 'Proyek A telah disetujui.',
        ]);
        $this->createNotification($otherUser, [
            'title' => 'Rahasia pengguna lain',
            'message' => 'Notifikasi privat.',
        ]);

        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Laporan disetujui')
            ->assertDontSee('Rahasia pengguna lain')
            ->assertSee('1 notifikasi belum dibaca');
    }

    public function test_user_can_mark_their_notification_as_read_and_open_its_internal_link(): void
    {
        $user = User::factory()->create();
        $notification = $this->createNotification($user, [
            'title' => 'Laporan disetujui',
            'message' => 'Proyek A telah disetujui.',
            'url' => '/dashboard',
        ]);

        $this->actingAs($user)
            ->post(route('notifications.read', $notification->id))
            ->assertRedirect('/dashboard');

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_user_cannot_mark_another_users_notification_as_read(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $notification = $this->createNotification($otherUser, ['title' => 'Notifikasi privat']);

        $this->actingAs($user)
            ->post(route('notifications.read', $notification->id))
            ->assertNotFound();

        $this->assertNull($notification->fresh()->read_at);
    }

    public function test_notification_with_external_url_redirects_to_the_inbox(): void
    {
        $user = User::factory()->create();
        $notification = $this->createNotification($user, [
            'title' => 'Tautan luar',
            'url' => 'https://example.test',
        ]);

        $this->actingAs($user)
            ->post(route('notifications.read', $notification->id))
            ->assertRedirect(route('notifications.index'));

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_user_can_mark_all_their_notifications_as_read(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $this->createNotification($user, ['title' => 'Belum dibaca']);
        $otherNotification = $this->createNotification($otherUser, ['title' => 'Notifikasi privat']);

        $this->actingAs($user)
            ->post(route('notifications.read-all'))
            ->assertRedirect(route('notifications.index'));

        $this->assertSame(0, $user->unreadNotifications()->count());
        $this->assertNull($otherNotification->fresh()->read_at);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function createNotification(User $user, array $data): DatabaseNotification
    {
        return $user->notifications()->create([
            'id' => (string) Str::uuid(),
            'type' => 'progress_report_approved',
            'data' => $data,
        ]);
    }
}
