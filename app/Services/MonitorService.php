<?php

namespace App\Services;

use App\Models\Contact;
use App\Models\DailyStat;
use App\Models\SendLog;
use App\Models\Setting;
use Carbon\Carbon;

class MonitorService
{
    private const BLACKLISTS = [
        'zen.spamhaus.org',
        'bl.spamcop.net',
        'b.barracudacentral.org',
        'dnsbl.sorbs.net',
        'spam.dnsbl.sorbs.net',
        'cbl.abuseat.org',
        'dnsbl-1.uceprotect.net',
    ];

    public function checkBlacklists(?string $ip = null): array
    {
        $ip = $ip ?: (Setting::get('vps_ip') ?: config('coldemail.vps_ip'));
        $results = [];

        if (!$ip) {
            return ['ip' => '', 'lists' => [], 'error' => 'No VPS IP configured'];
        }

        $reversed = implode('.', array_reverse(explode('.', $ip)));

        foreach (self::BLACKLISTS as $bl) {
            $lookup = "{$reversed}.{$bl}";
            $listed = false;

            try {
                $records = @dns_get_record($lookup, DNS_A);
                $listed = !empty($records);
            } catch (\Exception $e) {
                // DNS timeout or error — assume not listed
            }

            $results[] = [
                'blacklist' => $bl,
                'listed' => $listed,
                'status' => $listed ? 'LISTED' : 'CLEAN',
            ];
        }

        return ['ip' => $ip, 'lists' => $results, 'error' => null];
    }

    public function checkDnsRecords(string $domain): array
    {
        $result = [
            'domain' => $domain,
            'spf' => 'missing',
            'dkim' => 'missing',
            'dmarc' => 'missing',
            'mx' => 'missing',
            'issues' => [],
        ];

        // SPF
        try {
            $txtRecords = @dns_get_record($domain, DNS_TXT);
            foreach ($txtRecords ?: [] as $record) {
                if (isset($record['txt']) && str_contains($record['txt'], 'v=spf1')) {
                    $result['spf'] = 'pass';
                    break;
                }
            }
        } catch (\Exception $e) {
            $result['spf'] = 'error';
        }
        if ($result['spf'] !== 'pass') {
            $result['issues'][] = "SPF record missing for {$domain}";
        }

        // DKIM
        try {
            $dkimRecords = @dns_get_record("postal._domainkey.{$domain}", DNS_TXT);
            if (!empty($dkimRecords)) {
                $result['dkim'] = 'pass';
            }
        } catch (\Exception $e) {
            $result['dkim'] = 'error';
        }
        if ($result['dkim'] !== 'pass') {
            $result['issues'][] = "DKIM record missing for {$domain}";
        }

        // DMARC
        try {
            $dmarcRecords = @dns_get_record("_dmarc.{$domain}", DNS_TXT);
            foreach ($dmarcRecords ?: [] as $record) {
                if (isset($record['txt']) && str_contains($record['txt'], 'v=DMARC1')) {
                    $result['dmarc'] = 'pass';
                    break;
                }
            }
        } catch (\Exception $e) {
            $result['dmarc'] = 'error';
        }
        if ($result['dmarc'] !== 'pass') {
            $result['issues'][] = "DMARC record missing for {$domain}";
        }

        // MX
        try {
            $mxRecords = @dns_get_record($domain, DNS_MX);
            if (!empty($mxRecords)) {
                $result['mx'] = 'pass';
            }
        } catch (\Exception $e) {
            $result['mx'] = 'error';
        }
        if ($result['mx'] !== 'pass') {
            $result['issues'][] = "MX record missing for {$domain}";
        }

        return $result;
    }

    public function checkBounceRates(): array
    {
        $domains = [];
        for ($i = 1; $i <= 4; $i++) {
            $domain = Setting::get("domain_{$i}") ?: config("coldemail.domains." . ($i - 1), '');
            if ($domain) $domains[] = $domain;
        }

        $results = [];
        foreach ($domains as $domain) {
            $stats = DailyStat::where('domain', $domain)
                ->where('date', '>=', Carbon::today()->subDays(7)->toDateString())
                ->selectRaw('COALESCE(SUM(emails_sent), 0) as total, COALESCE(SUM(bounces), 0) as bounced')
                ->first();

            $total = $stats ? $stats->total : 0;
            $bounced = $stats ? $stats->bounced : 0;
            $rate = $total > 0 ? round($bounced / $total, 4) : 0;

            $status = 'ok';
            if ($rate >= 0.05) $status = 'critical';
            elseif ($rate >= 0.02) $status = 'warning';

            $results[$domain] = [
                'rate' => $rate,
                'rate_percent' => round($rate * 100, 2),
                'total_sent' => $total,
                'total_bounced' => $bounced,
                'status' => $status,
            ];
        }

        return $results;
    }

    public function checkSendStats(): array
    {
        $today = Carbon::today()->toDateString();

        $todayStats = DailyStat::where('date', $today)
            ->selectRaw('COALESCE(SUM(emails_sent), 0) as sent, COALESCE(SUM(bounces), 0) as bounced')
            ->first();

        $allTime = SendLog::count();

        $contactStats = Contact::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return [
            'today_sent' => $todayStats ? $todayStats->sent : 0,
            'today_bounced' => $todayStats ? $todayStats->bounced : 0,
            'all_time_total' => $allTime,
            'contacts' => $contactStats,
        ];
    }

    public function runFullCheck(): array
    {
        return [
            'blacklists' => $this->checkBlacklists(),
            'dns' => $this->checkAllDns(),
            'bounce_rates' => $this->checkBounceRates(),
            'send_stats' => $this->checkSendStats(),
            'checked_at' => Carbon::now()->toDateTimeString(),
        ];
    }

    private function checkAllDns(): array
    {
        $domains = [];
        for ($i = 1; $i <= 4; $i++) {
            $domain = Setting::get("domain_{$i}") ?: config("coldemail.domains." . ($i - 1), '');
            if ($domain) $domains[] = $domain;
        }

        $results = [];
        foreach ($domains as $domain) {
            $results[] = $this->checkDnsRecords($domain);
        }
        return $results;
    }
}
