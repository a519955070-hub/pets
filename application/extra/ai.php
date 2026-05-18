<?php

$mimoApiKey = getenv('MIMO_API_KEY');
if ($mimoApiKey === false || $mimoApiKey === '') {
    $mimoApiKey = getenv('PHP_MIMO_API_KEY');
}

$mimoBaseUrl = getenv('MIMO_BASE_URL');
if ($mimoBaseUrl === false || $mimoBaseUrl === '') {
    $mimoBaseUrl = 'https://api.xiaomimimo.com/v1';
}

$mimoModel = getenv('MIMO_MODEL');
if ($mimoModel === false || $mimoModel === '') {
    $mimoModel = 'mimo-v2.5-pro';
}

return [
    'mimo' => [
        'enabled'  => true,
        'api_key'  => $mimoApiKey ?: '',
        'base_url' => $mimoBaseUrl,
        'model'    => $mimoModel,
        'timeout'  => 20,
    ],
];
