@extends('layouts.app')
@section('title', 'Create Template')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Create Template</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('templates.index') }}">Templates</a></li>
                    <li class="breadcrumb-item active">Create</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('templates.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Template Name (slug)</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="e.g. followup_3" required>
                        @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        <small class="text-muted">Lowercase letters, numbers, underscores only</small>
                    </div>
                    <div class="mb-3">
                        <label for="subject_line" class="form-label">Subject Line</label>
                        <input type="text" class="form-control @error('subject_line') is-invalid @enderror" id="subject_line" name="subject_line" value="{{ old('subject_line') }}" required>
                        @error('subject_line') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="body" class="form-label">Body (Plain Text)</label>
                        <textarea class="form-control @error('body') is-invalid @enderror" id="body" name="body" rows="12" style="font-family:monospace;font-size:13px;" required>{{ old('body') }}</textarea>
                        @error('body') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                    <button type="submit" class="btn btn-success"><i class="ri-check-line me-1"></i> Create Template</button>
                    <a href="{{ route('templates.index') }}" class="btn btn-light ms-2">Cancel</a>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Available Variables</h5></div>
            <div class="card-body">
                <p class="text-muted fs-13">Use these placeholders in your subject and body:</p>
                <ul class="list-unstyled">
                    <li class="mb-2"><code>@{{ first_name }}</code> - Contact's first name</li>
                    <li class="mb-2"><code>@{{ last_name }}</code> - Contact's last name</li>
                    <li class="mb-2"><code>@{{ company }}</code> - Contact's company</li>
                    <li class="mb-2"><code>@{{ sender_name }}</code> - Sender's name</li>
                    <li class="mb-2"><code>@{{ sender_email }}</code> - Sender's email</li>
                </ul>
                <div class="alert alert-warning py-2 fs-13">
                    <i class="ri-alert-line me-1"></i> Keep templates plain text (50-125 words). No HTML, no links (max 1), no images.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
