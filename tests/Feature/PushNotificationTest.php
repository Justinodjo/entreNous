<?php

namespace Tests\Feature;

use App\Contracts\PushGateway;
use App\Models\PushSubscription;
use App\Models\Reservation;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Support\FakePushGateway;
use Tests\TestCase;

class PushNotificationTest extends TestCase
{
    use RefreshDatabase;

    private FakePushGateway $gateway;

    protected function setUp(): void
    {
        parent::setUp();

        $this->gateway = new FakePushGateway;
        $this->app->instance(PushGateway::class, $this->gateway);
        Mail::fake();
    }

    private function subscription(string $endpoint = 'https://fcm.googleapis.com/fcm/send/abc'): array
    {
        return ['endpoint' => $endpoint, 'keys' => ['p256dh' => 'BPcMbnWQL5GOYX-key', 'auth' => 'tBHItJI5svbpez-auth']];
    }

    public function test_admin_can_subscribe_and_resubscribing_does_not_duplicate(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->postJson(route('admin.push.store'), $this->subscription())->assertOk();
        $this->actingAs($admin)->postJson(route('admin.push.store'), $this->subscription())->assertOk();

        $this->assertSame(1, PushSubscription::count());
        $this->assertSame(PushSubscription::ADMIN, PushSubscription::first()->audience);
        $this->assertSame($admin->id, PushSubscription::first()->user_id);
    }

    public function test_guests_cannot_subscribe_to_admin_notifications(): void
    {
        $this->postJson(route('admin.push.store'), $this->subscription())->assertUnauthorized();
        $this->assertSame(0, PushSubscription::count());
    }

    public function test_client_subscribes_with_its_reservation_token_only(): void
    {
        $reservation = Reservation::factory()->create();

        $this->postJson(route('reservations.push', [$reservation->reference, 'mauvais-jeton']), $this->subscription())->assertNotFound();
        $this->postJson(route('reservations.push', [$reservation->reference, $reservation->access_token]), $this->subscription())->assertOk();

        $subscription = PushSubscription::firstOrFail();
        $this->assertSame(PushSubscription::CLIENT, $subscription->audience);
        $this->assertSame($reservation->id, $subscription->reservation_id);
    }

    public function test_invalid_subscriptions_are_rejected(): void
    {
        $reservation = Reservation::factory()->create();
        $url = route('reservations.push', [$reservation->reference, $reservation->access_token]);

        $this->postJson($url, ['endpoint' => 'http://insecure.example/x', 'keys' => ['p256dh' => 'a', 'auth' => 'b']])->assertStatus(422);
        $this->postJson($url, ['endpoint' => 'https://fcm.googleapis.com/x'])->assertStatus(422);
    }

    public function test_payment_confirmation_notifies_the_team_and_the_client(): void
    {
        config(['entrenous.admin_notification_email' => 'equipe@example.com']);
        $reservation = Reservation::factory()->create();
        PushSubscription::create(['audience' => 'admin', 'endpoint' => 'https://push.example/admin', 'endpoint_hash' => hash('sha256', 'https://push.example/admin'), 'public_key' => 'k', 'auth_token' => 'a']);
        PushSubscription::create(['audience' => 'client', 'reservation_id' => $reservation->id, 'endpoint' => 'https://push.example/client', 'endpoint_hash' => hash('sha256', 'https://push.example/client'), 'public_key' => 'k', 'auth_token' => 'a']);
        // Abonnement d'un AUTRE client : ne doit rien recevoir.
        $other = Reservation::factory()->create();
        PushSubscription::create(['audience' => 'client', 'reservation_id' => $other->id, 'endpoint' => 'https://push.example/other', 'endpoint_hash' => hash('sha256', 'https://push.example/other'), 'public_key' => 'k', 'auth_token' => 'a']);

        app(NotificationService::class)->paymentConfirmed($reservation->load('dinner'));

        $byEndpoint = collect($this->gateway->sent)->mapWithKeys(fn ($s) => [$s['endpoints'][0] => $s['payload']]);
        $this->assertSame('Paiement reçu', $byEndpoint['https://push.example/admin']['title']);
        $this->assertSame('Place confirmée', $byEndpoint['https://push.example/client']['title']);
        $this->assertStringContainsString($reservation->access_token, $byEndpoint['https://push.example/client']['url']);
        $this->assertFalse($byEndpoint->has('https://push.example/other'));
    }

    public function test_expired_subscriptions_are_removed(): void
    {
        $reservation = Reservation::factory()->create();
        $endpoint = 'https://push.example/gone';
        PushSubscription::create(['audience' => 'client', 'reservation_id' => $reservation->id, 'endpoint' => $endpoint, 'endpoint_hash' => hash('sha256', $endpoint), 'public_key' => 'k', 'auth_token' => 'a']);
        $this->gateway->expired = [$endpoint];

        app(NotificationService::class)->reminder($reservation->load('dinner'));

        $this->assertSame(0, PushSubscription::count());
    }
}