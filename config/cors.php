<?php

return [

    /*
    |
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie','uploads/**/*','*',],

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        'https://appv2.visapickmap.com',
        '*.pickmap.ir*',
        '*app.pickmap.ir*',
        '*panel.pickmap.ir*',
        'http://pickmap.ir',
        'https://pickmap.ir',
        '*.visapickmap.com*',
        '*127.0.0.1*',
        '127.0.0.1:1000*',
        '*app.visapickmap.com*',
        'http://localhost:3000',
        '*localhost:3000*',
        'https://pickmap-app-v2.vercel.app',
        'https://panel.pickmap.ir*'
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
