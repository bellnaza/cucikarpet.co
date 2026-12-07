<?php

return [
    // Pickup & delivery is free when the cleaning subtotal reaches this amount (RM).
    'free_pickup_from' => (float) env('CK_FREE_PICKUP_FROM', 150),

    // Charged when the subtotal is above 0 and below free_pickup_from (RM).
    'pickup_fee' => (float) env('CK_PICKUP_FEE', 15),

    // Order numbers look like CK-2611-0001 (prefix-YYMM-sequence).
    'order_prefix' => env('CK_ORDER_PREFIX', 'CK'),

    'whatsapp' => env('CK_WHATSAPP', '601174493244'),
    'whatsapp_display' => env('CK_WHATSAPP_DISPLAY', '+60 11-7449 3244'),

    'areas' => ['Kuala Lumpur', 'Selangor', 'Luar kawasan'],

    'slots' => ['Pagi (9–12)', 'Petang (2–5)', 'Malam (8–10)'],

    // Reverse proxy / CDN in front of the app, so request IPs (and the booking
    // throttle) use the visitor's real IP. Empty = none. "cloudflare" = the ranges
    // below (https://www.cloudflare.com/ips/, checked Dec 2026). Or comma-separated IPs/CIDRs.
    'trusted_proxies' => (function () {
        $value = trim((string) env('TRUSTED_PROXIES', ''));

        return strtolower($value) === 'cloudflare'
            ? [
                '173.245.48.0/20', '103.21.244.0/22', '103.22.200.0/22', '103.31.4.0/22',
                '141.101.64.0/18', '108.162.192.0/18', '190.93.240.0/20', '188.114.96.0/20',
                '197.234.240.0/22', '198.41.128.0/17', '162.158.0.0/15', '104.16.0.0/13',
                '104.24.0.0/14', '172.64.0.0/13', '131.0.72.0/22',
                '2400:cb00::/32', '2606:4700::/32', '2803:f800::/32', '2405:b500::/32',
                '2405:8100::/32', '2a06:98c0::/29', '2c0f:f248::/32',
            ]
            : array_values(array_filter(array_map('trim', explode(',', $value))));
    })(),
];
