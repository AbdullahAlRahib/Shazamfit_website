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

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],
    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),
    ],

    'twilio' => [
        // Real (live/paid) credentials — used when SMS_SANDBOX_MODE=false
        'sid'   => env('TWILIO_ACCOUNT_SID'),
        'token' => env('TWILIO_AUTH_TOKEN'),
        'from'  => env('TWILIO_FROM_NUMBER'),

        // Free Twilio Test Credentials — used when SMS_SANDBOX_MODE=true.
        // No real SMS is sent and no charge is made; find these in
        // Twilio Console > Account > API keys & tokens > Test credentials.
        'test_sid'   => env('TWILIO_TEST_ACCOUNT_SID'),
        'test_token' => env('TWILIO_TEST_AUTH_TOKEN'),
        'test_from'  => env('TWILIO_TEST_FROM_NUMBER', '+15005550006'),

        'sandbox' => env('SMS_SANDBOX_MODE', true),
    ],

];
