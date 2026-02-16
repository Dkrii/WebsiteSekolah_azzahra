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
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'school_social' => [
        'instagram' => env('SCHOOL_INSTAGRAM_URL', 'https://instagram.com'),
        'tiktok' => env('SCHOOL_TIKTOK_URL', 'https://www.tiktok.com'),
        'facebook' => env('SCHOOL_FACEBOOK_URL', 'https://facebook.com'),
        'youtube' => env('SCHOOL_YOUTUBE_URL', 'https://youtube.com'),
    ],

    'school_contact' => [
        'email' => env('SCHOOL_EMAIL', 'azzahraislamicfoundation@gmail.com'),
        'whatsapp' => env('SCHOOL_WHATSAPP_NUMBER', '6285720924343'),
        'maps_url' => env('SCHOOL_MAPS_URL', 'https://maps.app.goo.gl/wAd4a798kqNeu1Nh9?g_st=aw'),
    ],

    'school_assets' => [
        'brochure_path' => env('SCHOOL_BROCHURE_PATH', 'storage/images/brosur.jpeg'),
        'brochure_filename' => env('SCHOOL_BROCHURE_FILENAME', 'brosur-spmb-azzahra.jpeg'),
    ],

];
