@extends('layouts.app')
@section('title', 'Send Logs')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Send Logs</h4>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <form action="{{ route('send-logs.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label fs-13">From</label>
                <input type="date" class="form-control form-control-sm" name="date_from" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fs-13">To</label>
                <input type="date" class="form-control form-control-sm" name="date_to" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fs-13">Domain</label>
                <select class="form-select form-select-sm" name="domain">
                    <option value="">All</option>
                    @foreach($domains as $d)
                        <option value="{{ $d }}" {{ request('domain') == $d ? 'selected' : '' }}>{{ $d }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fs-13">Status</label>
                <select class="form-select form-select-sm" name="status">
                    <option value="">All</option>
                    <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Sent</option>
                    <option value="bounced" {{ request('status') == 'bounced' ? 'selected' : '' }}>Bounced</option>
                    <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fs-13">Campaign</label>
                <select class="form-select form-select-sm" name="campaign_id">
                    <option value="">All</option>
                    @foreach($campaigns as $c)
                        <option value="{{ $c->id }}" {{ request('campaign_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-primary"><i class="ri-filter-line"></i> Filter</button>
                <a href="{{ route('send-logs.index') }}" class="btn btn-sm btn-light">Clear</a>
            </div>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive table-card">
            <table class="table table-hover table-centered align-middle mb-0">
                <thead class="text-muted table-light">
                    <tr>
                        <th>Sent At</th>
                        <th>Contact</th>
                        <th>Campaign</th>
                        <th>Step</th>
                        <th>Domain</th>
                        <th>Sender</th>
                        <th>Status</th>
                        <th>Message ID</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td class="text-muted">{{ $log->sent_at?->format('M d, H:i') }}</td>
                        <td>
                            @if($log->contact)
                                <a href="{{ route('contacts.show', $log->contact) }}">{{ $log->contact->email }}</a>
                            @else
                                N/A
                            @endif
                        </td>
                        <td>{{ $log->campaign->name ?? 'N/A' }}</td>
                        <td><span class="badge bg-primary-subtle text-primary">{{ $log->step + 1 }}</span></td>
                        <td>{{ $log->domain }}</td>
                        <td class="fs-13">{{ $log->sender_email }}</td>
                        <td>
                            <span class="badge {{ $log->status === 'sent' ? 'bg-success-subtle text-success' : ($log->status === 'bounced' ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-warning') }}">
                                {{ ucfirst($log->status) }}
                            </span>
                        </td>
                        <td class="fs-13 text-muted">{{ Str::limit($log->postal_message_id, 15) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No send logs found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $logs->links() }}</div>
    </div>
</div>
@endsection
