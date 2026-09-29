<?php

return [

    /*
    |--------------------------------------------------------------------------
    | API tokens
    |--------------------------------------------------------------------------
    |
    | Comma-separated list of tokens accepted by the ApiTokenMiddleware.
    | Each brand/consumer should get its own token. Set HM_API_TOKENS in .env.
    |
    */

    'api_tokens' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('HM_API_TOKENS', ''))
    ))),

    /*
    |--------------------------------------------------------------------------
    | Sites
    |--------------------------------------------------------------------------
    |
    | Sites served by this brand instance. Used when a request does not
    | specify which sites to query.
    |
    */

    'sites' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('HM_SITES', 'site_fr,site_ma,site_us'))
    ))),

    /*
    |--------------------------------------------------------------------------
    | Mock data
    |--------------------------------------------------------------------------
    |
    | Identifiers of the fake customer returned by the mock services.
    |
    */

    'mock' => [
        'client_email' => env('HM_MOCK_CLIENT_EMAIL', 'john@doe.com'),
        'client_key' => env('HM_MOCK_CLIENT_KEY', 'KEY_123'),
    ],

];
