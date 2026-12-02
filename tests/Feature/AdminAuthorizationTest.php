<?php

namespace Tests\Feature;

use App\Models\Dinner;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_cannot_access_users_or_settings(): void
    {
        $manager = User::factory()->create();

        $this->actingAs($manager)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($manager)->get(route('admin.users.create'))->assertForbidden();
        $this->actingAs($manager)->get(route('admin.settings.edit'))->assertForbidden();
        $this->actingAs($manager)->put(route('admin.settings.update'), [])->assertForbidden();
    }

    public function test_manager_cannot_delete_dinners_or_reservations(): void
    {
        $manager = User::factory()->create();
        $dinner = Dinner::factory()->create();
        $reservation = Reservation::factory()->create();

        $this->actingAs($manager)->delete(route('admin.dinners.destroy', $dinner))->assertForbidden();
        $this->actingAs($manager)->delete(route('admin.reservations.destroy', $reservation))->assertForbidden();

        $this->assertModelExists($dinner);
        $this->assertModelExists($reservation);
    }

    public function test_manager_can_work_on_dinners_and_reservations(): void
    {
        $manager = User::factory()->create();

        $this->actingAs($manager)->get(route('admin.dinners.index'))->assertOk();
        $this->actingAs($manager)->get(route('admin.reservations.index'))->assertOk();
    }

    public function test_admin_can_access_everything(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (['admin.users.index', 'admin.settings.edit', 'admin.dinners.index', 'admin.partners.index', 'admin.faqs.index'] as $route) {
            $this->actingAs($admin)->get(route($route))->assertOk();
        }
    }

    public function test_admin_cannot_delete_or_demote_own_account(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))->assertForbidden();

        $this->actingAs($admin)->put(route('admin.users.update', $admin), [
            'name' => $admin->name, 'email' => $admin->email, 'role' => 'manager', 'is_active' => '1',
        ])->assertSessionHasErrors('form');

        $this->assertTrue($admin->fresh()->isAdmin());
    }
}
