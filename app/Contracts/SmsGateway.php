<?php

namespace App\Contracts;

interface SmsGateway
{
    /** Les identifiants du prestataire sont-ils renseignés ? */
    public function isConfigured(): bool;

    /** @throws \Throwable en cas d'échec d'envoi */
    public function send(string $toE164, string $body): void;
}