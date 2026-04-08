<?php


return [

    'api_site_key' => env('RECAPTCHA_SITE_KEY'),
    'api_secret_key' => env('RECAPTCHA_SECRET_KEY'),
    'version' => 'v2',
    'curl_timeout' => 10,
    'skip_ip' => [],
    'default_language' => 'pt-BR',
];
