<?php

namespace App\Enums;

/** Statut d'une tentative de paiement en ligne (table « payments »). */
enum TransactionStatus: string
{
    case Pending = 'pending';     // créée, en attente de la décision du client
    case Approved = 'approved';   // paiement reçu
    case Declined = 'declined';   // refusé (solde, code erroné…)
    case Canceled = 'canceled';   // abandonné par le client
    case Failed = 'failed';       // création impossible côté prestataire
    case Review = 'review';       // à vérifier manuellement (montant inattendu…)

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'En cours',
            self::Approved => 'Approuvé',
            self::Declined => 'Refusé',
            self::Canceled => 'Abandonné',
            self::Failed => 'Échec technique',
            self::Review => 'À vérifier',
        };
    }
}