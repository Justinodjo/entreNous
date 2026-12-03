<?php

namespace App\Support;

/**
 * Normalise un numéro de téléphone au format international E.164.
 * Numéros béninois : depuis la migration à 10 chiffres, le format national est « 01 » + 8 chiffres
 * (ex. 97 00 00 00 → +229 01 97 00 00 00). Les numéros étrangers saisis avec « + » sont conservés.
 */
class PhoneNumber
{
    public static function toE164(?string $raw): ?string
    {
        $raw = trim((string) $raw);

        if ($raw === '') {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $raw);
        $international = str_starts_with($raw, '+') || str_starts_with($raw, '00');

        if (str_starts_with($raw, '00')) {
            $digits = substr($digits, 2);
        }

        if ($international) {
            if (str_starts_with($digits, '229')) {
                return self::benin(substr($digits, 3));
            }

            return strlen($digits) >= 8 && strlen($digits) <= 15 ? '+'.$digits : null;
        }

        // Sans indicatif : numéro béninois, avec ou sans « 229 » collé devant.
        if (str_starts_with($digits, '229') && strlen($digits) > 10) {
            return self::benin(substr($digits, 3));
        }

        return self::benin($digits);
    }

    private static function benin(string $national): ?string
    {
        if (strlen($national) === 8) {
            return '+229'.'01'.$national;
        }

        if (strlen($national) === 10 && str_starts_with($national, '01')) {
            return '+229'.$national;
        }

        return null;
    }
}