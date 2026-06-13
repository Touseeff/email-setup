@extends('layouts.app')
@section('title', 'Campaigns')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Campaigns</h4>
            <div class="page-title-right">
                <a href="{{ route('campaigns.create') }}" class="btn btn-success"><i class="ri-add-line me-1"></i> Create Campaign</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive table-card">
                    <table class="table table-hover table-centered align-middle mb-0">
                        <thead class="text-muted table-light">
                            <tr>
                                <th>Name</th>
                                <th>Sequence</th>
                                <th>Status</th>
                                <th>Total Sent</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($campaigns as $campaign)
                            <tr>
                                <td>
                                    <a href="{{ route('campaigns.show', $campaign) }}" class="fw-medium text-primary">{{ $campaign->name }}</a>
                                </td>
                                <td>
                                    @foreach($campaign->template_sequence as $i => $tpl)
                                        <span class="badge bg-primary-subtle text-primary">{{ $tpl }}</span>
                                        @if(!$loop->last) <i class="ri-arrow-right-s-line text-muted"></i> @endif
                                    @endforeach
                                </td>
                                <td>
                                    <span class="badge {{ $campaign->status === 'active' ? 'bg-success' : ($campaign->status === 'paused' ? 'bg-warning' : 'bg-secondary') }}" id="status-{{ $campaign->id }}">
                                        {{ ucfirst($campaign->status) }}
                                    </span>
                                </td>
                                <td>{{ $campaign->send_logs_count }}</td>
                                <td class="text-muted">{{ $campaign->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('campaigns.show', $campaign) }}" class="btn btn-sm btn-soft-primary"><i class="ri-eye-line"></i></a>
                                        <a href="{{ route('campaigns.edit', $campaign) }}" class="btn btn-sm btn-soft-info"><i class="ri-pencil-line"></i></a>
                                        <button class="btn btn-sm btn-soft-{{ $campaign->status === 'active' ? 'warning' : 'success' }}" onclick="toggleStatus({{ $campaign->id }})">
                                            <i class="ri-{{ $campaign->status === 'active' ? 'pause' : 'play' }}-line"></i>
                                        </button>
                                        <form action="{{ route('campaigns.destroy', $campaign) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this campaign?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-soft-danger"><i class="ri-delete-bin-line"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No campaigns yet. <a href="{{ route('campaigns.create') }}">Create one</a></td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $campaigns->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')
<script>
function toggleStatus(id) {
    fetch('/campaigns/' + id + '/toggle-status', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(data => { location.reload(); });
}
</script>
@endpush
