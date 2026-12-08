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

    // Instagram Graph API, publishing to our own professional account. Use a token that does
    // not expire: a System User token from Meta Business Settings, with instagram_basic and
    // instagram_content_publish. https://developers.facebook.com/docs/instagram-platform/content-publishing
    'instagram' => [
        'user_id' => env('INSTAGRAM_USER_ID'),          // the IG professional account id (not the @handle)
        'access_token' => env('INSTAGRAM_ACCESS_TOKEN'),
        'graph_version' => env('INSTAGRAM_GRAPH_VERSION', 'v23.0'),
    ],

    // https://docs.securepay.my (v1 Payment Session API)
    'securepay' => [
        'uid' => env('SECUREPAY_UID'),
        'auth_token' => env('SECUREPAY_AUTH_TOKEN'),
        'checksum_token' => env('SECUREPAY_CHECKSUM_TOKEN'),
        'sandbox' => (bool) env('SECUREPAY_SANDBOX', true),
    ],

];
