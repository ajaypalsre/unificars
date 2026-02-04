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

    'ipinfo' => [
        'access_token' => env('IPINFO_SECRET'),
    ],

    'aws' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION'),
    ],

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'invincible' => [
        'rc_url' => env('INVINCIBLE_RC_URL'),
        'secret_key' => env('INVINCIBLE_SECRET_KEY'),
        'client_id' => env('INVINCIBLE_CLIENT_ID'),
    ],

    'msg91' => [
        'auth_key' => env('MSG91_AUTH_KEY'),
        'template_id' => env('MSG91_TEMPLATE_ID'),
        'country_code' => env('MSG91_COUNTRY_CODE', '91'),
        'api_url' => env('MSG91_API_URL', 'https://api.msg91.com/api/v5/otp'),
    ],

    'surepass' => [
        'base_url' => env('SUREPASS_BASE_URL'),
        'token' => env('SUREPASS_API_TOKEN'),
    ],

];
