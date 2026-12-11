<?php

namespace Tests\Feature;

use App\Contracts\PaymentGateway;
use App\Models\Payment;
use App\Models\Reservation;
use App\Services\FedaPayGateway;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\FakeGateway;
use Tests\TestCase;

/** Passage sandbox → live : la clé fait foi, et les paiements d'un environnement ne se mélangent jamais avec l'autre. */
class FedaPayEnvironmentTest extends TestCase
{
    use RefreshDatabase;

    private function environmentFor(?string $key, ?string $setting): string
    {
        config(['services.fedapay.secret_key' => $key, 'services.fedapay.environment' => $setting]);

        return (new FedaPayGateway)->environment();
    }

    public function test_the_secret_key_decides_the_environment(): void
    {
        // Une clé live l'emporte même si FEDAPAY_ENVIRONMENT dit encore « sandbox » (le cas du bug signalé).
        $this->assertSame('live', $this->environmentFor('sk_live_abcdef123456', 'sandbox'));
        $this->assertSame('live', $this->environmentFor('"sk_live_abcdef123456" ', null));
        $this->assertSame('sandbox', $this->environmentFor('sk_sandbox_abcdef123456', 'live'));
    }

    public function test_unusual_keys_follow_the_environment_setting_and_default_to_sandbox(): void
    {
        $this->assertSame('live', $this->environmentFor('autre_cle', 'live'));
        $this->assertSame('live', $this->environmentFor('autre_cle', 'Production'));
        $this->assertSame('sandbox', $this->environmentFor('autre_cle', 'sandbox'));
        $this->assertSame('sandbox', $this->environmentFor(null, null));
    }

    public function test_new_payments_remember_their_environment_and_live_ignores_sandbox_transactions(): void
    {
        $gateway = new FakeGateway;
        $this->app->instance(PaymentGateway::class, $gateway);
        $reservation = Reservation::factory()->create();

        // Paiement d'essai créé en sandbox, avec le numéro de transaction tx_N.
        $url = app(PaymentService::class)->startCheckout($reservation);
        $this->assertNotEmpty($url);
        $sandbox = Payment::firstOrFail();
        $this->assertSame('sandbox', $sandbox->environment);

        // Passage en live : le même numéro de transaction ne doit PAS être relu ni confirmé.
        $gateway->environment = 'live';
        $this->assertNull(app(PaymentService::class)->syncFromProvider($sandbox->provider_transaction_id));
        $this->assertSame('pending', $reservation->fresh()->status->value);

        // Un nouveau paiement live avec le même numéro est possible (unicité par environnement).
        app(PaymentService::class)->startCheckout($reservation);
        $this->assertSame(2, Payment::count());
        $this->assertSame(1, Payment::where('environment', 'live')->count());
    }
}