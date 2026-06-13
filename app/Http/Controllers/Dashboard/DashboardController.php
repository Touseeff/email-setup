<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Contact;
use App\Models\DailyStat;
use App\Models\SendLog;
use App\Services\DomainRotationService;
use App\Services\MonitorService;
use App\Services\WarmupService;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(
        DomainRotationService $rotationService,
        WarmupService $warmupService,
        MonitorService $monitorService
    ) {
        // Stats cards
        $totalContacts = Contact::count();
        $activeCampaigns = Campaign::active()->count();

        $today = Carbon::today()->toDateString();
        $todayStats = DailyStat::where('date', $today)
            ->selectRaw('COALESCE(SUM(emails_sent), 0) as sent, COALESCE(SUM(bounces), 0) as bounced')
            ->first();
        $emailsSentToday = $todayStats ? $todayStats->sent : 0;

        $bounceRates = $monitorService->checkBounceRates();
        $avgBounceRate = 0;
        if (!empty($bounceRates)) {
            $rates = array_column($bounceRates, 'rate_percent');
            $avgBounceRate = count($rates) > 0 ? round(array_sum($rates) / count($rates), 2) : 0;
        }

        // 7-day send volume chart
        $sendVolumeData = DailyStat::where('date', '>=', Carbon::today()->subDays(6)->toDateString())
            ->selectRaw('date, SUM(emails_sent) as total_sent, SUM(bounces) as total_bounced')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Domain breakdown
        $domainBreakdown = DailyStat::where('date', '>=', Carbon::today()->subDays(6)->toDateString())
            ->selectRaw('domain, SUM(emails_sent) as total')
            ->groupBy('domain')
            ->get();

        // Recent activity
        $recentActivity = SendLog::with(['contact', 'campaign'])
            ->orderBy('sent_at', 'desc')
            ->limit(10)
            ->get();

        // Rotation & warmup status
        $rotationStatus = $rotationService->getRotationStatus();
        $warmupStatus = $warmupService->getWarmupStatus();

        return view('dashboard.index', compact(
            'totalContacts',
            'activeCampaigns',
            'emailsSentToday',
            'avgBounceRate',
            'sendVolumeData',
            'domainBreakdown',
            'recentActivity',
            'rotationStatus',
            'warmupStatus'
        ));
    }
}
