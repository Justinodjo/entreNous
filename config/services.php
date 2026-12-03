<?php

return [
    // Paiement en ligne FedaPay (https://docs.fedapay.com). Clés à renseigner dans .env.
    'fedapay' => [
        'secret_key' => env('FEDAPAY_SECRET_KEY'),
        'environment' => env('FEDAPAY_ENVIRONMENT', 'sandbox'),   // sandbox | live
        'webhook_secret' => env('FEDAPAY_WEBHOOK_SECRET'),         // « wh_sandbox_… » / « wh_live_… »
    ],

    // Messages aux clients (SMS + WhatsApp).
    'messaging' => [
        'enabled' => env('MESSAGING_ENABLED', false),
        // fallback : WhatsApp d'abord, SMS seulement si WhatsApp échoue (économique) · both : les deux canaux à chaque fois
        'strategy' => env('MESSAGING_STRATEGY', 'fallback'),
    ],

    // WhatsApp Business Cloud API (Meta) : messages « modèle » approuvés.
    'whatsapp' => [
        'token' => env('WHATSAPP_TOKEN'),
        'phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID'),
        'api_version' => env('WHATSAPP_API_VERSION', 'v21.0'),
        'language' => env('WHATSAPP_TEMPLATE_LANGUAGE', 'fr'),
        'templates' => [
            'payment_confirmed' => env('WHATSAPP_TPL_CONFIRMED', 'reservation_confirmee'),
            'reminder' => env('WHATSAPP_TPL_REMINDER', 'rappel_diner'),
            'cancelled' => env('WHATSAPP_TPL_CANCELLED', 'reservation_annulee'),
        ],
    ],

    // SMS via Twilio (un autre prestataire se branche en créant une classe qui implémente App\Contracts\SmsGateway).
    'twilio' => [
        'sid' => env('TWILIO_SID'),
        'token' => env('TWILIO_TOKEN'),
        'from' => env('TWILIO_FROM'),   // numéro Twilio ou identifiant d'expéditeur alphanumérique approuvé
    ],

    // Notifications push navigateur (Web Push, clés VAPID : php artisan push:vapid).
    'webpush' => [
        'subject' => env('VAPID_SUBJECT'),   // « mailto:contact@votredomaine.com » ou l'URL https du site
        'public_key' => env('VAPID_PUBLIC_KEY'),
        'private_key' => env('VAPID_PRIVATE_KEY'),
    ],
];