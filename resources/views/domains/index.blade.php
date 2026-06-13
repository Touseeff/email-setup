@extends('layouts.app')
@section('title', 'Domains & Senders')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Domains & Senders</h4>
            <div class="page-title-right">
                <span class="text-muted">Today: {{ $rotationStatus['date'] }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Capacity Overview -->
<div class="row">
    <div class="col-xl-4 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <p class="text-uppercase fw-medium text-muted mb-2">Total Capacity Today</p>
                <h4 class="fs-22 fw-semibold mb-2">{{ $rotationStatus['total_sent_today'] }} / {{ $rotationStatus['total_capacity'] }}</h4>
                <div class="progress" style="height:6px;">
                    <div class="progress-bar bg-primary" style="width: {{ $rotationStatus['total_capacity'] > 0 ? round(($rotationStatus['total_sent_today'] / $rotationStatus['total_capacity']) * 100) : 0 }}%"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <p class="text-uppercase fw-medium text-muted mb-2">Daily Limit per Inbox</p>
                <h4 class="fs-22 fw-semibold mb-2">{{ $rotationStatus['daily_limit_per_inbox'] }} emails</h4>
                <a href="{{ url('warmup') }}" class="text-muted fs-13">Based on warm-up schedule</a>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <p class="text-uppercase fw-medium text-muted mb-2">Active Senders</p>
                <h4 class="fs-22 fw-semibold mb-2">{{ count($rotationStatus['senders']) }}</h4>
                <span class="text-muted fs-13">across {{ count($rotationStatus['active_domains']) }} active domains</span>
            </div>
        </div>
    </div>
</div>

<!-- Domain Cards -->
<div class="row">
    @foreach($rotationStatus['all_domains'] as $domain)
    @php $isResting = $domain === $rotationStatus['resting_domain']; @endphp
    <div class="col-xl-3 col-md-6">
        <div class="card domain-card {{ $isResting ? 'resting' : 'active' }}">
            <div class="card-header d-flex align-items-center">
                <h5 class="card-title mb-0 flex-grow-1 fs-14">{{ $domain }}</h5>
                <span class="badge {{ $isResting ? 'bg-danger' : 'bg-success' }}">{{ $isResting ? 'Resting' : 'Active' }}</span>
            </div>
            <div class="card-body">
                @if($isResting)
                    <p class="text-muted text-center py-3"><i class="ri-zzz-line fs-24"></i><br>Resting today</p>
                @else
                    @foreach($rotationStatus['senders'] as $sender)
                        @if($sender['domain'] === $domain)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fs-13">{{ $sender['email'] }}</span>
                                <span class="fs-13 text-muted">{{ $sender['sent_today'] }}/{{ $sender['daily_limit'] }}</span>
                            </div>
                            <div class="progress sender-capacity" style="height:6px;">
                                <div class="progress-bar {{ $sender['sent_today'] >= $sender['daily_limit'] ? 'bg-danger' : 'bg-success' }}"
                                     style="width: {{ $sender['daily_limit'] > 0 ? round(($sender['sent_today'] / $sender['daily_limit']) * 100) : 0 }}%"></div>
                            </div>
                        </div>
                        @endif
                    @endforeach
                @endif
            </div>
        </div>
    </div>
    @endforeach

    @if(empty($rotationStatus['all_domains']))
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center py-5 text-muted">
                No domains configured. <a href="{{ url('settings') }}">Configure in Settings</a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
