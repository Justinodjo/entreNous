<?php

namespace App\Contracts;

interface WhatsAppGateway
{
    public function isConfigured(): bool;

    /**
     * Envoie un message « modèle » (template) approuvé par Meta.
     *
     * @param  list<string>  $bodyParams  valeurs de {{1}}, {{2}}… dans l'ordre
     *
     * @throws \Throwable en cas d'échec d'envoi
     */
    public function sendTemplate(string $toE164, string $template, array $bodyParams): void;
}