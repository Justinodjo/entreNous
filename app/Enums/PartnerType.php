<?php

namespace App\Enums;

enum PartnerType: string
{
    case Restaurant = 'restaurant';
    case Partner = 'partner';

    public function label(): string
    {
        return match ($this) {
            self::Restaurant => 'Restaurant hôte',
            self::Partner => 'Partenaire',
        };
    }
}
