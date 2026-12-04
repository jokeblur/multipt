<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_guest_root_displays_the_company_profile(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('PERMIGASTARA')
            ->assertSee('Professional dan Berdaya')
            ->assertSee(route('login'));
    }

    public function test_authenticated_users_are_redirected_to_the_dashboard_from_root(): void
    {
        $response = $this->actingAs(User::factory()->make())->get('/');

        $response->assertRedirect(route('dashboard'));
    }
}
