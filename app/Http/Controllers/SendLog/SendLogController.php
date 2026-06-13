<?php

namespace App\Http\Controllers\SendLog;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\SendLog;
use Illuminate\Http\Request;

class SendLogController extends Controller
{
    public function index(Request $request)
    {
        $query = SendLog::with(['contact', 'campaign']);

        if ($request->filled('date_from')) {
            $query->where('sent_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('sent_at', '<=', $request->date_to . ' 23:59:59');
        }
        if ($request->filled('domain')) {
            $query->where('domain', $request->domain);
        }
        if ($request->filled('sender_email')) {
            $query->where('sender_email', $request->sender_email);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('campaign_id')) {
            $query->where('campaign_id', $request->campaign_id);
        }

        $logs = $query->orderBy('sent_at', 'desc')->paginate(30)->withQueryString();

        $campaigns = Campaign::orderBy('name')->get();

        $domains = SendLog::select('domain')->distinct()->pluck('domain');
        $senderEmails = SendLog::select('sender_email')->distinct()->pluck('sender_email');

        return view('send-logs.index', compact('logs', 'campaigns', 'domains', 'senderEmails'));
    }
}
