<?php

namespace App\Http\Controllers\Monitor;

use App\Http\Controllers\Controller;
use App\Services\MonitorService;

class MonitorController extends Controller
{
    public function index(MonitorService $monitorService)
    {
        $report = $monitorService->runFullCheck();
        return view('monitor.index', compact('report'));
    }

    public function runCheck(MonitorService $monitorService)
    {
        return response()->json($monitorService->runFullCheck());
    }

    public function checkBlacklists(MonitorService $monitorService)
    {
        return response()->json($monitorService->checkBlacklists());
    }

    public function checkDns(string $domain, MonitorService $monitorService)
    {
        return response()->json($monitorService->checkDnsRecords($domain));
    }
}
