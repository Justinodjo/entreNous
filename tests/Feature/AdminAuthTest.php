<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        foreach (['admin.dashboard', 'admin.dinners.index', 'admin.reservations.index', 'admin.partners.index', 'admin.messages.index', 'admin.faqs.index', 'admin.users.index'] as $route) {
            $this->get(route($route))->assertRedirect(route('admin.login'));
        }
    }

    public function test_login_with_valid_credentials(): void
    {
        $user = User::factory()->admin()->create(['email' => 'chef@example.com']);

        $this->post(route('admin.login.store'), ['email' => 'chef@example.com', 'password' => 'password-de-test-123'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Tableau de bord');
    }

    public function test_login_with_wrong_password_fails(): void
    {
        User::factory()->create(['email' => 'chef@example.com']);

        $this->post(route('admin.login.store'), ['email' => 'chef@example.com', 'password' => 'faux'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_inactive_user_cannot_log_in(): void
    {
        User::factory()->create(['email' => 'off@example.com', 'is_active' => false]);

        $this->post(route('admin.login.store'), ['email' => 'off@example.com', 'password' => 'password-de-test-123'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_failures(): void
    {
        User::factory()->create(['email' => 'chef@example.com']);

        foreach (range(1, 5) as $i) {
            $this->post(route('admin.login.store'), ['email' => 'chef@example.com', 'password' => 'faux']);
        }

        $this->post(route('admin.login.store'), ['email' => 'chef@example.com', 'password' => 'password-de-test-123'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logout(): void
    {
        $this->actingAs(User::factory()->create())->post(route('admin.logout'))->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_user_deactivated_during_session_is_logged_out(): void
    {
        $user = User::factory()->create(['is_active' => false]);

        $this->actingAs($user)->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }
}
