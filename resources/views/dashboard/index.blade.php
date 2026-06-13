@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<!-- Page Title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Dashboard</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">ColdEmail</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Total Contacts</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                            <span class="counter-value" data-target="{{ $totalContacts }}">0</span>
                        </h4>
                        <a href="{{ url('contacts') }}" class="text-decoration-underline text-muted">View all contacts</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-primary-subtle rounded fs-3">
                            <i class="ri-contacts-line text-primary"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Active Campaigns</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                            <span class="counter-value" data-target="{{ $activeCampaigns }}">0</span>
                        </h4>
                        <a href="{{ url('campaigns') }}" class="text-decoration-underline text-muted">View campaigns</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-success-subtle rounded fs-3">
                            <i class="ri-mail-send-line text-success"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Sent Today</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                            <span class="counter-value" data-target="{{ $emailsSentToday }}">0</span>
                        </h4>
                        <a href="{{ url('send-logs') }}" class="text-decoration-underline text-muted">View send logs</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-info-subtle rounded fs-3">
                            <i class="ri-send-plane-2-line text-info"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Avg Bounce Rate (7d)</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                            {{ $avgBounceRate }}%
                        </h4>
                        <a href="{{ url('monitor') }}" class="text-decoration-underline text-muted">View health</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title {{ $avgBounceRate > 2 ? 'bg-danger-subtle' : 'bg-warning-subtle' }} rounded fs-3">
                            <i class="ri-shield-check-line {{ $avgBounceRate > 2 ? 'text-danger' : 'text-warning' }}"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Send Volume (7 Days)</h4>
            </div>
            <div class="card-body">
                <div id="send-volume-chart" class="apex-charts" dir="ltr" style="min-height: 300px;"></div>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Domain Breakdown</h4>
            </div>
            <div class="card-body">
                <div id="domain-breakdown-chart" class="apex-charts" dir="ltr" style="min-height: 300px;"></div>
            </div>
        </div>
    </div>
</div>

