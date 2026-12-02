<?php

namespace App\Exceptions;

use RuntimeException;

/** Erreur métier levée lors d'une réservation ou d'une annulation (message affichable à l'utilisateur). */
class ReservationException extends RuntimeException
{
    public static function notBookable(): self
    {
        return new self('Ce dîner n\'est plus ouvert à la réservation.');
    }

    public static function full(): self
    {
        return new self('Ce dîner est complet. Vous pouvez rejoindre la liste d\'attente.');
    }

    public static function duplicate(): self
    {
        return new self('Une réservation existe déjà pour cette adresse e-mail sur ce dîner.');
    }

    public static function cancellationClosed(int $days): self
    {
        return new self("L'annulation en ligne n'est plus possible : elle est ouverte jusqu'à {$days} jour(s) avant le dîner. Contactez-nous.");
    }
}
