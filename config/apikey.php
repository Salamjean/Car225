
<?php

    return [
        'wave' => [
            'api_key' => env('WAVE_REST_API_KEY', 'wave'),
            'base_url' => 'https://api.wave.com/v1/',
            'method' => [
                'GET' => [
                    'balance' =>  'balance',
                    'transactions' =>  'transactions',
                    'transaction_status' => 'checkout/sessions/'
                ],
                'POST' => [
                    'checkout' => 'checkout/sessions'
                ]
            ]
        ],
        'cinetPay' => [
            'api_key' => env('CINET_PAY_REST_API_KEY', 'cinetPay'),
            'site_id' => env('CINET_PAY_REST_API_KEY', 'cinetPay'),
        ]
    ];
