<?php

namespace App\Services;

use App\Models\DailyStat;
use App\Models\Setting;
use Carbon\Carbon;

class DomainRotationService
{
    private WarmupService $warmupService;

    public function __construct(WarmupService $warmupService)
    {
        $this->warmupService = $warmupService;
    }

    private function getDomains(): array
    {
        $domains = [];
        for ($i = 1; $i <= 4; $i++) {
            $domain = Setting::get("domain_{$i}") ?: config("coldemail.domains." . ($i - 1), '');
            if ($domain) {
                $domains[] = $domain;
            }
        }
        return $domains;
    }

    private function getSenders(): array
    {
        $senders = [];
        $domains = $this->getDomains();

        for ($i = 1; $i <= 4; $i++) {
            $domain = $domains[$i - 1] ?? '';
            if (!$domain) continue;

            $raw = Setting::get("senders_domain_{$i}") ?: env("SENDERS_DOMAIN_{$i}", '');
            if (!$raw) continue;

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
    }

    public function getRestingDomainIndex(): int
    {
        $domains = $this->getDomains();
        if (count($domains) <= 1) return -1;

        $baseDate = Carbon::parse('2026-01-01');
        $daysDiff = $baseDate->diffInDays(Carbon::today());

        return $daysDiff % count($domains);
    }

    public function getActiveDomains(): array
    {
        $domains = $this->getDomains();
        $restingIndex = $this->getRestingDomainIndex();

        if ($restingIndex < 0) return $domains;

        return array_values(array_filter($domains, fn($_, $i) => $i !== $restingIndex, ARRAY_FILTER_USE_BOTH));
    }

    public function getActiveSenders(): array
    {
        $activeDomains = $this->getActiveDomains();
        $allSenders = $this->getSenders();
        $today = Carbon::today()->toDateString();
        $result = [];

        foreach ($activeDomains as $domain) {
            $domainSenders = $allSenders[$domain] ?? [];
            foreach ($domainSenders as $sender) {
                $stat = DailyStat::where('date', $today)
                    ->where('sender_email', $sender['email'])
                    ->first();

                $result[] = [
                    'name' => $sender['name'],
                    'email' => $sender['email'],
                    'domain' => $domain,
                    'sent_today' => $stat ? $stat->emails_sent : 0,
                ];
            }
        }

        usort($result, fn($a, $b) => $a['sent_today'] <=> $b['sent_today']);

        return $result;
    }

    public function pickSender(): ?array
    {
        $dailyLimit = $this->warmupService->getDailyLimit();
        if ($dailyLimit <= 0) return null;

        $senders = $this->getActiveSenders();

        foreach ($senders as $sender) {
            if ($sender['sent_today'] < $dailyLimit) {
                return $sender;
            }
        }

        return null;
    }

    public function getRotationStatus(): array
    {
        $domains = $this->getDomains();
        $restingIndex = $this->getRestingDomainIndex();
        $activeDomains = $this->getActiveDomains();
        $dailyLimit = $this->warmupService->getDailyLimit();
        $senders = $this->getActiveSenders();

        $totalSent = array_sum(array_column($senders, 'sent_today'));
        $totalCapacity = count($senders) * $dailyLimit;

        $senderDetails = array_map(function ($s) use ($dailyLimit) {
            return array_merge($s, [
                'remaining' => max(0, $dailyLimit - $s['sent_today']),
                'daily_limit' => $dailyLimit,
            ]);
        }, $senders);

        return [
            'date' => Carbon::today()->toDateString(),
            'all_domains' => $domains,
            'resting_domain' => $restingIndex >= 0 ? ($domains[$restingIndex] ?? null) : null,
            'resting_index' => $restingIndex,
            'active_domains' => $activeDomains,
            'daily_limit_per_inbox' => $dailyLimit,
            'senders' => $senderDetails,
            'total_sent_today' => $totalSent,
            'total_capacity' => $totalCapacity,
        ];
    }
}
