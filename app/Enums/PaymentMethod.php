<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case MtnMomo = 'mtn_momo';
    case MoovMoney = 'moov_money';
    case Card = 'card';

    public function label(): string
    {
        return match ($this) {
            self::MtnMomo => 'MTN Mobile Money',
            self::MoovMoney => 'Moov Money',
            self::Card => 'Carte bancaire',
        };
    }
}
