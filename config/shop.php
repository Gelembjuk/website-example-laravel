<?php

/*
|--------------------------------------------------------------------------
| Shop settings
|--------------------------------------------------------------------------
|
| All amounts are integers in minor units (cents): 1999 means 19.99.
|
*/

return [

    'currency' => env('SHOP_CURRENCY', 'EUR'),

    'shipping' => [
        'flat_rate' => (int) env('SHOP_SHIPPING_FLAT_RATE', 490),
        // Orders with a subtotal at or above this amount ship for free. 0 turns it off.
        'free_from' => (int) env('SHOP_FREE_SHIPPING_FROM', 5000),
        // ISO 3166-1 alpha-2 codes the shop delivers to.
        'countries' => array_filter(explode(',', (string) env('SHOP_SHIPPING_COUNTRIES', 'DE,AT,PL,UA,GB,FR,NL,CZ'))),
    ],

    // The most of a single product one order may take.
    'max_quantity_per_item' => 20,

    'payments' => [
        'bank_transfer' => [
            'enabled' => (bool) env('SHOP_BANK_TRANSFER', true),
            'details' => env('SHOP_BANK_DETAILS', "Example Bank\nIBAN: DE00 0000 0000 0000 0000 00\nBIC: EXAMPLEXXX"),
        ],
        // Stripe is switched on by setting STRIPE_SECRET (see config/services.php).
    ],

];
