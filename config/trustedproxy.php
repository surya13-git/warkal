<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Trusted Proxies
    |--------------------------------------------------------------------------
    |
    | Load balancers and CDNs terminate TLS before forwarding requests. List
    | their IP addresses or CIDR ranges here, or use "*" when the addresses
    | are not known. Leave empty to trust no proxy outside Laravel Cloud.
    |
    */

    'proxies' => filled(env('TRUSTED_PROXIES'))
        ? array_map('trim', explode(',', (string) env('TRUSTED_PROXIES')))
        : null,

];
