<?php

/*
| Payment methods. A method is offered at checkout only when it is enabled
| for the customer's country and its keys are filled in .env.
| Order in this list = order at checkout.
|
| Every online gateway is verified server-side: the store never trusts the
| browser redirect alone, it asks the gateway's API for the real status.
*/

return [

    'methods' => [

        // ---------- Offline ----------
        'cod' => [
            'driver' => App\Payments\Gateways\CashOnDelivery::class,
            'label' => 'Cash on delivery',
            'hint' => 'Pay the courier when your order arrives',
            'countries' => ['SA'],
            'enabled' => env('PAY_COD_ENABLED', true),
        ],

        'bank_transfer' => [
            'driver' => App\Payments\Gateways\ManualTransfer::class,
            'label' => 'Bank transfer',
            'hint' => 'Transfer to our bank account and we will confirm your order',
            'countries' => ['SA'],
            'enabled' => env('PAY_BANK_IBAN') !== null,
            'instructions' => 'Transfer the amount to: '.env('PAY_BANK_NAME').' - IBAN: '.env('PAY_BANK_IBAN').'. Put your order number in the transfer reference.',
        ],

        // ---------- Online ----------
        'moyasar' => [
            'driver' => App\Payments\Gateways\Moyasar::class,
            'label' => 'mada / Visa / Apple Pay / STC Pay',
            'hint' => 'Secure payment by Moyasar',
            'countries' => ['SA'],
        ],
        'tabby' => [
            'driver' => App\Payments\Gateways\Tabby::class,
            'label' => 'Tabby - split in 4',
            'hint' => 'No interest, no fees',
            'countries' => ['SA'],
        ],
        'tamara' => [
            'driver' => App\Payments\Gateways\Tamara::class,
            'label' => 'Tamara - split in 3',
            'hint' => 'No interest',
            'countries' => ['SA'],
        ],
        'tap' => [
            'driver' => App\Payments\Gateways\Tap::class,
            'label' => 'Tap (cards / mada / Apple Pay)',
            'hint' => 'Secure payment by Tap Payments',
            'countries' => ['SA'],
        ],
        'paytabs' => [
            'driver' => App\Payments\Gateways\PayTabs::class,
            'label' => 'PayTabs (cards / mada / Apple Pay)',
            'hint' => 'Secure payment by PayTabs',
            'countries' => ['SA'],
        ],
    ],

    // ---------- Gateway credentials ----------

    'moyasar' => [
        'secret_key' => env('MOYASAR_SECRET_KEY'),
    ],

    'tabby' => [
        'base_url' => env('TABBY_BASE_URL', 'https://api.tabby.ai'),
        'secret_key' => env('TABBY_SECRET_KEY'),
        'merchant_code' => env('TABBY_MERCHANT_CODE'),
    ],

    'tamara' => [
        'base_url' => env('TAMARA_BASE_URL', 'https://api-sandbox.tamara.co'),
        'token' => env('TAMARA_API_TOKEN'),
    ],

    // Tap and PayTabs accounts are opened per country, so keys are grouped by country.
    'tap' => [
        'SA' => ['secret_key' => env('TAP_SA_SECRET_KEY')],
    ],

    'paytabs' => [
        'SA' => [
            'base_url' => env('PAYTABS_SA_BASE_URL', 'https://secure.paytabs.sa'),
            'profile_id' => env('PAYTABS_SA_PROFILE_ID'),
            'server_key' => env('PAYTABS_SA_SERVER_KEY'),
        ],
    ],
];
