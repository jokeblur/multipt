<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_login_page(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke akun Anda');
    }

    public function test_valid_credentials_authenticate_the_user(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.test',
            'password' => 'secure-password',
        ]);

        $this->post(route('login.store'), [
            'email' => 'admin@example.test',
            'password' => 'secure-password',
        ])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        User::factory()->create([
            'email' => 'admin@example.test',
            'password' => 'secure-password',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'admin@example.test',
                'password' => 'incorrect-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_dashboard(): void
    {
        $user = User::factory()->create(['name' => 'Project Admin']);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Selamat datang, Project Admin')
            ->assertSee('<form method="POST" action="'.route('logout').'" class="logout-form">', false)
            ->assertSee('action="'.route('logout').'"', false)
            ->assertSee('method="POST"', false)
            ->assertSee('name="_token"', false);
    }

    public function test_authenticated_user_can_log_out_and_return_to_public_homepage(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('PERMIGASTARA');
    }
}
