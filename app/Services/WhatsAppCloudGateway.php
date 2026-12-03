<?php

namespace App\Services;

use App\Contracts\WhatsAppGateway;
use Illuminate\Support\Facades\Http;

/** WhatsApp Business Cloud API (Meta). Hors fenêtre de 24 h, seuls les modèles approuvés peuvent être envoyés. */
class WhatsAppCloudGateway implements WhatsAppGateway
{
    public function isConfigured(): bool
    {
        return config('services.whatsapp.token') && config('services.whatsapp.phone_number_id');
    }

    public function sendTemplate(string $toE164, string $template, array $bodyParams): void
    {
        $version = config('services.whatsapp.api_version', 'v21.0');
        $phoneId = config('services.whatsapp.phone_number_id');

        // WhatsApp refuse retours à la ligne, tabulations et suites d'espaces dans les paramètres.
        $parameters = array_map(
            fn ($value) => ['type' => 'text', 'text' => trim(preg_replace('/\s+/', ' ', (string) $value))],
            array_values($bodyParams),
        );

        Http::withToken((string) config('services.whatsapp.token'))
            ->timeout(10)
            ->post("https://graph.facebook.com/{$version}/{$phoneId}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => ltrim($toE164, '+'),
                'type' => 'template',
                'template' => [
                    'name' => $template,
                    'language' => ['code' => config('services.whatsapp.language', 'fr')],
                    'components' => [['type' => 'body', 'parameters' => $parameters]],
                ],
            ])
            ->throw();
    }
}