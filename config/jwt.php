<?php

$issuerEnv = (string) env('JWT_ISSUER', 'https://sistema-distribuido-trabalho-faculd.vercel.app');

return [

    'issuers' => array_values(array_unique(array_filter(array_map(
        'trim',
        preg_split('/\s*,\s*/', $issuerEnv) ?: []
    )))),

    'audience' => env('JWT_AUDIENCE', 'internal-apis'),

    'public_key_pem' => env('JWT_PUBLIC_KEY_PEM', ''),

];
