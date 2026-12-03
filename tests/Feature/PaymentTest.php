<?php

namespace Tests\Feature;

use App\Contracts\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Enums\ReservationStatus;
use App\Enums\TransactionStatus;
use App\Mail\AdminNotification;
use App\Mail\ReservationCancelled;
use App\Mail\ReservationConfirmed;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Support\FakeGateway;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    private FakeGateway $gateway;

    protected function setUp(): void
    {
        parent::setUp();

        $this->gateway = new FakeGateway;
        $this->app->instance(PaymentGateway::class, $this->gateway);
        config(['entrenous.admin_notification_email' => 'equipe@example.com']);
        Mail::fake();
    }

    private function webhook(Reservation $reservation, string $signature = 'valid')
    {
        return $this->call('POST', route('webhooks.fedapay'), [], [], [], [
            'HTTP_X_FEDAPAY_SIGNATURE' => $signature,
            'CONTENT_TYPE' => 'application/json',
        ], json_encode(['name' => 'transaction.approved', 'entity' => ['id' => 'tx_'.$reservation->id]]));
    }

    private function startCheckout(Reservation $reservation)
    {
        return $this->post(route('reservations.pay', [$reservation->reference, $reservation->access_token]));
    }

    public function test_checkout_creates_a_pending_payment_and_redirects_to_the_provider(): void
    {
        $reservation = Reservation::factory()->create();

        $this->startCheckout($reservation)->assertRedirect('https://checkout.example/pay/tx_'.$reservation->id);

        $payment = $reservation->payments()->firstOrFail();
        $this->assertSame(TransactionStatus::Pending, $payment->status);
        $this->assertSame(35000, $payment->amount_fcfa);
        $this->assertSame('tx_'.$reservation->id, $payment->provider_transaction_id);
    }

    public function test_checkout_failure_shows_an_error_and_keeps_the_reservation_untouched(): void
    {
        $this->gateway->failCreate = true;
        $reservation = Reservation::factory()->create();

        $this->startCheckout($reservation)
            ->assertRedirect(route('reservations.show', [$reservation->reference, $reservation->access_token]))
            ->assertSessionHasErrors('form');

        $this->assertSame(TransactionStatus::Failed, $reservation->payments()->firstOrFail()->status);
        $this->assertSame(ReservationStatus::Pending, $reservation->fresh()->status);
    }

    public function test_checkout_is_refused_for_cancelled_or_paid_reservations(): void
    {
        $cancelled = Reservation::factory()->cancelled()->create();
        $paid = Reservation::factory()->confirmed()->create();

        $this->startCheckout($cancelled)->assertSessionHasErrors('form');
        $this->startCheckout($paid)->assertSessionHasErrors('form');
        $this->assertSame(0, \App\Models\Payment::count());
    }

    public function test_approved_webhook_confirms_the_reservation_and_sends_mails_once(): void
    {
        $reservation = Reservation::factory()->create();
        $this->startCheckout($reservation);

        $this->webhook($reservation)->assertOk();
        $this->webhook($reservation)->assertOk(); // rejeu : idempotent

        $reservation->refresh();
        $this->assertSame(ReservationStatus::Confirmed, $reservation->status);
        $this->assertSame(PaymentStatus::Paid, $reservation->payment_status);
        $this->assertSame(TransactionStatus::Approved, $reservation->payments()->firstOrFail()->status);

        Mail::assertSent(ReservationConfirmed::class, 1);
        Mail::assertSent(ReservationConfirmed::class, fn ($m) => $m->hasTo($reservation->email));
        Mail::assertSent(AdminNotification::class, fn ($m) => $m->hasTo('equipe@example.com'));
    }

    public function test_webhook_with_invalid_signature_is_rejected_and_changes_nothing(): void
    {
        $reservation = Reservation::factory()->create();
        $this->startCheckout($reservation);

        $this->webhook($reservation, 'forged')->assertStatus(400);

        $this->assertSame(ReservationStatus::Pending, $reservation->fresh()->status);
        Mail::assertNothingSent();
    }

    public function test_status_is_read_from_the_provider_not_from_the_webhook_payload(): void
    {
        $this->gateway->status = 'pending';
        $reservation = Reservation::factory()->create();
        $this->startCheckout($reservation);

        $this->webhook($reservation)->assertOk(); // le webhook dit « approved », le prestataire dit « pending »

        $this->assertSame(ReservationStatus::Pending, $reservation->fresh()->status);
        Mail::assertNothingSent();
    }

    public function test_amount_mismatch_goes_to_review_without_confirming(): void
    {
        $this->gateway->amount = 1000;
        $reservation = Reservation::factory()->create();
        $this->startCheckout($reservation);

        $this->webhook($reservation)->assertOk();

        $this->assertSame(TransactionStatus::Review, $reservation->payments()->firstOrFail()->status);
        $this->assertSame(ReservationStatus::Pending, $reservation->fresh()->status);
        Mail::assertNotSent(ReservationConfirmed::class);
        Mail::assertSent(AdminNotification::class);
    }

    public function test_payment_on_a_cancelled_reservation_alerts_the_team_without_confirming(): void
    {
        $reservation = Reservation::factory()->create();
        $this->startCheckout($reservation);
        $reservation->update(['status' => ReservationStatus::Cancelled, 'cancelled_at' => now()]);

        $this->webhook($reservation)->assertOk();

        $reservation->refresh();
        $this->assertSame(ReservationStatus::Cancelled, $reservation->status);
        $this->assertSame(PaymentStatus::Paid, $reservation->payment_status);
        Mail::assertNotSent(ReservationConfirmed::class);
        Mail::assertSent(AdminNotification::class, fn ($m) => str_contains($m->heading, 'Remboursement'));
    }

    public function test_customer_return_syncs_the_status_and_redirects_to_the_reservation(): void
    {
        $reservation = Reservation::factory()->create();
        $this->startCheckout($reservation);

        $this->get(route('payments.return', [$reservation->reference, $reservation->access_token]))
            ->assertRedirect(route('reservations.show', [$reservation->reference, $reservation->access_token]))
            ->assertSessionHas('status');

        $this->assertSame(ReservationStatus::Confirmed, $reservation->fresh()->status);
    }

    public function test_declined_payment_shows_an_error_and_allows_a_new_attempt(): void
    {
        $this->gateway->status = 'declined';
        $reservation = Reservation::factory()->create();
        $this->startCheckout($reservation);

        $this->get(route('payments.return', [$reservation->reference, $reservation->access_token]))
            ->assertSessionHasErrors('form');

        $this->assertSame(TransactionStatus::Declined, $reservation->payments()->firstOrFail()->status);
        $this->startCheckout($reservation)->assertRedirect(); // nouvelle tentative possible
        $this->assertSame(2, $reservation->payments()->count());
    }

    public function test_wrong_token_cannot_start_or_read_a_payment(): void
    {
        $reservation = Reservation::factory()->create();

        $this->post(route('reservations.pay', [$reservation->reference, 'mauvais-jeton']))->assertNotFound();
        $this->get(route('payments.return', [$reservation->reference, 'mauvais-jeton']))->assertNotFound();
    }

    public function test_confirmation_page_offers_online_payment_only_while_unpaid(): void
    {
        $pending = Reservation::factory()->create();
        $paid = Reservation::factory()->confirmed()->create();

        $this->get(route('reservations.show', [$pending->reference, $pending->access_token]))->assertSee('Payer maintenant');
        $this->get(route('reservations.show', [$paid->reference, $paid->access_token]))->assertDontSee('Payer maintenant');
    }

    public function test_unpaid_reservations_expire_but_paid_or_recent_ones_do_not(): void
    {
        config(['entrenous.defaults.payment_hold_hours' => 48]);
        $old = Reservation::factory()->create(['created_at' => now()->subHours(60)]);
        $recent = Reservation::factory()->create(['created_at' => now()->subHours(5)]);
        $paid = Reservation::factory()->confirmed()->create(['created_at' => now()->subHours(60)]);

        $this->artisan('reservations:expire-unpaid')->assertSuccessful();

        $this->assertSame(ReservationStatus::Cancelled, $old->fresh()->status);
        $this->assertSame(ReservationStatus::Pending, $recent->fresh()->status);
        $this->assertSame(ReservationStatus::Confirmed, $paid->fresh()->status);
        Mail::assertSent(ReservationCancelled::class, 1);
    }

    public function test_admin_manual_payment_also_sends_the_confirmation_mail(): void
    {
        $reservation = Reservation::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.reservations.paid', $reservation))
            ->assertRedirect();

        Mail::assertSent(ReservationConfirmed::class, fn ($m) => $m->hasTo($reservation->email));
    }
}