<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Broadcaster
    |--------------------------------------------------------------------------
    |
    | This option controls the default broadcaster that will be used by the
    | framework when an event needs to be broadcast. You may set this to
    | any of the connections defined in the "connections" array below.
    |
    | Supported: "reverb", "pusher", "ably", "mercure", "redis", "log", "null"
    |
    | This is deliberately NOT read from the environment. This app only ever
    | uses Reverb (the Docker image and .env both set reverb), and a stale
    | process environment (e.g. a long-lived local process manager that
    | booted before BROADCAST_CONNECTION was flipped to reverb) would
    | otherwise silently route every queued broadcast to the "log" driver:
    | the job completes, nothing is emitted, and no exception is raised.
    */

    'default' => 'reverb',

    /*
    |--------------------------------------------------------------------------
    | Broadcast Connections
    |--------------------------------------------------------------------------
    |
    | Here you may define all of the broadcast connections that will be used
    | to broadcast events to other systems or over WebSockets. Samples of
    | each available type of connection are provided inside this array.
    |
    */

    'connections' => [

        'reverb' => [
            'driver' => 'reverb',
            'key' => env('REVERB_APP_KEY'),
            'secret' => env('REVERB_APP_SECRET'),
            'app_id' => env('REVERB_APP_ID'),
            // The server-side event push goes straight to the local Reverb
            // process on its non web-facing port — the same target EnvKit and
            // the Docker supervisor run reverb:start on. Deliberately NOT read
            // from REVERB_HOST/REVERB_PORT/REVERB_SCHEME: those describe where
            // *browsers* connect (the TLS front door), and a stale process
            // environment carrying the old localhost:8080 values would
            // otherwise route event pushes to the wrong server (observed as a
            // silent 404 against the port another site's Reverb owned). Use
            // REVERB_BROADCAST_* to override where the defaults do not fit.
            'options' => [
                'host' => env('REVERB_BROADCAST_HOST', '127.0.0.1'),
                'port' => env('REVERB_BROADCAST_PORT', 8081),
                'scheme' => env('REVERB_BROADCAST_SCHEME', 'http'),
                'useTLS' => env('REVERB_BROADCAST_SCHEME', 'http') === 'https',
            ],
            'client_options' => [
                // Guzzle client options: https://docs.guzzlephp.org/en/stable/request-options.html
            ],
        ],

        'pusher' => [
            'driver' => 'pusher',
            'key' => env('PUSHER_APP_KEY'),
            'secret' => env('PUSHER_APP_SECRET'),
            'app_id' => env('PUSHER_APP_ID'),
            'options' => [
                'cluster' => env('PUSHER_APP_CLUSTER'),
                'host' => env('PUSHER_HOST') ?: 'api-'.env('PUSHER_APP_CLUSTER', 'mt1').'.pusher.com',
                'port' => env('PUSHER_PORT', 443),
                'scheme' => env('PUSHER_SCHEME', 'https'),
                'encrypted' => true,
                'useTLS' => env('PUSHER_SCHEME', 'https') === 'https',
            ],
            'client_options' => [
                // Guzzle client options: https://docs.guzzlephp.org/en/stable/request-options.html
            ],
        ],

        'ably' => [
            'driver' => 'ably',
            'key' => env('ABLY_KEY'),
        ],

        'mercure' => [
            'driver' => 'mercure',
            'url' => env('MERCURE_URL'),
            'public_url' => env('MERCURE_PUBLIC_URL'),
            'secret' => env('MERCURE_JWT_SECRET'),
            'encryption_key' => env('MERCURE_ENCRYPTION_KEY'),
            'claims' => [
                'iss' => env('MERCURE_JWT_ISSUER'),
                'client_id' => env('APP_NAME'),
            ],
            'cookie_name' => env('MERCURE_COOKIE_NAME'),
            'subscribe_expiration' => (int) env('MERCURE_SUBSCRIBE_EXPIRATION', 5),
            'async' => (bool) env('MERCURE_ASYNC', false),
        ],

        'log' => [
            'driver' => 'log',
        ],

        'null' => [
            'driver' => 'null',
        ],

    ],

];
