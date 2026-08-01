<?php

return [

    /*
    |--------------------------------------------------------------------------
    | SSLCommerz Store Credentials
    |--------------------------------------------------------------------------
    |
    | Register at https://developer.sslcommerz.com to get sandbox credentials.
    | Sandbox store ID and password are provided in your developer dashboard.
    |
    */

    'store_id'       => env('SSLCOMMERZ_STORE_ID', 'testbox'),
    'store_password' => env('SSLCOMMERZ_STORE_PASSWORD', 'qwerty'),

    /*
    |--------------------------------------------------------------------------
    | Sandbox Mode
    |--------------------------------------------------------------------------
    |
    | Set to true for testing (sandbox). Change to false for live production.
    |
    */

    'sandbox' => env('SSLCOMMERZ_SANDBOX', true),

];
