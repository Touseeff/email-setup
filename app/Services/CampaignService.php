<?php

namespace App\Services;

use App\Models\Campaign;
use App\Models\Contact;
use App\Models\EmailTemplate;
use App\Models\SendLog;
use App\Models\Setting;
use Carbon\Carbon;

class CampaignService
{
    private const DEFAULT_SEQUENCE = ['initial', 'followup_1', 'followup_2', 'breakup'];
    private const DEFAULT_DELAYS = [0, 3, 5, 7];

    private PostalSenderService $senderService;
    private DomainRotationService $rotationService;
    private WarmupService $warmupService;

    public function __construct(
        PostalSenderService $senderService,
        DomainRotationService $rotationService,
        WarmupService $warmupService
    ) {
        $this->senderService = $senderService;
        $this->rotationService = $rotationService;
        $this->warmupService = $warmupService;
    }

    public function createCampaign(string $name, ?array $sequence = null, ?array $delays = null): Campaign
    {
        return Campaign::create([
            'name' => $name,
            'template_sequence' => $sequence ?? self::DEFAULT_SEQUENCE,
            'delay_days' => $delays ?? self::DEFAULT_DELAYS,
            'status' => 'active',
        ]);
    }

    public function checkSafety(): array
    {
        // Check business hours
        $startHour = (int) (Setting::get('send_start_hour') ?: config('coldemail.send_start_hour'));
        $endHour = (int) (Setting::get('send_end_hour') ?: config('coldemail.send_end_hour'));
        $currentHour = (int) Carbon::now(Setting::get('timezone') ?: config('coldemail.timezone'))->format('G');

        if ($currentHour < $startHour || $currentHour >= $endHour) {
            return ['safe' => false, 'reason' => "Outside business hours ({$startHour}:00 - {$endHour}:00). Current: {$currentHour}:00"];
        }

        // Check bounce rates per active domain
        $maxBounceRate = (float) (Setting::get('max_bounce_rate') ?: config('coldemail.max_bounce_rate'));
        $activeDomains = $this->rotationService->getActiveDomains();

        foreach ($activeDomains as $domain) {
            $bounceRate = $this->getBounceRate($domain);
            if ($bounceRate > $maxBounceRate) {
                return ['safe' => false, 'reason' => "Bounce rate for {$domain} is {$bounceRate} (max: {$maxBounceRate})"];
            }
        }

        return ['safe' => true, 'reason' => ''];
    }

    public function runCampaign(?int $campaignId = null): array
    {
        $safety = $this->checkSafety();
        if (!$safety['safe']) {
            return ['success' => false, 'reason' => $safety['reason'], 'sent' => 0, 'skipped' => 0];
        }

        $campaigns = $campaignId
            ? Campaign::where('id', $campaignId)->active()->get()
            : Campaign::active()->get();

        $totalSent = 0;
        $totalSkipped = 0;

        foreach ($campaigns as $campaign) {
            $result = $this->processCampaign($campaign);
            $totalSent += $result['sent'];
            $totalSkipped += $result['skipped'];
        }

        return ['success' => true, 'reason' => '', 'sent' => $totalSent, 'skipped' => $totalSkipped];
    }

    private function processCampaign(Campaign $campaign): array
    {
        $sent = 0;
        $skipped = 0;
        $sequence = $campaign->template_sequence;
        $delays = $campaign->delay_days;
        $contacts = Contact::active()->orderBy('id')->get();

        foreach ($contacts as $contact) {
            // Get last send for this contact in this campaign
            $lastSend = SendLog::where('contact_id', $contact->id)
                ->where('campaign_id', $campaign->id)
                ->orderBy('step', 'desc')
                ->first();

            // Determine next step
            if (!$lastSend) {
                $nextStep = 0;
            } else {
                $nextStep = $lastSend->step + 1;
            }

            // Check if sequence complete
            if ($nextStep >= count($sequence)) {
                $skipped++;
                continue;
            }

            // Check delay
            if ($lastSend) {
                $daysSinceLastSend = $lastSend->sent_at->diffInDays(Carbon::now());
                $requiredDelay = $delays[$nextStep] ?? 0;
                if ($daysSinceLastSend < $requiredDelay) {
                    $skipped++;
                    continue;
                }
            }

            // Pick sender
            $sender = $this->rotationService->pickSender();
            if (!$sender) {
                break; // All senders at limit
            }

            // Render template
            $templateName = $sequence[$nextStep];
            $rendered = $this->renderTemplate($templateName, [
                'first_name' => $contact->first_name ?: 'there',
                'last_name' => $contact->last_name ?: '',
                'company' => $contact->company ?: 'your company',
                'sender_name' => $sender['name'],
                'sender_email' => $sender['email'],
            ]);

            if (!$rendered) {
                $skipped++;
                continue;
            }

            // Send
            $result = $this->senderService->sendEmail(
                $contact->email,
                $sender['name'],
                $sender['email'],
                $rendered['subject'],
                $rendered['body'],
                $contact->id,
                $campaign->id,
                $nextStep
            );

            if ($result['success']) {
                $sent++;
                // Delay between sends
                if ($sent > 0) {
                    $this->senderService->sendWithDelay();
                }
            } else {
                $skipped++;
            }
        }

        return ['sent' => $sent, 'skipped' => $skipped];
    }

    public function renderTemplate(string $templateName, array $variables): ?array
    {
        $template = EmailTemplate::where('name', $templateName)->first();
        if (!$template) {
            return null;
        }

        $subject = $template->subject_line;
        $body = $template->body;

        // Replace variables using str_replace
        $search = [];
        $replace = [];
        foreach ($variables as $key => $value) {
            $search[] = '{{ ' . $key . ' }}';
            $replace[] = $value;
        }

        $subject = str_replace($search, $replace, $subject);
        $body = str_replace($search, $replace, $body);

        return ['subject' => $subject, 'body' => $body];
    }

    private function getBounceRate(string $domain, int $days = 7): float
    {
        $stats = \App\Models\DailyStat::where('domain', $domain)
            ->where('date', '>=', Carbon::today()->subDays($days)->toDateString())
            ->selectRaw('COALESCE(SUM(emails_sent), 0) as total, COALESCE(SUM(bounces), 0) as bounced')
            ->first();

        if (!$stats || $stats->total == 0) {
            return 0.0;
        }

        return round($stats->bounced / $stats->total, 4);
    }
}
