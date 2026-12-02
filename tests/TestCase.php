<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Crypt;

abstract class TestCase extends BaseTestCase
{
    /** Champs anti-spam valides (piège vide + horodatage ancien de 10 s). */
    protected function spamFields(): array
    {
        return [
            'website_url' => '',
            '_t' => Crypt::encryptString((string) now()->subSeconds(10)->timestamp),
        ];
    }
}
