<?php

namespace App\Enums;

enum MessageSource: string
{
    case Contact = 'contact';
    case Partners = 'partenaires';

    public function label(): string
    {
        return match ($this) {
            self::Contact => 'Page Contact',
            self::Partners => 'Page Partenaires',
        };
    }
}
