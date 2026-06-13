@extends('layouts.app')
@section('title', 'Monitor / Health')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Monitor / Health</h4>
            <div class="page-title-right">
                <button class="btn btn-primary btn-sm" onclick="runFullCheck()" id="check-btn">
                    <i class="ri-refresh-line me-1"></i> Run Full Check
                </button>
                <span class="text-muted ms-2 fs-13">Last: {{ $report['checked_at'] }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Blacklist Check -->
<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="ri-spam-2-line text-danger me-1"></i> Blacklist Check</h5>
            </div>
            <div class="card-body">
                <p class="mb-3"><strong>VPS IP:</strong> {{ $report['blacklists']['ip'] ?: 'Not configured' }}</p>
                @if(isset($report['blacklists']['lists']))
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <tbody>
                            @foreach($report['blacklists']['lists'] as $bl)
                            <tr>
                                <td>{{ $bl['blacklist'] }}</td>
                                <td class="text-end">
                                    <span class="badge dns-badge {{ $bl['listed'] ? 'bg-danger' : 'bg-success' }}">
                                        {{ $bl['status'] }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Send Stats -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="ri-bar-chart-line text-primary me-1"></i> Send Statistics</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6 mb-3">
                        <p class="text-muted mb-1">Today Sent</p>
                        <h4 class="mb-0">{{ $report['send_stats']['today_sent'] }}</h4>
                    </div>
                    <div class="col-6 mb-3">
                        <p class="text-muted mb-1">Today Bounced</p>
                        <h4 class="mb-0 {{ $report['send_stats']['today_bounced'] > 0 ? 'text-danger' : '' }}">{{ $report['send_stats']['today_bounced'] }}</h4>
                    </div>
                    <div class="col-6">
                        <p class="text-muted mb-1">All-Time Total</p>
                        <h4 class="mb-0">{{ $report['send_stats']['all_time_total'] }}</h4>
                    </div>
                    <div class="col-6">
                        <p class="text-muted mb-1">Contacts</p>
                        @foreach($report['send_stats']['contacts'] as $status => $count)
                            <span class="badge bg-light text-dark border me-1">{{ $status }}: {{ $count }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- DNS Records -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="ri-dns-line text-info me-1"></i> DNS Records</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-centered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Domain</th>
                                <th>SPF</th>
                                <th>DKIM</th>
                                <th>DMARC</th>
                                <th>MX</th>
                                <th>Issues</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($report['dns'] as $dns)
                            <tr>
                                <td class="fw-medium">{{ $dns['domain'] }}</td>
                                @foreach(['spf', 'dkim', 'dmarc', 'mx'] as $check)
                                <td>
                                    <span class="badge dns-badge {{ $dns[$check] === 'pass' ? 'bg-success' : ($dns[$check] === 'error' ? 'bg-warning' : 'bg-danger') }}">
                                        {{ strtoupper($dns[$check]) }}
                                    </span>
                                </td>
                                @endforeach
                                <td>
                                    @if(empty($dns['issues']))
                                        <span class="text-success fs-13"><i class="ri-check-line"></i> All good</span>
                                    @else
                                        @foreach($dns['issues'] as $issue)
                                            <span class="text-danger fs-13">{{ $issue }}</span><br>
                                        @endforeach
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">No domains configured</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bounce Rates -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="ri-error-warning-line text-warning me-1"></i> Bounce Rates (7-Day)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-centered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Domain</th>
                                <th>Bounce Rate</th>
                                <th>Total Sent</th>
                                <th>Total Bounced</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($report['bounce_rates'] as $domain => $data)
                            <tr>
                                <td class="fw-medium">{{ $domain }}</td>
                                <td>{{ $data['rate_percent'] }}%</td>
                                <td>{{ $data['total_sent'] }}</td>
                                <td>{{ $data['total_bounced'] }}</td>
                                <td>
                                    <span class="badge {{ $data['status'] === 'ok' ? 'bg-success' : ($data['status'] === 'warning' ? 'bg-warning' : 'bg-danger') }}">
                                        {{ strtoupper($data['status']) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">No data yet</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')
<script>
function runFullCheck() {
    var btn = document.getElementById('check-btn');
    btn.disabled = true;
    btn.innerHTML = '<i class="ri-loader-4-line me-1"></i> Checking...';

    fetch('/monitor/check', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(() => location.reload());
}
</script>
@endpush
