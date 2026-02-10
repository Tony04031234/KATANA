<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Configure CORS for the Katana API. We allow requests from any
    | *.myshopify.com origin so the loader script can call our endpoints
    | from Shopify checkout / order status pages.
    |
    */

    'paths' => ['api/*'],

    'allowed_methods' => ['GET', 'POST', 'OPTIONS'],

    'allowed_origins' => [],

    'allowed_origins_patterns' => [
        '#https?://.*\.myshopify\.com$#',
    ],

    'allowed_headers' => ['Content-Type', 'Accept', 'Origin', 'X-Requested-With'],

    'exposed_headers' => [],

    'max_age' => 86400,

    'supports_credentials' => false,

];
