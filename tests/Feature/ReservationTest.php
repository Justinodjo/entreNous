<?php

namespace Tests\Feature;

use App\Enums\ReservationStatus;
use App\Mail\ReservationReceived;
use App\Models\Dinner;
use App\Models\Reservation;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    private function data(Dinner $dinner, array $override = []): array
    {
        return array_merge($this->spamFields(), [
            'dinner' => $dinner->slug,
            'first_name' => 'Awa',
            'last_name' => 'Koné',
            'job_title' => 'Directrice',
            'company' => 'Clinique Exemple',
            'phone' => '+229 97 00 00 00',
            'email' => 'awa@example.com',
            'challenge' => 'Recruter et fidéliser des infirmiers qualifiés.',
            'dietary_notes' => '',
            'payment_method' => 'mtn_momo',
            'confidentiality' => '1',
        ], $override);
    }

    public function test_a_reservation_is_persisted_with_unique_reference_and_confirmation_page(): void
    {
        Mail::fake();
        $dinner = Dinner::factory()->create(['price_fcfa' => 35000]);

        $response = $this->post(route('reservations.store'), $this->data($dinner));

        $reservation = Reservation::firstOrFail();
        $this->assertSame(sprintf('EN-%04d', $reservation->id), $reservation->reference);
        $this->assertSame(ReservationStatus::Pending, $reservation->status);
        $this->assertSame(35000, $reservation->total_fcfa);
        $response->assertRedirect(route('reservations.show', [$reservation->reference, $reservation->access_token]));

        $this->get(route('reservations.show', [$reservation->reference, $reservation->access_token]))
            ->assertOk()
            ->assertSee('Votre place est réservée')
            ->assertSee($reservation->reference)
            ->assertSee('Montant à régler');

        Mail::assertSent(ReservationReceived::class, fn ($m) => $m->hasTo('awa@example.com'));
    }

    public function test_service_fee_setting_is_added_to_total(): void
    {
        Mail::fake();
        Setting::put('service_fee_fcfa', '1500');
        $dinner = Dinner::factory()->create(['price_fcfa' => 35000]);

        $this->post(route('reservations.store'), $this->data($dinner));

        $this->assertSame(36500, Reservation::firstOrFail()->total_fcfa);
    }

    public function test_validation_errors_are_returned_in_french(): void
    {
        $dinner = Dinner::factory()->create();

        $this->post(route('reservations.store'), $this->data($dinner, ['first_name' => '', 'email' => 'pas-un-email', 'confidentiality' => null]))
            ->assertSessionHasErrors(['first_name', 'email', 'confidentiality']);

        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_invalid_payment_method_is_rejected(): void
    {
        $dinner = Dinner::factory()->create();

        $this->post(route('reservations.store'), $this->data($dinner, ['payment_method' => 'bitcoin']))
            ->assertSessionHasErrors('payment_method');
    }

    public function test_capacity_cannot_be_exceeded(): void
    {
        Mail::fake();
        $dinner = Dinner::factory()->capacity(1)->create();

        $this->post(route('reservations.store'), $this->data($dinner, ['email' => 'un@example.com']))->assertSessionHasNoErrors();
        $this->post(route('reservations.store'), $this->data($dinner, ['email' => 'deux@example.com']))->assertSessionHasErrors('form');

        $this->assertSame(1, Reservation::count());
    }

    public function test_same_email_cannot_book_twice_on_the_same_dinner(): void
    {
        Mail::fake();
        $dinner = Dinner::factory()->create();

        $this->post(route('reservations.store'), $this->data($dinner));
        $this->post(route('reservations.store'), $this->data($dinner))->assertSessionHasErrors('form');

        $this->assertSame(1, Reservation::count());
    }

    public function test_cancelled_reservation_frees_the_seat_and_email(): void
    {
        Mail::fake();
        $dinner = Dinner::factory()->capacity(1)->create();
        Reservation::factory()->cancelled()->create(['dinner_id' => $dinner->id, 'email' => 'awa@example.com']);

        $this->post(route('reservations.store'), $this->data($dinner))->assertSessionHasNoErrors();

        $this->assertSame(1, $dinner->reservations()->active()->count());
    }

    public function test_draft_past_and_unknown_dinners_cannot_be_booked(): void
    {
        $draft = Dinner::factory()->draft()->create();
        $past = Dinner::factory()->past()->create();

        $this->post(route('reservations.store'), $this->data($draft))->assertSessionHasErrors('form');
        $this->post(route('reservations.store'), $this->data($past, ['email' => 'b@example.com']))->assertSessionHasErrors('form');
        $this->post(route('reservations.store'), $this->data($past, ['dinner' => 'inconnu']))->assertSessionHasErrors('dinner');

        $this->assertSame(0, Reservation::count());
    }

    public function test_honeypot_blocks_bots_and_too_fast_submissions(): void
    {
        $dinner = Dinner::factory()->create();

        $this->post(route('reservations.store'), $this->data($dinner, ['website_url' => 'http://spam.example']))
            ->assertSessionHasErrors('form');

        $this->post(route('reservations.store'), $this->data($dinner, ['_t' => Crypt::encryptString((string) now()->timestamp)]))
            ->assertSessionHasErrors('form');

        $payload = $this->data($dinner);
        unset($payload['_t']);
        $this->post(route('reservations.store'), $payload)->assertSessionHasErrors('form');

        $this->assertSame(0, Reservation::count());
    }

    public function test_reservation_page_requires_valid_token(): void
    {
        $reservation = Reservation::factory()->create();

        $this->get(route('reservations.show', [$reservation->reference, 'mauvais-jeton']))->assertNotFound();
        $this->get(route('reservations.show', ['EN-9999', $reservation->access_token]))->assertNotFound();
    }

    public function test_guest_can_cancel_before_deadline(): void
    {
        Setting::put('cancellation_days', '3');
        $dinner = Dinner::factory()->create(['starts_at' => now()->addDays(10)]);
        $reservation = Reservation::factory()->create(['dinner_id' => $dinner->id]);

        $this->post(route('reservations.cancel', [$reservation->reference, $reservation->access_token]))
            ->assertSessionHas('status');

        $this->assertSame(ReservationStatus::Cancelled, $reservation->fresh()->status);
        $this->assertNotNull($reservation->fresh()->cancelled_at);
    }

    public function test_guest_cannot_cancel_after_deadline(): void
    {
        Setting::put('cancellation_days', '3');
        $dinner = Dinner::factory()->create(['starts_at' => now()->addDay()]);
        $reservation = Reservation::factory()->create(['dinner_id' => $dinner->id]);

        $this->post(route('reservations.cancel', [$reservation->reference, $reservation->access_token]))
            ->assertSessionHasErrors('form');

        $this->assertSame(ReservationStatus::Pending, $reservation->fresh()->status);
    }

    public function test_calendar_file_is_downloadable(): void
    {
        $reservation = Reservation::factory()->create();

        $this->get(route('reservations.calendar', [$reservation->reference, $reservation->access_token]))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/calendar; charset=utf-8')
            ->assertSee('BEGIN:VEVENT', false);
    }
}