<!-- Warmup & Rotation Status -->
<div class="row">
    <div class="col-xl-4">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0"><i class="ri-fire-line text-warning me-1"></i> Warm-up Status</h4>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <span class="badge {{ $warmupStatus['phase'] === 'steady_state' ? 'bg-success' : ($warmupStatus['phase'] === 'warming_up' ? 'bg-warning' : 'bg-secondary') }} fs-12 me-2">
                        {{ ucfirst(str_replace('_', ' ', $warmupStatus['phase'])) }}
                    </span>
                    <span class="text-muted">Week {{ $warmupStatus['current_week'] }}</span>
                </div>
                <p class="mb-2"><strong>Daily Limit:</strong> {{ $warmupStatus['daily_limit_per_inbox'] }} emails/inbox</p>
                <p class="text-muted fs-13">{{ $warmupStatus['guidance'] }}</p>
                <a href="{{ url('warmup') }}" class="btn btn-sm btn-soft-primary">View Details</a>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0"><i class="ri-global-line text-info me-1"></i> Rotation Status</h4>
            </div>
            <div class="card-body">
                @if($rotationStatus['resting_domain'])
                    <p class="mb-2"><strong>Resting:</strong> <span class="badge bg-danger-subtle text-danger">{{ $rotationStatus['resting_domain'] }}</span></p>
                @endif
                <p class="mb-2"><strong>Active:</strong>
                    @foreach($rotationStatus['active_domains'] as $d)
                        <span class="badge bg-success-subtle text-success">{{ $d }}</span>
                    @endforeach
                </p>
                <p class="mb-2"><strong>Capacity:</strong> {{ $rotationStatus['total_sent_today'] }} / {{ $rotationStatus['total_capacity'] }}</p>
                <div class="progress" style="height: 6px;">
                    <div class="progress-bar bg-primary" style="width: {{ $rotationStatus['total_capacity'] > 0 ? round(($rotationStatus['total_sent_today'] / $rotationStatus['total_capacity']) * 100) : 0 }}%"></div>
                </div>
                <a href="{{ url('domains') }}" class="btn btn-sm btn-soft-info mt-3">View Details</a>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Quick Actions</h4>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ url('campaigns/create') }}" class="btn btn-soft-success"><i class="ri-add-line me-1"></i> New Campaign</a>
                    <a href="{{ url('contacts/import') }}" class="btn btn-soft-primary"><i class="ri-upload-2-line me-1"></i> Import Contacts</a>
                    <a href="{{ url('templates/create') }}" class="btn btn-soft-info"><i class="ri-file-add-line me-1"></i> New Template</a>
                    <a href="{{ url('monitor') }}" class="btn btn-soft-warning"><i class="ri-shield-check-line me-1"></i> Health Check</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Recent Send Activity</h4>
                <div class="flex-shrink-0">
                    <a href="{{ url('send-logs') }}" class="btn btn-soft-primary btn-sm">View All</a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive table-card">
                    <table class="table table-hover table-centered align-middle mb-0">
                        <thead class="text-muted table-light">
                            <tr>
                                <th>Contact</th>
                                <th>Campaign</th>
                                <th>Step</th>
                                <th>Domain</th>
                                <th>Status</th>
                                <th>Sent At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentActivity as $log)
                            <tr>
                                <td>{{ $log->contact->email ?? 'N/A' }}</td>
                                <td>{{ $log->campaign->name ?? 'N/A' }}</td>
                                <td><span class="badge bg-primary-subtle text-primary">{{ $log->step + 1 }}</span></td>
                                <td>{{ $log->domain }}</td>
                                <td>
                                    <span class="badge {{ $log->status === 'sent' ? 'bg-success-subtle text-success' : ($log->status === 'bounced' ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-warning') }}">
                                        {{ ucfirst($log->status) }}
                                    </span>
                                </td>
                                <td class="text-muted">{{ $log->sent_at?->diffForHumans() }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No send activity yet</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>
@endpush

@push('custom-scripts')
<script>
// Send Volume Chart
var sendVolumeData = @json($sendVolumeData);
var dates = sendVolumeData.map(d => d.date);
var sent = sendVolumeData.map(d => d.total_sent);
var bounced = sendVolumeData.map(d => d.total_bounced);

if (dates.length > 0) {
    new ApexCharts(document.querySelector("#send-volume-chart"), {
        series: [
            { name: 'Sent', data: sent },
            { name: 'Bounced', data: bounced }
        ],
        chart: { type: 'area', height: 300, toolbar: { show: false } },
        colors: ['#0ab39c', '#f06548'],
        stroke: { curve: 'smooth', width: 2 },
        fill: { type: 'gradient', gradient: { opacityFrom: 0.3, opacityTo: 0.05 } },
        xaxis: { categories: dates, labels: { style: { fontSize: '11px' } } },
        yaxis: { labels: { style: { fontSize: '11px' } } },
        dataLabels: { enabled: false }
    }).render();
} else {
    document.querySelector("#send-volume-chart").innerHTML = '<p class="text-center text-muted py-5">No data yet</p>';
}

// Domain Breakdown Chart
var domainData = @json($domainBreakdown);
var domainNames = domainData.map(d => d.domain);
var domainTotals = domainData.map(d => d.total);

if (domainNames.length > 0) {
    new ApexCharts(document.querySelector("#domain-breakdown-chart"), {
        series: domainTotals,
        chart: { type: 'donut', height: 300 },
        labels: domainNames,
        colors: ['#405189', '#0ab39c', '#f7b84b', '#299cdb'],
        legend: { position: 'bottom' },
        dataLabels: { enabled: true }
    }).render();
} else {
    document.querySelector("#domain-breakdown-chart").innerHTML = '<p class="text-center text-muted py-5">No data yet</p>';
}
</script>
@endpush
