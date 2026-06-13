@extends('layouts.app')
@section('title', 'Create Campaign')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Create Campaign</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('campaigns.index') }}">Campaigns</a></li>
                    <li class="breadcrumb-item active">Create</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Campaign Details</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('campaigns.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Campaign Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <h6 class="mb-3">Email Sequence</h6>
                    <div id="sequence-builder">
                        @php $defaultSequence = ['initial', 'followup_1', 'followup_2', 'breakup']; $defaultDelays = [0, 3, 5, 7]; @endphp
                        @for($i = 0; $i < 4; $i++)
                        <div class="row mb-3 align-items-center sequence-step">
                            <div class="col-auto">
                                <span class="badge bg-primary rounded-circle" style="width:28px;height:28px;line-height:20px;">{{ $i + 1 }}</span>
                            </div>
                            <div class="col">
                                <select class="form-select" name="template_sequence[]" required>
                                    <option value="">Select Template</option>
                                    @foreach($templates as $tpl)
                                        <option value="{{ $tpl->name }}" {{ old("template_sequence.{$i}", $defaultSequence[$i] ?? '') == $tpl->name ? 'selected' : '' }}>{{ $tpl->name }} - {{ $tpl->subject_line }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-auto">
                                <div class="input-group" style="width: 140px;">
                                    <input type="number" class="form-control" name="delay_days[]" value="{{ old("delay_days.{$i}", $defaultDelays[$i] ?? 0) }}" min="0" required>
                                    <span class="input-group-text">days</span>
                                </div>
                            </div>
                        </div>
                        @endfor
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-success"><i class="ri-check-line me-1"></i> Create Campaign</button>
                        <a href="{{ route('campaigns.index') }}" class="btn btn-light ms-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">How It Works</h5>
            </div>
            <div class="card-body">
                <p class="text-muted fs-13">Each step sends the selected template to active contacts. The delay specifies how many days to wait after the previous step before sending.</p>
                <ul class="text-muted fs-13">
                    <li><strong>Step 1 (0 days):</strong> Sent immediately</li>
                    <li><strong>Step 2 (3 days):</strong> 3 days after Step 1</li>
                    <li><strong>Step 3 (5 days):</strong> 5 days after Step 2</li>
                    <li><strong>Step 4 (7 days):</strong> 7 days after Step 3</li>
                </ul>
                <p class="text-muted fs-13 mb-0">Safety checks (business hours, bounce rates) are enforced automatically.</p>
            </div>
        </div>
    </div>
</div>
@endsection
