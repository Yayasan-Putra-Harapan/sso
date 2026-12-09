<?php

return [
    'base_url' => env('MDM_BASE_URL', 'https://mdm.putraharapan.my.id'),

    'internal_url' => env('MDM_INTERNAL_URL', env('MDM_BASE_URL', 'https://mdm.putraharapan.my.id')),

    'api_prefix' => env('MDM_API_PREFIX', '/api/v1'),

    'device_name' => env('MDM_DEVICE_NAME', 'SSO Portal'),

    'timeout' => (int) env('MDM_TIMEOUT', 10),
];
