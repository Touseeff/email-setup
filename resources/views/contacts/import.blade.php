@extends('layouts.app')
@section('title', 'Import Contacts')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Import Contacts</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('contacts.index') }}">Contacts</a></li>
                    <li class="breadcrumb-item active">Import</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Upload CSV File</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('contacts.processImport') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="csv_file" class="form-label">CSV File</label>
                        <input type="file" class="form-control @error('csv_file') is-invalid @enderror" id="csv_file" name="csv_file" accept=".csv,.txt" required>
                        @error('csv_file') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                    <button type="submit" class="btn btn-success"><i class="ri-upload-2-line me-1"></i> Import</button>
                    <a href="{{ route('contacts.index') }}" class="btn btn-light ms-2">Cancel</a>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">CSV Format</h5>
            </div>
            <div class="card-body">
                <p class="text-muted">Your CSV file should have the following columns (first row is header):</p>
                <div class="template-preview">email,first_name,last_name,company
john@acme.com,John,Smith,Acme Corp
jane@example.com,Jane,Doe,Example Inc</div>
                <div class="mt-3">
                    <h6>Validation Rules:</h6>
                    <ul class="text-muted fs-13">
                        <li>Valid email format required</li>
                        <li>Role-based addresses filtered (info@, admin@, support@, etc.)</li>
                        <li>Duplicate emails are skipped</li>
                        <li>Max file size: 10MB</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
