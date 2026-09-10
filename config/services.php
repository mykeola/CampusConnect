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
        'token' => env('POSTMARK_TOKEN'),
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

    'github' => [
        'base_url' => env('GITHUB_BASE_URL', 'https://api.github.com'),
        'token' => env('GITHUB_TOKEN'),
        'timeout' => env('GITHUB_TIMEOUT', 10),
    ],

    'x' => [
        'base_url' => env('X_BASE_URL', 'https://api.twitter.com/2'),
        'bearer_token' => env('X_BEARER_TOKEN'),
        'timeout' => env('X_TIMEOUT', 10),
    ],

    'google' => [
        'calendar' => [
            'client_id' => env('GOOGLE_CLIENT_ID'),
            'client_secret' => env('GOOGLE_CLIENT_SECRET'),
            'redirect_uri' => env('GOOGLE_REDIRECT_URI'),
            'timeout' => env('GOOGLE_TIMEOUT', 10),
        ],
    ],

    'open_meteo' => [
        'base_url' => env('OPEN_METEO_BASE_URL', 'https://api.open-meteo.com/v1'),
        'campus_latitude' => env('CAMPUS_LATITUDE', 6.5244),
        'campus_longitude' => env('CAMPUS_LONGITUDE', 3.3792),
        'timeout' => env('OPEN_METEO_TIMEOUT', 10),
    ],

    'jsonplaceholder' => [
        'base_url' => env('JSONPLACEHOLDER_BASE_URL', 'https://jsonplaceholder.typicode.com'),
        'timeout' => env('JSONPLACEHOLDER_TIMEOUT', 10),
    ],

];
