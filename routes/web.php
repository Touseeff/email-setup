<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Campaign\CampaignController;
use App\Http\Controllers\Contact\ContactController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Domain\DomainController;
use App\Http\Controllers\Monitor\MonitorController;
use App\Http\Controllers\SendLog\SendLogController;
use App\Http\Controllers\Settings\SettingsController;
use App\Http\Controllers\Template\TemplateController;
use App\Http\Controllers\Warmup\WarmupController;
use Illuminate\Support\Facades\Route;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/', fn() => redirect('/dashboard'));

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Campaigns
    Route::resource('campaigns', CampaignController::class);
    Route::post('/campaigns/{campaign}/toggle-status', [CampaignController::class, 'toggleStatus'])->name('campaigns.toggle');
    Route::post('/campaigns/{campaign}/run', [CampaignController::class, 'run'])->name('campaigns.run');

    // Contacts
    Route::get('/contacts/import', [ContactController::class, 'import'])->name('contacts.import');
    Route::post('/contacts/import', [ContactController::class, 'processImport'])->name('contacts.processImport');
    Route::get('/contacts/export', [ContactController::class, 'export'])->name('contacts.export');
    Route::post('/contacts/{contact}/opt-out', [ContactController::class, 'optOut'])->name('contacts.optOut');
    Route::resource('contacts', ContactController::class)->except(['create', 'edit', 'update']);

    // Templates
    Route::get('/templates/{template}/preview', [TemplateController::class, 'preview'])->name('templates.preview');
    Route::resource('templates', TemplateController::class);

    // Domains & Senders
    Route::get('/domains', [DomainController::class, 'index'])->name('domains.index');

    // Warm-up
    Route::get('/warmup', [WarmupController::class, 'index'])->name('warmup.index');

    // Monitor / Health
    Route::get('/monitor', [MonitorController::class, 'index'])->name('monitor.index');
    Route::post('/monitor/check', [MonitorController::class, 'runCheck'])->name('monitor.check');
    Route::post('/monitor/blacklists', [MonitorController::class, 'checkBlacklists'])->name('monitor.blacklists');
    Route::post('/monitor/dns/{domain}', [MonitorController::class, 'checkDns'])->name('monitor.dns');

    // Send Logs
    Route::get('/send-logs', [SendLogController::class, 'index'])->name('send-logs.index');

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/test-connection', [SettingsController::class, 'testConnection'])->name('settings.testConnection');
});
