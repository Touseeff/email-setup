@extends('layouts.app')
@section('title', $contact->email)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Contact Details</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('contacts.index') }}">Contacts</a></li>
                    <li class="breadcrumb-item active">{{ $contact->email }}</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">{{ $contact->first_name }} {{ $contact->last_name }}</h5>
                <div class="mb-2"><strong>Email:</strong> {{ $contact->email }}</div>
                <div class="mb-2"><strong>Company:</strong> {{ $contact->company ?: 'N/A' }}</div>
                <div class="mb-2"><strong>Status:</strong>
                    <span class="badge {{ $contact->status === 'active' ? 'bg-success' : ($contact->status === 'bounced' ? 'bg-danger' : 'bg-warning') }}">
                        {{ ucfirst(str_replace('_', ' ', $contact->status)) }}
                    </span>
                </div>
                <div class="mb-2"><strong>Created:</strong> {{ $contact->created_at->format('M d, Y H:i') }}</div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Send History</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Campaign</th>
                                <th>Step</th>
                                <th>Sender</th>
                                <th>Domain</th>
                                <th>Status</th>
                                <th>Sent At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sendHistory as $log)
                            <tr>
                                <td>{{ $log->campaign->name ?? 'N/A' }}</td>
                                <td><span class="badge bg-primary-subtle text-primary">{{ $log->step + 1 }}</span></td>
                                <td>{{ $log->sender_email }}</td>
                                <td>{{ $log->domain }}</td>
                                <td>
                                    <span class="badge {{ $log->status === 'sent' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">{{ ucfirst($log->status) }}</span>
                                </td>
                                <td class="text-muted">{{ $log->sent_at?->format('M d, Y H:i') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">No emails sent to this contact yet</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
