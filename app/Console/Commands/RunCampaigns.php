<?php

namespace App\Console\Commands;

use App\Services\CampaignService;
use Illuminate\Console\Command;

class RunCampaigns extends Command
{
    protected $signature = 'email:run-campaigns {--campaign= : Optional campaign ID to run}';
    protected $description = 'Process pending campaign sends';

    public function handle(CampaignService $campaignService): int
    {
        $campaignId = $this->option('campaign') ? (int) $this->option('campaign') : null;

        $this->info("Running campaigns" . ($campaignId ? " (ID: {$campaignId})" : " (all active)") . "...");

        $result = $campaignService->runCampaign($campaignId);

        if ($result['success']) {
            $this->info("Completed! Sent: {$result['sent']}, Skipped: {$result['skipped']}");
            return 0;
        }

        $this->warn("Skipped: " . $result['reason']);
        return 0;
    }
}
