<?php

/*
|--------------------------------------------------------------------------
| Paramètres métier « Entre nous · Dîner privé »
|--------------------------------------------------------------------------
| Valeurs par défaut. Les paramètres marqués (modifiable) peuvent être
| surchargés depuis l'espace d'administration (table « settings »).
| Les valeurs marquées « hypothèse » n'étaient pas définies dans la maquette
| (placeholders [N], [PRIX], etc.) et doivent être confirmées par le client.
*/
return [
    // Nombre de places par table (retour client : 15 convives).
    'default_capacity' => 15,

    // Heure par défaut d'un dîner (maquette : « 19 h 30 »).
    'default_start_time' => '19:30',

    // Réservation : une place par réservation (maquette : « 1 place »).
    'seats_per_reservation' => 1,

    // Déroulé par défaut d'une soirée (maquette). Utilisé quand un dîner n'a pas de programme propre.
    'default_program' => [
        ['time' => '19 h 30', 'label' => 'Accueil, cocktail de bienvenue'],
        ['time' => '20 h 00', 'label' => 'Tour de table : chacun partage une difficulté'],
        ['time' => '20 h 15', 'label' => 'Dîner et échanges guidés'],
        ['time' => '22 h 00', 'label' => 'Engagement et mise en relation'],
    ],

    // Calendrier de la saison 1 : derniers samedis du mois, 19 h 30 (retour client). « sector » = slug du secteur.
    'season_calendar' => [
        ['sector' => 'communication', 'label' => 'Les communicants', 'date' => '2027-01-30'],
        ['sector' => 'culture-creation', 'label' => 'Industries culturelles et créatives', 'date' => '2027-03-27'],
        ['sector' => 'entrepreneurs', 'label' => 'Les entrepreneurs', 'date' => '2027-05-29'],
        ['sector' => 'finance', 'label' => 'Les financiers', 'date' => '2027-07-31'],
        ['sector' => 'sante', 'label' => 'La santé', 'date' => '2027-09-25'],
        ['sector' => 'btp', 'label' => 'Le BTP', 'date' => '2027-11-27'],
        ['sector' => 'cadres-dirigeants', 'label' => 'Spécial cadres dirigeants', 'date' => null],   // date à venir
    ],

    // Adresse qui reçoit les alertes internes (nouvelle réservation, paiement, message). Repli : e-mail de contact du site.
    'admin_notification_email' => env('ADMIN_NOTIFICATION_EMAIL', env('ADMIN_EMAIL')),

    // Anti-spam : délai minimal (secondes) entre l'affichage d'un formulaire et son envoi.
    'honeypot_min_seconds' => 3,

    // Valeurs par défaut des paramètres modifiables en administration.
    'defaults' => [
        'season_label' => 'Saison 1 · Janvier 2027',   // à confirmer avec le client
        'cancellation_days' => 3,                      // hypothèse : « Annulation gratuite jusqu'à [N] jours »
        'service_fee_fcfa' => 0,                       // hypothèse : « Frais de service [0] FCFA »
        'payment_hold_hours' => 48,                    // libère la place d'une réservation non payée après N h (0 = jamais)
        'contact_phone' => '',
        'contact_email' => '',
        'contact_address' => '',
        'contact_location' => '',
        'social_linkedin' => '',
        'social_instagram' => '',
        'social_facebook' => '',
        'testimonials_enabled' => false,               // rubrique « Ils étaient à table » masquée jusqu'après la 1re édition
        'social_whatsapp' => '',
    ],
];