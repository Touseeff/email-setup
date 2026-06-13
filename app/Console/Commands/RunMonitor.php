<?php

namespace App\Console\Commands;

use App\Services\MonitorService;
use Illuminate\Console\Command;

class RunMonitor extends Command
{
    protected $signature = 'email:monitor';
    protected $description = 'Run full deliverability health check';

    public function handle(MonitorService $monitorService): int
    {
        $this->info("Running deliverability check...\n");

        $report = $monitorService->runFullCheck();

        // Blacklists
        $this->info("=== BLACKLIST CHECK ===");
        $this->line("VPS IP: " . ($report['blacklists']['ip'] ?: 'Not configured'));
        if (isset($report['blacklists']['lists'])) {
            foreach ($report['blacklists']['lists'] as $bl) {
                $icon = $bl['listed'] ? 'LISTED' : 'CLEAN';
                $this->line("  {$bl['blacklist']}: {$icon}");
            }
        }

        // DNS
        $this->newLine();
        $this->info("=== DNS RECORDS ===");
        foreach ($report['dns'] as $dns) {
            $this->line("  {$dns['domain']}: SPF={$dns['spf']} DKIM={$dns['dkim']} DMARC={$dns['dmarc']} MX={$dns['mx']}");
            foreach ($dns['issues'] as $issue) {
                $this->warn("    Issue: {$issue}");
            }
        }

        // Bounce Rates
        $this->newLine();
        $this->info("=== BOUNCE RATES (7-day) ===");
        foreach ($report['bounce_rates'] as $domain => $data) {
            $this->line("  {$domain}: {$data['rate_percent']}% ({$data['status']}) - {$data['total_sent']} sent, {$data['total_bounced']} bounced");
        }

        // Send Stats
        $this->newLine();
        $this->info("=== SEND STATISTICS ===");
        $this->line("  Today: {$report['send_stats']['today_sent']} sent, {$report['send_stats']['today_bounced']} bounced");
        $this->line("  All-time: {$report['send_stats']['all_time_total']} total");

        return 0;
    }
}
