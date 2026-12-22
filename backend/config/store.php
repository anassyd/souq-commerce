<?php

/*
| Store settings. The store sells in Saudi Arabia only: product prices,
| carts and orders are all in SAR (stored as halalas, 1 SAR = 100).
|
| `countries` keeps the multi-country shape so another country can be added
| later; with one country the switcher is hidden and `rate` stays 1.
*/

return [

    'name' => env('STORE_NAME', 'Souq'),

    'default_country' => 'SA',

    'low_stock_threshold' => 5,

    'countries' => [

        'SA' => [
            'name' => 'Saudi Arabia',
            'flag' => '🇸🇦',
            'currency' => 'SAR',
            'symbol' => 'SAR',
            'rate' => 1.0,                  // prices are already in SAR
            'round_to' => 100,
            'phone_prefix' => '+966',
            'shipping' => [
                'fee' => 3500,              // 35 SAR
                'near_fee' => 3500,
                'near_regions' => [],
                'free_over' => 30000,       // free delivery over 300 SAR
            ],
            'region_label' => 'Region',
            'regions' => [
                'Riyadh', 'Makkah', 'Madinah', 'Eastern Province', 'Al-Qassim', 'Asir',
                'Tabuk', 'Hail', 'Northern Borders', 'Jazan', 'Najran', 'Al-Baha', 'Al-Jouf',
            ],
        ],
    ],
];
