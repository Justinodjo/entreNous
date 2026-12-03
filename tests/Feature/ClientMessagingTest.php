<?php

namespace Tests\Feature;

use App\Models\Dinner;
use App\Models\OutboundMessage;
use App\Models\Reservation;
use App\Services\ClientMessenger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ClientMessagingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.messaging.enabled' => true,
            'services.messaging.strategy' => 'fallback',
            'services.whatsapp.token' => 'wa-token',
            'services.whatsapp.phone_number_id' => '1234567890',
            'services.twilio.sid' => 'AC123',
            'services.twilio.token' => 'secret',
            'services.twilio.from' => '+15005550006',
        ]);
    }

    private function reservation(array $attributes = []): Reservation
    {
        return Reservation::factory()->confirmed()->create($attributes + ['contact_consent' => true, 'phone' => '+229 97 00 00 00']);
    }

    private function fakeProviders(int $whatsappStatus = 200): void
    {
        Http::fake([
            'graph.facebook.com/*' => Http::response(['messages' => [['id' => 'wamid.1']]], $whatsappStatus),
            'api.twilio.com/*' => Http::response(['sid' => 'SM1'], 201),
        ]);
    }

    public function test_whatsapp_is_used_first_and_sms_is_skipped_when_it_succeeds(): void
    {
        $this->fakeProviders();
        $reservation = $this->reservation();

        app(ClientMessenger::class)->paymentConfirmed($reservation);

        Http::assertSentCount(1);
        Http::assertSent(fn ($r) => str_contains($r->url(), 'graph.facebook.com/v21.0/1234567890/messages')
            && $r['to'] === '2290197000000'
            && $r['template']['name'] === 'reservation_confirmee'
            && $r['template']['components'][0]['parameters'][4]['text'] === $reservation->reference);
        $this->assertSame(['whatsapp:sent'], OutboundMessage::all()->map(fn ($m) => $m->channel.':'.$m->status)->all());
    }

    public function test_sms_is_the_fallback_when_whatsapp_fails(): void
    {
        $this->fakeProviders(400);
        $reservation = $this->reservation();

        app(ClientMessenger::class)->paymentConfirmed($reservation);

        Http::assertSent(fn ($r) => str_contains($r->url(), 'api.twilio.com') && $r['To'] === '+2290197000000'
            && str_contains($r['Body'], $reservation->reference) && ! preg_match('/[^\x20-\x7E]/', $r['Body']));
        $this->assertEqualsCanonicalizing(['whatsapp:failed', 'sms:sent'], OutboundMessage::all()->map(fn ($m) => $m->channel.':'.$m->status)->all());
    }

    public function test_both_strategy_sends_on_both_channels(): void
    {
        config(['services.messaging.strategy' => 'both']);
        $this->fakeProviders();

        app(ClientMessenger::class)->paymentConfirmed($this->reservation());

        Http::assertSentCount(2);
    }

    public function test_nothing_is_sent_without_consent_or_with_an_invalid_number_or_when_disabled(): void
    {
        $this->fakeProviders();
        $messenger = app(ClientMessenger::class);

        $messenger->paymentConfirmed($this->reservation(['contact_consent' => false]));
        $messenger->paymentConfirmed($this->reservation(['phone' => '12']));

        config(['services.messaging.enabled' => false]);
        $messenger->paymentConfirmed($this->reservation());

        Http::assertNothingSent();
        $this->assertSame(0, OutboundMessage::count());
    }

    public function test_unconfigured_whatsapp_goes_straight_to_sms(): void
    {
        config(['services.whatsapp.token' => null]);
        $this->fakeProviders();

        app(ClientMessenger::class)->cancelled($this->reservation());

        Http::assertSentCount(1);
        Http::assertSent(fn ($r) => str_contains($r->url(), 'api.twilio.com'));
    }

    public function test_reminders_are_sent_once_to_confirmed_guests_of_imminent_dinners(): void
    {
        $this->fakeProviders();
        Mail::fake();
        $due = $this->reservation(['dinner_id' => Dinner::factory()->create(['starts_at' => now()->addHours(12)])->id]);
        $later = $this->reservation(['dinner_id' => Dinner::factory()->create(['starts_at' => now()->addDays(3)])->id]);

        $this->artisan('reservations:send-reminders')->assertSuccessful();
        $this->artisan('reservations:send-reminders')->assertSuccessful(); // pas de doublon

        $this->assertNotNull($due->fresh()->reminder_sent_at);
        $this->assertNull($later->fresh()->reminder_sent_at);
        Http::assertSentCount(1);
        Http::assertSent(fn ($r) => $r['template']['name'] === 'rappel_diner');
    }

    public function test_reservation_form_stores_the_messaging_consent(): void
    {
        Mail::fake();
        $dinner = Dinner::factory()->create(['starts_at' => now()->addDays(10)]);

        $this->post(route('reservations.store'), $this->spamFields() + [
            'dinner' => $dinner->slug, 'first_name' => 'Awa', 'last_name' => 'Koné', 'job_title' => 'DG', 'company' => 'Acme',
            'phone' => '+229 97 00 00 00', 'email' => 'awa@example.com', 'challenge' => 'Fidéliser les bons profils.',
            'payment_method' => 'mtn_momo', 'confidentiality' => '1', 'contact_consent' => '1',
        ])->assertRedirect();

        $this->assertTrue(Reservation::firstOrFail()->contact_consent);
    }
}