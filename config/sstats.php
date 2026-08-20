<?php

return [
    'api_key'  => env('SSTATS_API_KEY', ''),
    'base_url' => env('SSTATS_BASE_URL', 'https://api.sstats.net'),
    'timeout'  => env('SSTATS_TIMEOUT', 30),
];