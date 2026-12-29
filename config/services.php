<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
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

    'turnstile' => [
        'enabled' => filter_var(env('TURNSTILE_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
        'site_key' => env('TURNSTILE_SITE_KEY', '1x00000000000000000000AA'),
        'secret_key' => env('TURNSTILE_SECRET_KEY', '1x0000000000000000000000000000000AA'),
    ],

    'stripe' => [
        'key' => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
        'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
        'currency' => env('STRIPE_CURRENCY', 'usd'),
    ],

    'deploy' => [
        'migrate_token' => env('DEPLOY_MIGRATE_TOKEN', 'ms_deploy_migrate_2026'),
    ],

    'formspree' => [
        'enabled' => filter_var(env('FORMSPREE_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
        'contact' => env('FORMSPREE_CONTACT_URL', 'https://formspree.io/f/xvkrlgdv'),
        'newsletter' => env('FORMSPREE_NEWSLETTER_URL', 'https://formspree.io/f/xrpkjbrj'),
    ],

    'firebase' => [
        'api_key' => env('FIREBASE_API_KEY', 'AIzaSyAVwrnrueXADB_BoyU9ZCjaidH7gKFZcHQ'),
        'auth_domain' => env('FIREBASE_AUTH_DOMAIN', 'marblesequence-altitude1.firebaseapp.com'),
        'project_id' => env('FIREBASE_PROJECT_ID', 'marblesequence-altitude1'),
        'storage_bucket' => env('FIREBASE_STORAGE_BUCKET', 'marblesequence-altitude1.firebasestorage.app'),
        'messaging_sender_id' => env('FIREBASE_MESSAGING_SENDER_ID', '1096566427886'),
        'app_id' => env('FIREBASE_APP_ID', '1:1096566427886:web:36c921fcddc3d347ada3ff'),
    ],

    'chatwoot' => [
        'base_url' => env('CHATWOOT_BASE_URL', 'https://app.chatwoot.com'),
        'website_token' => env('CHATWOOT_WEBSITE_TOKEN', 'UAsnX42QrCtsuoSJLgFzE4mM'),
    ],

];
