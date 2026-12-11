<?php

namespace Tests\Support;

use App\Contracts\PaymentGateway;
use App\Exceptions\InvalidWebhookException;
use App\Models\Reservation;

/** Passerelle simulée : aucun appel réseau, statut et montant pilotés par le test. */
class FakeGateway implements PaymentGateway
{
    public string $status = 'approved';

    public ?int $amount = null;

    public bool $failCreate = false;

    public string $environment = 'sandbox';

    public function environment(): string
    {
        return $this->environment;
    }

    public function createCheckout(Reservation $reservation, string $callbackUrl): array
    {
        if ($this->failCreate) {
            throw new \RuntimeException('API indisponible');
        }

        return ['id' => 'tx_'.$reservation->id, 'url' => 'https://checkout.example/pay/tx_'.$reservation->id];
    }

    public function retrieve(string $transactionId): array
    {
        $reservationId = (int) str_replace('tx_', '', $transactionId);
        $reservation = Reservation::findOrFail($reservationId);

        return ['status' => $this->status, 'amount' => $this->amount ?? $reservation->total_fcfa];
    }

    public function parseWebhook(string $payload, ?string $signature): array
    {
        if ($signature !== 'valid') {
            throw new InvalidWebhookException('Signature invalide.');
        }

        $data = json_decode($payload, true);

        return ['event' => $data['name'] ?? '', 'transaction_id' => $data['entity']['id'] ?? null];
    }
}