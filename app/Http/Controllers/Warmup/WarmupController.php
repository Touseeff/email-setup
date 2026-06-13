<?php

namespace App\Http\Controllers\Warmup;

use App\Http\Controllers\Controller;
use App\Services\WarmupService;

class WarmupController extends Controller
{
    public function index(WarmupService $warmupService)
    {
        $warmupStatus = $warmupService->getWarmupStatus();
        return view('warmup.index', compact('warmupStatus'));
    }
}
