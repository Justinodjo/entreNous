<?php

namespace Tests\Unit;

use App\Support\PhoneNumber;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PhoneNumberTest extends TestCase
{
    #[DataProvider('numbers')]
    public function test_normalisation_e164(?string $input, ?string $expected): void
    {
        $this->assertSame($expected, PhoneNumber::toE164($input));
    }

    public static function numbers(): array
    {
        return [
            'béninois à 8 chiffres' => ['97 00 00 00', '+2290197000000'],
            'avec +229 et 8 chiffres' => ['+229 97 00 00 00', '+2290197000000'],
            'format 10 chiffres national' => ['01 97 00 00 00', '+2290197000000'],
            'avec +229 et 10 chiffres' => ['+229 01 97 00 00 00', '+2290197000000'],
            '00229 collé' => ['00229 97000000', '+2290197000000'],
            '229 sans plus' => ['22997000000', '+2290197000000'],
            'étranger conservé' => ['+33 6 12 34 56 78', '+33612345678'],
            'vide' => ['', null],
            'null' => [null, null],
            'trop court' => ['1234', null],
            'lettres' => ['abc', null],
        ];
    }
}