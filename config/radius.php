<?php

return [
    'coa_port' => (int) env('RADIUS_COA_PORT', 3799),
    'coa_timeout' => (int) env('RADIUS_COA_TIMEOUT', 3),
    'default_secret' => env('RADIUS_DEFAULT_SECRET', 'NusaLinkRadiusSecret2026'),
    'radclient_bin' => env('RADIUS_RADCLIENT_BIN', ''),
    'use_radclient' => filter_var(env('RADIUS_USE_RADCLIENT', false), FILTER_VALIDATE_BOOLEAN),
    'simulate_coa' => filter_var(env('RADIUS_SIMULATE_COA', true), FILTER_VALIDATE_BOOLEAN),
    'isolir_group' => env('RADIUS_ISOLIR_GROUP', 'ISOLIR'),
    'isolir_pool' => env('RADIUS_ISOLIR_POOL', 'isolir-pool'),
    'isolir_rate_limit' => env('RADIUS_ISOLIR_RATE_LIMIT', '1k/1k'),
    'isolir_redirect_url' => env('RADIUS_ISOLIR_REDIRECT_URL', 'http://isolir.nusalink.net.id'),
];
