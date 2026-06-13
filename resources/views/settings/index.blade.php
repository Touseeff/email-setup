@extends('layouts.app')
@section('title', 'Settings')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Settings</h4>
        </div>
    </div>
</div>

<form action="{{ route('settings.update') }}" method="POST">
    @csrf @method('PUT')

    <div class="row">
        <!-- Postal Configuration -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="ri-server-line me-1"></i> Postal Configuration</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">VPS IP Address</label>
                        <input type="text" class="form-control" name="vps_ip" value="{{ $settings['vps_ip'] ?? '' }}" placeholder="e.g. 185.199.110.1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Postal URL</label>
                        <input type="url" class="form-control" name="postal_url" value="{{ $settings['postal_url'] ?? '' }}" placeholder="https://postal.yourdomain.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Postal API Key</label>
                        <div class="input-group">
                            <input type="password" class="form-control" name="postal_api_key" value="{{ $settings['postal_api_key'] ?? '' }}" id="api-key-input">
                            <button type="button" class="btn btn-outline-secondary" onclick="toggleApiKey()"><i class="ri-eye-line"></i></button>
                        </div>
                    </div>
                    <button type="button" class="btn btn-soft-info btn-sm" onclick="testConnection()">
                        <i class="ri-link me-1"></i> Test Connection
                    </button>
                    <span id="connection-result" class="ms-2 fs-13"></span>
                </div>
            </div>
        </div>

        <!-- Sending Schedule -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="ri-time-line me-1"></i> Sending Schedule</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Start Hour</label>
                            <input type="number" class="form-control" name="send_start_hour" value="{{ $settings['send_start_hour'] ?? '9' }}" min="0" max="23">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">End Hour</label>
                            <input type="number" class="form-control" name="send_end_hour" value="{{ $settings['send_end_hour'] ?? '17' }}" min="0" max="23">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Timezone</label>
                        <input type="text" class="form-control" name="timezone" value="{{ $settings['timezone'] ?? 'US/Eastern' }}">
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Min Send Interval (sec)</label>
                            <input type="number" class="form-control" name="min_send_interval" value="{{ $settings['min_send_interval'] ?? '120' }}">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Max Send Interval (sec)</label>
                            <input type="number" class="form-control" name="max_send_interval" value="{{ $settings['max_send_interval'] ?? '300' }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Domains -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="ri-global-line me-1"></i> Domains & Senders</h5>
                </div>
                <div class="card-body">
                    @for($i = 1; $i <= 4; $i++)
                    <div class="mb-3 pb-3 {{ $i < 4 ? 'border-bottom' : '' }}">
                        <div class="mb-2">
                            <label class="form-label">Domain {{ $i }}</label>
                            <input type="text" class="form-control" name="domain_{{ $i }}" value="{{ $settings["domain_{$i}"] ?? '' }}" placeholder="e.g. domain{{ $i }}.com">
                        </div>
                        <div>
                            <label class="form-label fs-13">Senders (Name:email, comma separated)</label>
                            <input type="text" class="form-control form-control-sm" name="senders_domain_{{ $i }}" value="{{ $settings["senders_domain_{$i}"] ?? '' }}" placeholder="John:john@domain{{ $i }}.com,Jane:jane@domain{{ $i }}.com">
                        </div>
                    </div>
                    @endfor
                </div>
            </div>
        </div>

        <!-- Safety & Warmup -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="ri-shield-line me-1"></i> Safety Limits</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Max Bounce Rate</label>
                            <input type="text" class="form-control" name="max_bounce_rate" value="{{ $settings['max_bounce_rate'] ?? '0.02' }}">
                            <small class="text-muted">0.02 = 2%</small>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Max Complaint Rate</label>
                            <input type="text" class="form-control" name="max_complaint_rate" value="{{ $settings['max_complaint_rate'] ?? '0.001' }}">
                            <small class="text-muted">0.001 = 0.1%</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="ri-fire-line me-1"></i> Warm-up Configuration</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Warm-up Start Date</label>
                            <input type="date" class="form-control" name="warmup_start_date" value="{{ $settings['warmup_start_date'] ?? '' }}">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Max Emails/Inbox/Day</label>
                            <input type="number" class="form-control" name="max_emails_per_inbox_per_day" value="{{ $settings['max_emails_per_inbox_per_day'] ?? '40' }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <button type="submit" class="btn btn-success"><i class="ri-save-line me-1"></i> Save Settings</button>
        </div>
    </div>
</form>
@endsection

@push('custom-scripts')
<script>
function toggleApiKey() {
    var input = document.getElementById('api-key-input');
    input.type = input.type === 'password' ? 'text' : 'password';
}

function testConnection() {
    var result = document.getElementById('connection-result');
    result.innerHTML = '<span class="text-info">Testing...</span>';

    fetch('/settings/test-connection', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            result.innerHTML = '<span class="text-success"><i class="ri-check-line"></i> ' + data.message + '</span>';
        } else {
            result.innerHTML = '<span class="text-danger"><i class="ri-close-line"></i> ' + data.error + '</span>';
        }
    });
}
</script>
@endpush
