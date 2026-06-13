<?php

namespace App\Services;

use App\Models\Setting;
use Carbon\Carbon;

class WarmupService
{
    private const WARMUP_SCHEDULE = [
        1 => 5,
        2 => 15,
        3 => 25,
        4 => 35,
        5 => 40,
    ];

    public function getWarmupWeek(): int
    {
        $startDate = Setting::get('warmup_start_date', config('coldemail.warmup_start_date'));

        try {
            $start = Carbon::parse($startDate);
        } catch (\Exception $e) {
            return 99;
        }

        $today = Carbon::today();

        if ($today->lt($start)) {
            return 0;
        }

        $daysElapsed = $start->diffInDays($today);
        return (int) floor($daysElapsed / 7) + 1;
    }

    public function getDailyLimit(): int
    {
        $week = $this->getWarmupWeek();

        if ($week === 0) {
            return 0;
        }

        $maxPerInbox = (int) (Setting::get('max_emails_per_inbox_per_day') ?? config('coldemail.max_emails_per_inbox_per_day'));

        if ($week >= 6) {
            return $maxPerInbox;
        }

        return self::WARMUP_SCHEDULE[$week] ?? $maxPerInbox;
    }

    public function getWarmupStatus(): array
    {
        $week = $this->getWarmupWeek();
        $limit = $this->getDailyLimit();
        $startDate = Setting::get('warmup_start_date', config('coldemail.warmup_start_date'));

        if ($week === 0) {
            $phase = 'not_started';
            $guidance = 'Warm-up has not started yet. Adjust your warm-up start date in settings.';
        } elseif ($week <= 5) {
            $phase = 'warming_up';
            $guidanceMap = [
                1 => 'Week 1: Send only to known contacts who will reply. Keep volume at 5/inbox/day.',
                2 => 'Week 2: Gradually increasing. Monitor bounce rates closely.',
                3 => 'Week 3: Mid warm-up. Check spam folder placement with test emails.',
                4 => 'Week 4: Almost there. Maintain steady sending patterns.',
                5 => 'Week 5: Final warm-up week. Approaching steady state volume.',
            ];
            $guidance = $guidanceMap[$week];
        } else {
            $phase = 'steady_state';
            $guidance = 'Warm-up complete. Sending at full capacity. Monitor deliverability weekly.';
        }

        return [
            'start_date' => $startDate,
            'current_week' => $week,
            'daily_limit_per_inbox' => $limit,
            'phase' => $phase,
            'guidance' => $guidance,
            'schedule' => self::WARMUP_SCHEDULE,
        ];
    }
}
