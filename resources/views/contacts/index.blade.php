@extends('layouts.app')
@section('title', 'Contacts')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Contacts</h4>
            <div class="page-title-right d-flex gap-2">
                <a href="{{ route('contacts.export') }}" class="btn btn-soft-info"><i class="ri-download-2-line me-1"></i> Export CSV</a>
                <a href="{{ route('contacts.import') }}" class="btn btn-success"><i class="ri-upload-2-line me-1"></i> Import CSV</a>
            </div>
        </div>
    </div>
</div>

<!-- Stats -->
<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card card-animate">
            <div class="card-body py-3">
                <div class="d-flex align-items-center">
                    <div class="avatar-xs flex-shrink-0 me-3"><span class="avatar-title bg-primary-subtle rounded fs-4"><i class="ri-contacts-line text-primary"></i></span></div>
                    <div><p class="text-muted mb-0">Total</p><h5 class="mb-0">{{ $stats['total'] }}</h5></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card card-animate">
            <div class="card-body py-3">
                <div class="d-flex align-items-center">
                    <div class="avatar-xs flex-shrink-0 me-3"><span class="avatar-title bg-success-subtle rounded fs-4"><i class="ri-check-line text-success"></i></span></div>
                    <div><p class="text-muted mb-0">Active</p><h5 class="mb-0">{{ $stats['active'] }}</h5></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card card-animate">
            <div class="card-body py-3">
                <div class="d-flex align-items-center">
                    <div class="avatar-xs flex-shrink-0 me-3"><span class="avatar-title bg-warning-subtle rounded fs-4"><i class="ri-close-line text-warning"></i></span></div>
                    <div><p class="text-muted mb-0">Opted Out</p><h5 class="mb-0">{{ $stats['opted_out'] }}</h5></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card card-animate">
            <div class="card-body py-3">
                <div class="d-flex align-items-center">
                    <div class="avatar-xs flex-shrink-0 me-3"><span class="avatar-title bg-danger-subtle rounded fs-4"><i class="ri-error-warning-line text-danger"></i></span></div>
                    <div><p class="text-muted mb-0">Bounced</p><h5 class="mb-0">{{ $stats['bounced'] }}</h5></div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('import_errors') && count(session('import_errors')) > 0)
<div class="alert alert-warning alert-dismissible fade show">
    <strong>Import Notes:</strong>
    <ul class="mb-0 mt-1">
        @foreach(array_slice(session('import_errors'), 0, 10) as $err)
            <li class="fs-13">{{ $err }}</li>
        @endforeach
        @if(count(session('import_errors')) > 10)
            <li class="fs-13">... and {{ count(session('import_errors')) - 10 }} more</li>
        @endif
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<!-- Contacts Table -->
<div class="card">
    <div class="card-header">
        <form action="{{ route('contacts.index') }}" method="GET" class="row g-2">
            <div class="col-md-4">
                <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search email, name, company...">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="status" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="opted_out" {{ request('status') == 'opted_out' ? 'selected' : '' }}>Opted Out</option>
                    <option value="bounced" {{ request('status') == 'bounced' ? 'selected' : '' }}>Bounced</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary"><i class="ri-search-line"></i></button>
            </div>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive table-card">
            <table class="table table-hover table-centered align-middle mb-0">
                <thead class="text-muted table-light">
                    <tr>
                        <th>Email</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Company</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contacts as $contact)
                    <tr>
                        <td><a href="{{ route('contacts.show', $contact) }}" class="fw-medium text-primary">{{ $contact->email }}</a></td>
                        <td>{{ $contact->first_name }}</td>
                        <td>{{ $contact->last_name }}</td>
                        <td>{{ $contact->company }}</td>
                        <td>
                            <span class="badge {{ $contact->status === 'active' ? 'bg-success-subtle text-success' : ($contact->status === 'bounced' ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-warning') }}">
                                {{ ucfirst(str_replace('_', ' ', $contact->status)) }}
                            </span>
                        </td>
                        <td class="text-muted">{{ $contact->created_at->format('M d, Y') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('contacts.show', $contact) }}" class="btn btn-sm btn-soft-primary"><i class="ri-eye-line"></i></a>
                                @if($contact->status === 'active')
                                <button class="btn btn-sm btn-soft-warning" onclick="optOut({{ $contact->id }})"><i class="ri-close-line"></i></button>
                                @endif
                                <form action="{{ route('contacts.destroy', $contact) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this contact?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-soft-danger"><i class="ri-delete-bin-line"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No contacts found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $contacts->links() }}</div>
    </div>
</div>
@endsection

@push('custom-scripts')
<script>
function optOut(id) {
    if (!confirm('Opt out this contact?')) return;
    fetch('/contacts/' + id + '/opt-out', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
    }).then(() => location.reload());
}
</script>
@endpush
