<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'flitt' => [
        'merchant_id' => env('FLITT_MERCHANT_ID'),
        'secret_key' => env('FLITT_SECRET_KEY'),
        'credit_secret_key' => env('FLITT_CREDIT_SECRET_KEY'),
    ],

    'bog' => [
        'client_id' => env('BOG_CLIENT_ID'),
        'client_secret' => env('BOG_CLIENT_SECRET'),
    ],

    'credo' => [
        'merchant_id' => env('CREDO_MERCHANT_ID'),
        'secret' => env('CREDO_SECRET_KEY'),
    ],

    'tbc_installment' => [
        'api_key' => env('TBC_INSTALLMENT_API_KEY'),
        'api_secret' => env('TBC_INSTALLMENT_API_SECRET'),
        'merchant_key' => env('TBC_INSTALLMENT_MERCHANT_KEY'),
        'campaign_id' => env('TBC_INSTALLMENT_CAMPAIGN_ID'),
    ],

];
