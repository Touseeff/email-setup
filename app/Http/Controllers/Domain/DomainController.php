<?php

namespace App\Http\Controllers\Domain;

use App\Http\Controllers\Controller;
use App\Services\DomainRotationService;

class DomainController extends Controller
{
    public function index(DomainRotationService $rotationService)
    {
        $rotationStatus = $rotationService->getRotationStatus();
        return view('domains.index', compact('rotationStatus'));
    }
}
