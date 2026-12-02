<?php

namespace App\Enums;

enum ReservationStatus: string
{
    case Pending = 'pending';       // place retenue, paiement non encore reçu
    case Confirmed = 'confirmed';   // paiement reçu et validé par l'équipe
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'En attente de paiement',
            self::Confirmed => 'Confirmée',
            self::Cancelled => 'Annulée',
        };
    }

    /** Statuts qui occupent une place à la table. */
    public static function active(): array
    {
        return [self::Pending, self::Confirmed];
    }
}
