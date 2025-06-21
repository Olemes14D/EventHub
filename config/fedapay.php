<?php

return [
    /*
    |--------------------------------------------------------------------------
    | FedaPay Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration pour l'intégration FedaPay
    |
    */

    'public_key' => env('FEDAPAY_PUBLIC_KEY'),
    'private_key' => env('FEDAPAY_PRIVATE_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Environment
    |--------------------------------------------------------------------------
    |
    | L'environnement FedaPay : 'sandbox' pour les tests, 'live' pour la production
    |
    */
    'environment' => env('FEDAPAY_ENVIRONMENT', 'sandbox'),

    /*
    |--------------------------------------------------------------------------
    | API Version
    |--------------------------------------------------------------------------
    |
    | Version de l'API FedaPay à utiliser
    |
    */
    'api_version' => env('FEDAPAY_API_VERSION', 'v1'),

    /*
    |--------------------------------------------------------------------------
    | Webhook Secret
    |--------------------------------------------------------------------------
    |
    | Secret pour la vérification des webhooks
    |
    */
    'webhook_secret' => env('FEDAPAY_WEBHOOK_SECRET'),

    /*
    |--------------------------------------------------------------------------
    | Default Currency
    |--------------------------------------------------------------------------
    |
    | Devise par défaut
    |
    */
    'default_currency' => env('FEDAPAY_DEFAULT_CURRENCY', 'XOF'),

    /*
    |--------------------------------------------------------------------------
    | Timeout
    |--------------------------------------------------------------------------
    |
    | Timeout pour les requêtes API en secondes
    |
    */
    'timeout' => env('FEDAPAY_TIMEOUT', 30),
];
