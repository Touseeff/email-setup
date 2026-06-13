<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class DefaultSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Postal
            ['key' => 'vps_ip', 'value' => '', 'group' => 'postal'],
            ['key' => 'postal_url', 'value' => '', 'group' => 'postal'],
            ['key' => 'postal_api_key', 'value' => '', 'group' => 'postal'],

            // Domains
            ['key' => 'domain_1', 'value' => '', 'group' => 'domains'],
            ['key' => 'domain_2', 'value' => '', 'group' => 'domains'],
            ['key' => 'domain_3', 'value' => '', 'group' => 'domains'],
            ['key' => 'domain_4', 'value' => '', 'group' => 'domains'],

            // Senders
            ['key' => 'senders_domain_1', 'value' => '', 'group' => 'domains'],
            ['key' => 'senders_domain_2', 'value' => '', 'group' => 'domains'],
            ['key' => 'senders_domain_3', 'value' => '', 'group' => 'domains'],
            ['key' => 'senders_domain_4', 'value' => '', 'group' => 'domains'],

            // Sending schedule
            ['key' => 'send_start_hour', 'value' => '9', 'group' => 'sending'],
            ['key' => 'send_end_hour', 'value' => '17', 'group' => 'sending'],
            ['key' => 'timezone', 'value' => 'US/Eastern', 'group' => 'sending'],

            // Safety
            ['key' => 'max_bounce_rate', 'value' => '0.02', 'group' => 'safety'],
            ['key' => 'max_complaint_rate', 'value' => '0.001', 'group' => 'safety'],
            ['key' => 'min_send_interval', 'value' => '120', 'group' => 'safety'],
            ['key' => 'max_send_interval', 'value' => '300', 'group' => 'safety'],

            // Warmup
            ['key' => 'warmup_start_date', 'value' => '2026-05-26', 'group' => 'warmup'],
            ['key' => 'max_emails_per_inbox_per_day', 'value' => '40', 'group' => 'warmup'],
        ];

        foreach ($settings as $setting) {
            Setting::firstOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
