<?php
return [
    /*
    |--------------------------------------------------------------------------
    | Razorpay API Keys
    |--------------------------------------------------------------------------
    |
    | These are your Razorpay API credentials. You can get them from
    | your Razorpay Dashboard: https://dashboard.razorpay.com/
    |
    */
    'key_id' => env('RAZORPAY_KEY_ID'),
    'key_secret' => env('RAZORPAY_KEY_SECRET'),

    /*
    |--------------------------------------------------------------------------
    | Currency
    |--------------------------------------------------------------------------
    |
    | The currency for all transactions. Default is INR.
    |
    */
    'currency' => env('RAZORPAY_CURRENCY', 'INR'),
];