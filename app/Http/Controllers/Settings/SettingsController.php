<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $fields = [
            'vps_ip', 'postal_url', 'postal_api_key',
            'domain_1', 'domain_2', 'domain_3', 'domain_4',
            'senders_domain_1', 'senders_domain_2', 'senders_domain_3', 'senders_domain_4',
            'send_start_hour', 'send_end_hour', 'timezone',
            'max_bounce_rate', 'max_complaint_rate', 'min_send_interval', 'max_send_interval',
            'warmup_start_date', 'max_emails_per_inbox_per_day',
        ];

        $groups = [
            'vps_ip' => 'postal', 'postal_url' => 'postal', 'postal_api_key' => 'postal',
            'domain_1' => 'domains', 'domain_2' => 'domains', 'domain_3' => 'domains', 'domain_4' => 'domains',
            'senders_domain_1' => 'domains', 'senders_domain_2' => 'domains', 'senders_domain_3' => 'domains', 'senders_domain_4' => 'domains',
            'send_start_hour' => 'sending', 'send_end_hour' => 'sending', 'timezone' => 'sending',
            'max_bounce_rate' => 'safety', 'max_complaint_rate' => 'safety', 'min_send_interval' => 'safety', 'max_send_interval' => 'safety',
            'warmup_start_date' => 'warmup', 'max_emails_per_inbox_per_day' => 'warmup',
        ];

        foreach ($fields as $field) {
            if ($request->has($field)) {
                Setting::set($field, $request->input($field), $groups[$field] ?? 'general');
            }
        }

        return redirect()->route('settings.index')->with('success', 'Settings saved successfully.');
    }

    public function testConnection()
    {
        $url = Setting::get('postal_url') ?: config('coldemail.postal_url');
        $key = Setting::get('postal_api_key') ?: config('coldemail.postal_api_key');

        if (!$url || !$key) {
            return response()->json(['success' => false, 'error' => 'Postal URL or API key not configured']);
        }

        try {
            $response = Http::withHeaders([
                'X-Server-API-Key' => $key,
            ])->timeout(10)->get(rtrim($url, '/') . '/api/v1/messages');

            if ($response->successful() || $response->status() === 200) {
                return response()->json(['success' => true, 'message' => 'Connection successful']);
            }

            return response()->json(['success' => false, 'error' => 'HTTP ' . $response->status()]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }
}
