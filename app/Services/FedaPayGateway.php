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

    private function configure(): void
    {
        FedaPay::setApiKey((string) config('services.fedapay.secret_key'));
        FedaPay::setEnvironment((string) config('services.fedapay.environment', 'sandbox'));
    }
}