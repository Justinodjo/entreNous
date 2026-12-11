<?php

namespace App\Contracts;

use App\Exceptions\InvalidWebhookException;
use App\Models\Reservation;

/** Passerelle de paiement en ligne (implémentation actuelle : FedaPay). */
interface PaymentGateway
{
    /** Environnement réellement utilisé : « sandbox » (tests) ou « live » (vrais paiements). */
    public function environment(): string;

    /**
     * Crée une transaction et renvoie son identifiant ainsi que l'URL de la page de paiement hébergée.
     *
     * @return array{id: string, url: string}
     */
    public function createCheckout(Reservation $reservation, string $callbackUrl): array;

    /**
     * Interroge le prestataire : c'est la SEULE source de vérité pour le statut et le montant.
     *
     * @return array{status: string, amount: int}
     */
    public function retrieve(string $transactionId): array;

    /**
     * Vérifie la signature d'un webhook et en extrait l'identifiant de transaction concerné.
     *
     * @return array{event: string, transaction_id: string|null}
     *
     * @throws InvalidWebhookException
     */
    public function parseWebhook(string $payload, ?string $signature): array;
}