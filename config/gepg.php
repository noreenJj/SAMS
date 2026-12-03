<?php

/**
 * GePG — Government Electronic Payment Gateway (Tanzania)
 *
 * Control number flow: every bill gets a single control number that
 * the customer can pay via M-Pesa, Tigo Pesa, Airtel Money, or bank.
 * GePG sends a webhook on successful payment.
 */
return [

    // When false → system generates FAKE control numbers (sandbox/testing)
    'enabled' => env('GEPG_ENABLED', false),

    'api_url' => env('GEPG_API_URL', 'https://gepg.go.tz/api'),

    // Auth credentials (from GePG after registration)
    'api_key'    => env('GEPG_API_KEY'),
    'secret'     => env('GEPG_SECRET'),

    // Paths to RSA keys (GePG uses RSA-signed requests)
    'private_key_path' => env('GEPG_PRIVATE_KEY_PATH', storage_path('app/gepg/private.pem')),
    'public_key_path'  => env('GEPG_PUBLIC_KEY_PATH',  storage_path('app/gepg/public.pem')),

    // Provider identification
    'sp_code'      => env('GEPG_SP_CODE', 'TANTRADE'),
    'sub_sp_code'  => env('GEPG_SUB_SP_CODE', 'SAMS'),
    'bank_code'    => env('GEPG_BANK_CODE', 'TANTRADE'),

    // Payer identifier type
    'payer_id_type' => env('GEPG_PAYER_ID_TYPE', 'COMPANY'),

    // Callback secret (to verify webhook is from GePG)
    'callback_secret' => env('GEPG_CALLBACK_SECRET'),

    // Control number prefix (used for sandbox mode only)
    'sandbox_prefix' => '99',

    // Auto-approve ads when GePG payment confirms?
    'auto_approve_on_payment' => env('GEPG_AUTO_APPROVE', false),
];