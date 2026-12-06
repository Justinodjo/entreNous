<?php

namespace Tests\Feature;

use App\Models\Dinner;
use App\Models\Reservation;
use App\Models\Sector;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\SectorSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/** Retours du client : rubrique masquée, early bird, calendrier de la saison, secteurs, pied de page, 15 places. */
class ClientFeedbackTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_testimonials_section_is_hidden_by_default_and_can_be_switched_on(): void
    {
        $this->get(route('testimonials.index'))->assertNotFound();
        $this->get(route('testimonials.create'))->assertNotFound();
        $this->get(route('home'))->assertDontSee('Ils étaient à table');

        Setting::put('testimonials_enabled', '1');

        $this->get(route('testimonials.index'))->assertOk();
        $this->get(route('home'))->assertSee('Ils étaient à table');
    }

    public function test_early_bird_price_applies_until_the_end_of_the_deadline_day_then_normal_price(): void
    {
        $dinner = Dinner::factory()->create([
            'price_fcfa' => 60000, 'early_bird_price_fcfa' => 50000, 'early_bird_until' => '2026-12-31',
        ]);

        Carbon::setTestNow(Carbon::parse('2026-12-31 22:30', 'Africa/Porto-Novo'));
        $this->assertTrue($dinner->earlyBirdActive());
        $this->assertSame(50000, $dinner->currentPrice());
        $this->get(route('dinners.show', $dinner))->assertSee('50 000')->assertSee('early bird');

        Carbon::setTestNow(Carbon::parse('2027-01-01 00:30', 'Africa/Porto-Novo'));
        $this->assertFalse($dinner->fresh()->earlyBirdActive());
        $this->assertSame(60000, $dinner->fresh()->currentPrice());
    }

    public function test_reservation_freezes_the_price_of_the_day(): void
    {
        Mail::fake();
        $dinner = Dinner::factory()->create([
            'price_fcfa' => 60000, 'early_bird_price_fcfa' => 50000, 'early_bird_until' => now()->addDays(5)->toDateString(),
        ]);

        $this->post(route('reservations.store'), $this->spamFields() + [
            'dinner' => $dinner->slug, 'first_name' => 'Awa', 'last_name' => 'Koné', 'job_title' => 'DG', 'company' => 'Acme',
            'phone' => '+229 97 00 00 00', 'email' => 'awa@example.com', 'challenge' => 'Fidéliser les bons profils.',
            'payment_method' => 'mtn_momo', 'confidentiality' => '1',
        ])->assertRedirect();

        $reservation = Reservation::firstOrFail();
        $this->assertSame(50000, $reservation->price_fcfa);
        $this->assertSame(50000 + $reservation->service_fee_fcfa, $reservation->total_fcfa);

        // Le tarif change ensuite : la réservation déjà faite garde son prix.
        $dinner->update(['early_bird_until' => now()->subDay()->toDateString()]);
        $this->assertSame(60000, $dinner->fresh()->currentPrice());
        $this->assertSame(50000, $reservation->fresh()->price_fcfa);
    }

    public function test_early_bird_validation_in_admin(): void
    {
        $admin = User::factory()->admin()->create();
        $dinner = Dinner::factory()->create(['price_fcfa' => 60000]);
        $base = [
            'sector_id' => $dinner->sector_id, 'title' => 'Les communicants', 'title_accent' => 'à table',
            'starts_at' => '2027-01-30T19:30', 'capacity' => 15, 'price_fcfa' => 60000, 'status' => 'published',
        ];

        // Prix early bird supérieur au prix normal, ou sans date : refusé.
        $this->actingAs($admin)->put(route('admin.dinners.update', $dinner), $base + ['early_bird_price_fcfa' => 70000, 'early_bird_until' => '2026-12-31'])
            ->assertSessionHasErrors('early_bird_price_fcfa');
        $this->actingAs($admin)->put(route('admin.dinners.update', $dinner), $base + ['early_bird_price_fcfa' => 50000])
            ->assertSessionHasErrors('early_bird_until');

        $this->actingAs($admin)->put(route('admin.dinners.update', $dinner), $base + ['early_bird_price_fcfa' => 50000, 'early_bird_until' => '2026-12-31'])
            ->assertSessionHasNoErrors();
        $this->assertSame(50000, $dinner->fresh()->early_bird_price_fcfa);
    }

    public function test_season_calendar_lists_editions_and_links_to_published_dinners(): void
    {
        Carbon::setTestNow('2026-12-10 10:00:00');
        $communication = Sector::factory()->create(['slug' => 'communication', 'name' => 'Communication']);
        $dinner = Dinner::factory()->create(['sector_id' => $communication->id, 'starts_at' => '2027-01-30 19:30:00']);

        $response = $this->get(route('dinners.index'));

        $response->assertOk()
            ->assertSee('Le calendrier')
            ->assertSee('Janvier 2027')
            ->assertSee('Samedi 30 janvier · 19 h 30')
            ->assertSee('Spécial cadres dirigeants')
            ->assertSee('Date communiquée prochainement')
            ->assertSee(route('dinners.show', $dinner));
    }

    public function test_sectors_order_and_new_sector_after_seeding(): void
    {
        $this->seed(SectorSeeder::class);

        $slugs = Sector::ordered()->pluck('slug');
        $this->assertSame('communication', $slugs->first());
        $this->assertSame('cadres-dirigeants', $slugs->last());
        $this->assertSame('entrepreneurs', $slugs->get($slugs->count() - 2));
    }

    public function test_footer_shows_instagram_and_facebook_icons_when_configured(): void
    {
        $this->get(route('home'))->assertDontSee('aria-label="Facebook"', false);

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'cancellation_days' => 3, 'service_fee_fcfa' => 0,
            'social_instagram' => 'https://instagram.com/entrenous', 'social_facebook' => 'https://facebook.com/entrenous',
            'testimonials_enabled' => '0',
        ])->assertSessionHasNoErrors();

        $this->get(route('home'))
            ->assertSee('aria-label="Instagram"', false)
            ->assertSee('aria-label="Facebook"', false)
            ->assertSee('https://facebook.com/entrenous', false);
    }

    public function test_tables_are_of_fifteen(): void
    {
        $this->assertSame(15, config('entrenous.default_capacity'));
        $this->get(route('dinners.index'))->assertSee('quinze places par table');
        $this->get(route('partners.index'))->assertSee('15 convives');
    }
}