<?php

namespace Tests\Feature;

use App\Mail\ReservationConfirmed;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Pass d'entrée : page web + QR code, PDF, validation à l'accueil. */
class PassTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        if (! class_exists(\BaconQrCode\Encoder\Encoder::class) || ! class_exists(\Dompdf\Dompdf::class)) {
            $this->markTestSkipped('Lancez : composer require bacon/bacon-qr-code dompdf/dompdf');
        }
    }

    private function passUrl(Reservation $reservation, string $route = 'reservations.pass'): string
    {
        return route($route, [$reservation->reference, $reservation->access_token]);
    }

    public function test_pass_page_shows_the_qr_code_and_the_pdf_link_for_a_paid_reservation(): void
    {
        $reservation = Reservation::factory()->confirmed()->create();

        $this->get($this->passUrl($reservation))
            ->assertOk()
            ->assertSee($reservation->reference)
            ->assertSee('<svg', false)
            ->assertSee($this->passUrl($reservation, 'reservations.pass.pdf'), false);
    }

    public function test_pass_is_not_available_before_payment_or_after_cancellation(): void
    {
        $pending = Reservation::factory()->create();
        $cancelled = Reservation::factory()->cancelled()->create();

        $this->get($this->passUrl($pending))->assertRedirect(route('reservations.show', [$pending->reference, $pending->access_token]))->assertSessionHasErrors('form');
        $this->get($this->passUrl($cancelled))->assertRedirect()->assertSessionHasErrors('form');
        $this->get($this->passUrl($pending, 'reservations.pass.pdf'))->assertRedirect()->assertSessionHasErrors('form');
    }

    public function test_pass_requires_the_reservation_token(): void
    {
        $reservation = Reservation::factory()->confirmed()->create();

        $this->get(route('reservations.pass', [$reservation->reference, 'mauvais-jeton']))->assertNotFound();
        $this->get(route('reservations.pass.pdf', [$reservation->reference, 'mauvais-jeton']))->assertNotFound();
    }

    public function test_pdf_is_a_downloadable_pdf_file(): void
    {
        $reservation = Reservation::factory()->confirmed()->create();

        $response = $this->get($this->passUrl($reservation, 'reservations.pass.pdf'));

        $response->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString('pass-'.$reservation->reference.'.pdf', $response->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_pass_code_is_created_once_and_points_to_the_admin_check_in(): void
    {
        $reservation = Reservation::factory()->confirmed()->create();

        $code = $reservation->ensurePassCode();

        $this->assertSame(32, strlen($code));
        $this->assertSame($code, $reservation->fresh()->ensurePassCode());
        $this->assertSame(route('admin.checkin.show', $code), $reservation->fresh()->checkInUrl());
    }

    public function test_check_in_requires_an_admin_login(): void
    {
        $reservation = Reservation::factory()->confirmed()->create();
        $code = $reservation->ensurePassCode();

        $this->get(route('admin.checkin.show', $code))->assertRedirect();
        $this->post(route('admin.checkin.store', $code))->assertRedirect();
        $this->assertNull($reservation->fresh()->checked_in_at);
    }

    public function test_admin_validates_an_entry_once(): void
    {
        $reservation = Reservation::factory()->confirmed()->create();
        $code = $reservation->ensurePassCode();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.checkin.show', $code))
            ->assertOk()->assertSee('Pass valide')->assertSee("Valider l'entrée", false);

        $this->actingAs($admin)->post(route('admin.checkin.store', $code))->assertRedirect(route('admin.checkin.show', $code));
        $firstTime = $reservation->fresh()->checked_in_at;
        $this->assertNotNull($firstTime);

        $this->travel(5)->minutes();
        $this->actingAs($admin)->post(route('admin.checkin.store', $code));
        $this->assertTrue($firstTime->equalTo($reservation->fresh()->checked_in_at));

        $this->actingAs($admin)->get(route('admin.checkin.show', $code))->assertSee('Déjà validé');
    }

    public function test_cancelled_or_unpaid_passes_are_refused_at_check_in(): void
    {
        $admin = User::factory()->admin()->create();
        $cancelled = Reservation::factory()->cancelled()->create(['pass_code' => str_repeat('a', 32)]);
        $unpaid = Reservation::factory()->create(['pass_code' => str_repeat('b', 32)]);

        $this->actingAs($admin)->get(route('admin.checkin.show', $cancelled->pass_code))->assertSee('Pass non valide')->assertSee('Réservation annulée');
        $this->actingAs($admin)->get(route('admin.checkin.show', $unpaid->pass_code))->assertSee('Paiement non reçu');

        $this->actingAs($admin)->post(route('admin.checkin.store', $unpaid->pass_code));
        $this->assertNull($unpaid->fresh()->checked_in_at);
    }

    public function test_unknown_pass_code_is_a_404_for_admins(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get(route('admin.checkin.show', str_repeat('z', 32)))->assertNotFound();
    }

    public function test_confirmation_mail_and_page_link_to_the_pass(): void
    {
        $paid = Reservation::factory()->confirmed()->create();
        $pending = Reservation::factory()->create();

        (new ReservationConfirmed($paid))->assertSeeInHtml($this->passUrl($paid), false);

        $this->get(route('reservations.show', [$paid->reference, $paid->access_token]))->assertSee('Voir mon pass');
        $this->get(route('reservations.show', [$pending->reference, $pending->access_token]))->assertDontSee('Voir mon pass');
    }
}