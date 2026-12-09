<?php

return [
    /*
    | Which RateSource implementation the container resolves.
    | Supported: "frankfurter".
    */
    'driver' => env('RATE_SOURCE_DRIVER', 'frankfurter'),

    // Hard limit for every call to the external provider, in seconds.
    'timeout' => (int) env('RATE_SOURCE_TIMEOUT', 5),

    /*
    | Rates are published once per business day, so a short cache protects the
    | provider's goodwill (no key, no SLA) without serving meaningfully old data.
    */
    'cache_ttl_minutes' => (int) env('RATE_CACHE_TTL_MINUTES', 60),

    'providers' => [
        'frankfurter' => [
            'base_url' => env('FRANKFURTER_BASE_URL', 'https://api.frankfurter.dev/v1'),
        ],
    ],
];
