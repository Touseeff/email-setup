@extends('layouts.app')
@section('title', 'Warm-up Status')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Warm-up Status</h4>
            <div class="page-title-right">
                <a href="{{ url('settings') }}" class="btn btn-soft-primary btn-sm"><i class="ri-settings-2-line me-1"></i> Adjust Settings</a>
            </div>
        </div>
    </div>
</div>

<!-- Current Status -->
<div class="row">
    <div class="col-xl-4 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <p class="text-uppercase fw-medium text-muted mb-2">Current Week</p>
                <h4 class="fs-22 fw-semibold mb-2">Week {{ $warmupStatus['current_week'] }}</h4>
                <span class="badge {{ $warmupStatus['phase'] === 'steady_state' ? 'bg-success' : ($warmupStatus['phase'] === 'warming_up' ? 'bg-warning' : 'bg-secondary') }} fs-12">
                    {{ ucfirst(str_replace('_', ' ', $warmupStatus['phase'])) }}
                </span>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <p class="text-uppercase fw-medium text-muted mb-2">Daily Limit per Inbox</p>
                <h4 class="fs-22 fw-semibold mb-2">{{ $warmupStatus['daily_limit_per_inbox'] }} emails</h4>
                <span class="text-muted fs-13">Start Date: {{ $warmupStatus['start_date'] }}</span>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card">
            <div class="card-body">
                <p class="text-uppercase fw-medium text-muted mb-2">Guidance</p>
                <p class="mb-0 fs-13">{{ $warmupStatus['guidance'] }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Schedule Table -->
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">6-Week Warm-up Schedule</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-centered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Week</th>
                                <th>Emails / Inbox / Day</th>
                                <th>Status</th>
                                <th>Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($warmupStatus['schedule'] as $week => $limit)
                            @php
                                $currentWeek = $warmupStatus['current_week'];
                                $status = $week < $currentWeek ? 'completed' : ($week == $currentWeek ? 'current' : 'upcoming');
                            @endphp
                            <tr class="{{ $status === 'current' ? 'table-primary' : '' }}">
                                <td><strong>Week {{ $week }}</strong></td>
                                <td>{{ $limit }} emails</td>
                                <td>
                                    @if($status === 'completed')
                                        <span class="badge bg-success-subtle text-success"><i class="ri-check-line me-1"></i>Completed</span>
                                    @elseif($status === 'current')
                                        <span class="badge bg-primary"><i class="ri-fire-line me-1"></i>Current</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Upcoming</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="progress warmup-progress">
                                        <div class="progress-bar {{ $status === 'completed' ? 'bg-success' : ($status === 'current' ? 'bg-primary' : 'bg-secondary') }}"
                                             style="width: {{ $status === 'completed' ? 100 : ($status === 'current' ? 50 : 0) }}%"></div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                            <tr class="{{ $warmupStatus['current_week'] >= 6 ? 'table-success' : '' }}">
                                <td><strong>Week 6+</strong></td>
                                <td>{{ $warmupStatus['schedule'][5] ?? 40 }} emails (steady state)</td>
                                <td>
                                    @if($warmupStatus['current_week'] >= 6)
                                        <span class="badge bg-success"><i class="ri-check-double-line me-1"></i>Active</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Upcoming</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="progress warmup-progress">
                                        <div class="progress-bar bg-success" style="width: {{ $warmupStatus['current_week'] >= 6 ? 100 : 0 }}%"></div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Warm-up Rules</h5>
            </div>
            <div class="card-body">
                <ul class="text-muted fs-13">
                    <li class="mb-2"><strong>Week 1:</strong> Send only to known contacts who will reply</li>
                    <li class="mb-2"><strong>Reply within 24h</strong> to all responses</li>
                    <li class="mb-2"><strong>Monitor bounces</strong> closely — pause if > 3%</li>
                    <li class="mb-2"><strong>Business hours only</strong> (configurable)</li>
                    <li class="mb-2"><strong>Domain rotation</strong> is automatic (3 active, 1 resting)</li>
                </ul>
                <div class="alert alert-danger py-2 fs-13 mb-0">
                    <i class="ri-alert-fill me-1"></i> <strong>Emergency:</strong> If bounce > 3%, blacklisted, or in spam folder — pause immediately and check settings.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
