<?php

return [
    // Paiement en ligne FedaPay (https://docs.fedapay.com). Clés à renseigner dans .env.
    'fedapay' => [
        'secret_key' => env('FEDAPAY_SECRET_KEY'),
        'environment' => env('FEDAPAY_ENVIRONMENT', 'sandbox'),   // sandbox | live
        'webhook_secret' => env('FEDAPAY_WEBHOOK_SECRET'),         // « wh_sandbox_… » / « wh_live_… »
    ],
];