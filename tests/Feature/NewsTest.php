<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class NewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_manage_and_publish_news(): void
    {
        Storage::fake('public');
        $admin = $this->userWithRole('super_admin');

        $this->actingAs($admin)->get(route('news.create'))->assertOk();
        $this->post(route('news.store'), [
            'title' => 'Berita Energi',
            'body' => "Isi berita pertama.\nBaris kedua.",
            'is_published' => '0',
            'image' => $this->image('first.jpg'),
        ])->assertRedirect(route('news.index'));

        $news = News::query()->firstOrFail();
        $oldImage = $news->image_path;
        Storage::disk('public')->assertExists($oldImage);
        $this->get(route('news.index'))->assertSee('Berita Energi')->assertSee('Draft');
        $this->get(route('news.edit', $news))->assertOk()->assertSee('Berita Energi');

        auth()->logout();
        $this->get(route('home'))->assertDontSee('Berita Energi');
        $this->get(route('news.show', $news))->assertNotFound();

        $this->actingAs($admin)->put(route('news.update', $news), [
            'title' => 'Berita Energi Terbaru',
            'body' => "Isi berita <script>alert(1)</script>\nBaris kedua.",
            'is_published' => '1',
            'image' => $this->image('second.jpg'),
        ])->assertRedirect(route('news.index'));

        $news->refresh();
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($news->image_path);
        $this->assertNotNull($news->published_at);
        auth()->logout();
        $this->get(route('home'))->assertOk()->assertSee('Berita Energi Terbaru')->assertSee(route('news.show', $news));
        $this->get(route('news.show', $news))
            ->assertOk()
            ->assertSee('Berita Energi Terbaru')
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);

        $this->actingAs($admin)->put(route('news.update', $news), [
            'title' => $news->title,
            'body' => $news->body,
            'is_published' => '0',
        ])->assertRedirect(route('news.index'));
        $this->assertNull($news->fresh()->published_at);
        auth()->logout();
        $this->get(route('news.show', $news))->assertNotFound();
        $this->get(route('home'))->assertDontSee('Berita Energi Terbaru');

        $this->actingAs($admin)->delete(route('news.destroy', $news))->assertRedirect(route('news.index'));
        $this->assertDatabaseMissing('news', ['id' => $news->id]);
        Storage::disk('public')->assertMissing($news->image_path);
    }

    public function test_news_management_is_restricted_to_super_admin(): void
    {
        $news = News::create(['title' => 'Rahasia', 'body' => 'Draft']);
        $this->get(route('news.index'))->assertRedirect(route('login'));
        $this->post(route('news.store'))->assertRedirect(route('login'));

        $this->actingAs($this->userWithRole('staff_pt'));
        $this->get(route('news.index'))->assertForbidden();
        $this->get(route('news.create'))->assertForbidden();
        $this->post(route('news.store'))->assertForbidden();
        $this->get(route('news.edit', $news))->assertForbidden();
        $this->put(route('news.update', $news))->assertForbidden();
        $this->delete(route('news.destroy', $news))->assertForbidden();
        $this->assertDatabaseHas('news', ['id' => $news->id, 'title' => 'Rahasia']);
    }

    public function test_news_requires_valid_content_status_and_image(): void
    {
        Storage::fake('public');
        $this->actingAs($this->userWithRole('super_admin'))
            ->post(route('news.store'), [
                'title' => '',
                'body' => '',
                'is_published' => 'invalid',
                'image' => UploadedFile::fake()->create('file.pdf', 10, 'application/pdf'),
            ])
            ->assertSessionHasErrors(['title', 'body', 'is_published', 'image']);

        $this->assertDatabaseCount('news', 0);
    }

    public function test_public_news_is_paginated_newest_first_and_excludes_unpublished_news(): void
    {
        for ($number = 1; $number <= 7; $number++) {
            News::create([
                'title' => "Berita Unik {$number}",
                'body' => 'Isi berita.',
                'published_at' => now()->subDays(7 - $number),
            ]);
        }
        $future = News::create(['title' => 'Berita Mendatang', 'body' => 'Belum terbit', 'published_at' => now()->addDay()]);
        News::create(['title' => 'Berita Draft', 'body' => 'Belum terbit']);

        $this->get(route('home', ['proyek' => 2]))
            ->assertOk()
            ->assertSee('Berita Unik 7')
            ->assertDontSee('Berita Unik 1')
            ->assertDontSee('Berita Draft')
            ->assertDontSee('Berita Mendatang')
            ->assertSee('berita=2', false)
            ->assertSee('proyek=2', false);
        $this->get(route('home', ['berita' => 2]))->assertSee('Berita Unik 1')->assertDontSee('Berita Unik 7');
        $this->get(route('news.show', $future))->assertNotFound();
    }

    public function test_news_detail_shows_other_published_news_newest_first(): void
    {
        $current = News::create(['title' => 'Berita Dibaca', 'body' => 'Isi utama', 'published_at' => now()]);
        $older = News::create(['title' => 'Berita Lama', 'body' => 'Isi lama', 'published_at' => now()->subDays(4)]);
        $third = News::create(['title' => 'Berita Ketiga', 'body' => 'Isi ketiga', 'published_at' => now()->subDays(3)]);
        $second = News::create(['title' => 'Berita Kedua', 'body' => 'Isi kedua', 'published_at' => now()->subDays(2)]);
        $first = News::create(['title' => 'Berita Pertama', 'body' => 'Isi pertama', 'published_at' => now()->subDay()]);
        News::create(['title' => 'Berita Draft', 'body' => 'Draft']);
        News::create(['title' => 'Berita Mendatang', 'body' => 'Mendatang', 'published_at' => now()->addDay()]);

        $this->get(route('news.show', $current))
            ->assertOk()
            ->assertSee('Berita Lainnya')
            ->assertSeeInOrder(['Berita Pertama', 'Berita Kedua', 'Berita Ketiga'])
            ->assertSee(route('news.show', $first))
            ->assertSee(route('news.show', $second))
            ->assertSee(route('news.show', $third))
            ->assertDontSee(route('news.show', $current))
            ->assertDontSee($older->title)
            ->assertDontSee('Berita Draft')
            ->assertDontSee('Berita Mendatang');
    }

    public function test_news_detail_hides_other_news_section_when_no_other_news_is_published(): void
    {
        $news = News::create(['title' => 'Berita Tunggal', 'body' => 'Isi berita', 'published_at' => now()]);

        $this->get(route('news.show', $news))
            ->assertOk()
            ->assertDontSee('Berita Lainnya');
    }

    private function userWithRole(string $roleName): User
    {
        $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    private function image(string $name): UploadedFile
    {
        return new UploadedFile(public_path('images/public-hero-sarasehan.jpg'), $name, 'image/jpeg', null, true);
    }
}
