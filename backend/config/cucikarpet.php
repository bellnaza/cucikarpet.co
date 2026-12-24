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

    // The content calendar loaded by Admin › Instagram › "Import jadual" (and `php artisan social:import`).
    // Default: the cPanel git clone next to the app (~/repositories/cucikarpet.co, see deploy/cpanel-deploy.sh).
    'social_manifest' => env('CK_SOCIAL_MANIFEST', dirname(base_path()).'/repositories/cucikarpet.co/social/schedule/posts.json'),

    // Automatic WhatsApp to customers, sent from our own number through hub.cucinow.co
    // (POST /api/integrations/whatsapp/send). Off while the token is empty.
    'whatsapp_hub' => [
        'url' => env('CK_WA_HUB_URL', 'https://hub.cucinow.co'),
        'token' => env('CK_WA_HUB_TOKEN'),
    ],

    'areas' => ['Kuala Lumpur', 'Selangor', 'Luar kawasan'],

    'slots' => ['Pagi (9–12)', 'Petang (2–5)', 'Malam (8–10)'],

    // When each slot starts, for the cancellation deadline.
    'slot_starts' => ['Pagi (9–12)' => '09:00', 'Petang (2–5)' => '14:00', 'Malam (8–10)' => '20:00'],

    // Website bookings per pickup date + slot (unpaid holds count until they expire).
    'slot_capacity' => (int) env('CK_SLOT_CAPACITY', 4),

    // Online deposit at booking, as a percentage of the estimated total, paid through SecurePay.
    // 0 = no deposit. (Replaces the old fixed CK_DEPOSIT amount.)
    'deposit_percent' => (float) env('CK_DEPOSIT_PERCENT', 40),

    // Deposit by DuitNow QR or bank transfer, for customers who can't use FPX: shown on the tracking
    // page next to the FPX button; the admin confirms it after checking the receipt. Hidden while
    // there is neither a QR image (path under public/) nor an account number.
    'manual_deposit' => [
        'qr' => env('CK_DUITNOW_QR', 'assets/duitnow-qr.png'),
        'bank' => env('CK_BANK_NAME'),
        'account' => env('CK_BANK_ACCOUNT'),
        'holder' => env('CK_BANK_HOLDER'),
    ],

    // Minutes an unpaid booking holds its slot before it is cancelled.
    'deposit_hold_minutes' => (int) env('CK_DEPOSIT_HOLD_MINUTES', 60),

    // A cancellation at least this many hours before the pickup slot gets the deposit back.
    'refund_cutoff_hours' => (int) env('CK_REFUND_CUTOFF_HOURS', 24),

    // How long a visitor who came through a referral link (?ref=) is remembered, in days.
    'referral_days' => (int) env('CK_REFERRAL_DAYS', 30),

    // New paid bookings and cancellations are emailed here (empty = nobody).
    'admin_notify_email' => env('CK_ADMIN_NOTIFY_EMAIL', env('ADMIN_EMAIL')),

    // Google Tag Manager container for the public site. Loaded only when APP_ENV=production,
    // so local testing never shows up in Analytics. Set CK_GTM_ID= (empty) to turn it off.
    'gtm_id' => env('CK_GTM_ID', 'GTM-P2QSFLPM'),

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
