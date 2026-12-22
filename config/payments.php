<?php

return [
    'currency' => 'TZS',

    'providers' => [
        'bank_transfer' => [
            'enabled'  => true,
            'label'    => 'Bank Transfer',
            'type'     => 'manual',
            'icon'     => 'bi-bank',
            'instructions' => 'Transfer to TanTrade account and upload payment proof.',
        ],

        'mpesa' => [
            'enabled'  => env('MPESA_ENABLED', false),
            'label'    => 'M-Pesa (Vodacom)',
            'type'     => 'mobile',
            'icon'     => 'bi-phone',
            'api_url'  => env('MPESA_API_URL', 'https://openapi.m-pesa.com/sandbox/ipg/v2/vodacomTZN'),
            'api_key'  => env('MPESA_API_KEY'),
            'public_key' => env('MPESA_PUBLIC_KEY'),
            'service_provider_code' => env('MPESA_SERVICE_PROVIDER_CODE'),
        ],

        'tigo_pesa' => [
            'enabled'  => env('TIGO_PESA_ENABLED', false),
            'label'    => 'Mixx by Yas (Tigo Pesa)',
            'type'     => 'mobile',
            'icon'     => 'bi-phone',
            'api_url'  => env('TIGO_PESA_API_URL', 'https://accessgw.tigo.co.tz:8443'),
            'username' => env('TIGO_PESA_USERNAME'),
            'password' => env('TIGO_PESA_PASSWORD'),
            'pin'      => env('TIGO_PESA_PIN'),
            'msisdn'   => env('TIGO_PESA_MSISDN'),
        ],

        'airtel_money' => [
            'enabled'  => env('AIRTEL_MONEY_ENABLED', false),
            'label'    => 'Airtel Money',
            'type'     => 'mobile',
            'icon'     => 'bi-phone',
            'api_url'  => env('AIRTEL_MONEY_API_URL', 'https://openapiuat.airtel.africa'),
            'client_id' => env('AIRTEL_MONEY_CLIENT_ID'),
            'client_secret' => env('AIRTEL_MONEY_CLIENT_SECRET'),
            'country'  => 'TZ',
        ],
    ],
];