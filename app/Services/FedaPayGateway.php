<?php

namespace App\Services;

use App\Contracts\PaymentGateway;
use App\Exceptions\InvalidWebhookException;
use App\Models\Reservation;
use FedaPay\Error\SignatureVerification;
use FedaPay\FedaPay;
use FedaPay\Transaction;
use FedaPay\Webhook;
use UnexpectedValueException;

/**
 * Passerelle FedaPay (MTN MoMo, Moov Money, cartes) via la bibliothèque officielle fedapay/fedapay-php.
 * Le client saisit son opérateur et son numéro sur la page de paiement hébergée par FedaPay :
 * aucune donnée de paiement ne transite par ce serveur.
 */
class FedaPayGateway implements PaymentGateway
{
    public function createCheckout(Reservation $reservation, string $callbackUrl): array
    {
        $this->configure();

        $reservation->loadMissing('dinner');

        $transaction = Transaction::create([
            'description' => 'Réservation '.$reservation->reference.' · '.$reservation->dinner->title,
            'amount' => $reservation->total_fcfa,
            'currency' => ['iso' => 'XOF'],
            'callback_url' => $callbackUrl,
            'customer' => [
                'firstname' => $reservation->first_name,
                'lastname' => $reservation->last_name,
                'email' => $reservation->email,
            ],
        ]);

        $token = $transaction->generateToken();

        return ['id' => (string) $transaction->id, 'url' => $token->url];
    }

    public function retrieve(string $transactionId): array
    {
        $this->configure();

        $transaction = Transaction::retrieve($transactionId);

        return ['status' => (string) $transaction->status, 'amount' => (int) round((float) $transaction->amount)];
    }

    public function parseWebhook(string $payload, ?string $signature): array
    {
        if (! $signature) {
            throw new InvalidWebhookException('Signature absente.');
        }

        try {
            $event = Webhook::constructEvent($payload, $signature, (string) config('services.fedapay.webhook_secret'));
        } catch (UnexpectedValueException|SignatureVerification $e) {
            throw new InvalidWebhookException($e->getMessage(), 0, $e);
        }

        $id = $event->entity->id ?? null;

        return ['event' => (string) $event->name, 'transaction_id' => $id !== null ? (string) $id : null];
    }

    /**
     * La clé secrète fait foi : « sk_live_… » ne fonctionne qu'en live, « sk_sandbox_… » qu'en sandbox.
     * À défaut (clé inhabituelle), on suit FEDAPAY_ENVIRONMENT (« live » ou « production »), sinon sandbox.
     */
    public function environment(): string
    {
        $key = $this->secretKey();

        if (str_starts_with($key, 'sk_live_')) {
            return 'live';
        }

        if (str_starts_with($key, 'sk_sandbox_')) {
            return 'sandbox';
        }

        return in_array(strtolower(trim((string) config('services.fedapay.environment'))), ['live', 'production'], true) ? 'live' : 'sandbox';
    }

    private function secretKey(): string
    {
        return trim((string) config('services.fedapay.secret_key'), " \t\n\r\0\x0B\"'");
    }

    private function configure(): void
    {
        FedaPay::setApiKey($this->secretKey());
        FedaPay::setEnvironment($this->environment());
    }
}