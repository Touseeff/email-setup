@extends('layouts.app')
@section('title', 'Edit Campaign')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Edit Campaign</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('campaigns.index') }}">Campaigns</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Edit: {{ $campaign->name }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('campaigns.update', $campaign) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Campaign Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $campaign->name) }}" required>
                        @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <h6 class="mb-3">Email Sequence</h6>
                    @foreach($campaign->template_sequence as $i => $tplName)
                    <div class="row mb-3 align-items-center">
                        <div class="col-auto">
                            <span class="badge bg-primary rounded-circle" style="width:28px;height:28px;line-height:20px;">{{ $i + 1 }}</span>
                        </div>
                        <div class="col">
                            <select class="form-select" name="template_sequence[]" required>
                                @foreach($templates as $tpl)
                                    <option value="{{ $tpl->name }}" {{ $tplName == $tpl->name ? 'selected' : '' }}>{{ $tpl->name }} - {{ $tpl->subject_line }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-auto">
                            <div class="input-group" style="width: 140px;">
                                <input type="number" class="form-control" name="delay_days[]" value="{{ $campaign->delay_days[$i] ?? 0 }}" min="0" required>
                                <span class="input-group-text">days</span>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <div class="mt-4">
                        <button type="submit" class="btn btn-success"><i class="ri-check-line me-1"></i> Update Campaign</button>
                        <a href="{{ route('campaigns.show', $campaign) }}" class="btn btn-light ms-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
