@extends('layouts.app')
@section('title', $campaign->name)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">{{ $campaign->name }}</h4>
            <div class="page-title-right">
                <a href="{{ route('campaigns.edit', $campaign) }}" class="btn btn-soft-info btn-sm me-1"><i class="ri-pencil-line me-1"></i> Edit</a>
                <span class="badge {{ $campaign->status === 'active' ? 'bg-success' : 'bg-warning' }} fs-12">{{ ucfirst($campaign->status) }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Sequence Visualization -->
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Email Sequence</h5>
            </div>
            <div class="card-body">
                @foreach($campaign->template_sequence as $i => $tplName)
                <div class="sequence-step mb-4">
                    <div class="step-dot bg-primary">{{ $i + 1 }}</div>
                    <div class="card border mb-0">
                        <div class="card-body py-2 px-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">{{ $tplName }}</h6>
                                    <p class="text-muted mb-0 fs-13">
                                        @if(isset($templates[$tplName]))
                                            Subject: {{ $templates[$tplName]->subject_line }}
                                        @endif
                                    </p>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-info-subtle text-info">{{ $campaign->delay_days[$i] ?? 0 }} day delay</span>
                                    @php
                                        $stepSent = $stepStats->where('step', $i)->where('status', 'sent')->sum('count');
                                    @endphp
                                    <br><small class="text-muted">{{ $stepSent }} sent</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Campaign Stats</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total Contacts</span>
                    <span class="fw-medium">{{ $totalContacts }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total Sent</span>
                    <span class="fw-medium">{{ $stepStats->sum('count') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Steps</span>
                    <span class="fw-medium">{{ count($campaign->template_sequence) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Created</span>
                    <span class="fw-medium">{{ $campaign->created_at->format('M d, Y') }}</span>
                </div>
                <hr>
                <button class="btn btn-success w-100" onclick="runCampaign({{ $campaign->id }})" id="run-btn">
                    <i class="ri-play-line me-1"></i> Run Campaign Now
                </button>
                <div id="run-result" class="mt-2"></div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Sends -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Recent Sends</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive table-card">
                    <table class="table table-hover table-centered align-middle mb-0">
                        <thead class="text-muted table-light">
                            <tr>
                                <th>Contact</th>
                                <th>Step</th>
                                <th>Sender</th>
                                <th>Status</th>
                                <th>Sent At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentSends as $log)
                            <tr>
                                <td>{{ $log->contact->email ?? 'N/A' }}</td>
                                <td><span class="badge bg-primary-subtle text-primary">{{ $log->step + 1 }}/{{ count($campaign->template_sequence) }}</span></td>
                                <td>{{ $log->sender_email }}</td>
                                <td>
                                    <span class="badge {{ $log->status === 'sent' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                        {{ ucfirst($log->status) }}
                                    </span>
                                </td>
                                <td class="text-muted">{{ $log->sent_at?->format('M d, H:i') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">No sends yet</td></tr>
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
function runCampaign(id) {
    var btn = document.getElementById('run-btn');
    btn.disabled = true;
    btn.innerHTML = '<i class="ri-loader-4-line me-1"></i> Running...';

    fetch('/campaigns/' + id + '/run', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(data => {
        btn.disabled = false;
        btn.innerHTML = '<i class="ri-play-line me-1"></i> Run Campaign Now';
        var result = document.getElementById('run-result');
        if (data.success) {
            result.innerHTML = '<div class="alert alert-success py-2 fs-13">Sent: ' + data.sent + ', Skipped: ' + data.skipped + '</div>';
        } else {
            result.innerHTML = '<div class="alert alert-warning py-2 fs-13">' + data.reason + '</div>';
        }
    });
}
</script>
@endpush
