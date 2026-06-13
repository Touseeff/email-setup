<?php

return [
    'vps_ip' => env('VPS_IP', ''),
    'postal_url' => env('POSTAL_URL', ''),
    'postal_api_key' => env('POSTAL_API_KEY', ''),

    'domains' => array_filter([
        env('DOMAIN_1', ''),
        env('DOMAIN_2', ''),
        env('DOMAIN_3', ''),
        env('DOMAIN_4', ''),
    ]),

    'senders' => (function () {
        $senders = [];
        for ($i = 1; $i <= 4; $i++) {
            $domain = env("DOMAIN_{$i}", '');
            $raw = env("SENDERS_DOMAIN_{$i}", '');
            if (!$domain || !$raw) continue;

            $entries = [];
            foreach (explode(',', $raw) as $pair) {
                $pair = trim($pair);
                if (!str_contains($pair, ':')) continue;
                [$name, $email] = explode(':', $pair, 2);
                $entries[] = ['name' => trim($name), 'email' => trim($email)];
            }
            if ($entries) {
                $senders[$domain] = $entries;
            }
        }
        return $senders;
    })(),

    'warmup_start_date' => env('WARMUP_START_DATE', '2026-05-26'),
    'max_emails_per_inbox_per_day' => (int) env('MAX_EMAILS_PER_INBOX_PER_DAY', 40),

    'send_start_hour' => (int) env('SEND_START_HOUR', 9),
    'send_end_hour' => (int) env('SEND_END_HOUR', 17),
    'timezone' => env('COLDEMAIL_TIMEZONE', 'US/Eastern'),

    'max_bounce_rate' => (float) env('MAX_BOUNCE_RATE', 0.02),
    'max_complaint_rate' => (float) env('MAX_COMPLAINT_RATE', 0.001),
    'min_send_interval' => (int) env('MIN_SEND_INTERVAL_SECONDS', 120),
    'max_send_interval' => (int) env('MAX_SEND_INTERVAL_SECONDS', 300),
];
