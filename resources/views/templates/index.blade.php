@extends('layouts.app')
@section('title', 'Email Templates')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Email Templates</h4>
            <div class="page-title-right">
                <a href="{{ route('templates.create') }}" class="btn btn-success"><i class="ri-add-line me-1"></i> New Template</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    @forelse($templates as $template)
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h5 class="card-title mb-0 flex-grow-1">
                    <span class="badge bg-primary-subtle text-primary me-1">{{ $template->name }}</span>
                </h5>
                <div class="d-flex gap-1">
                    <button class="btn btn-sm btn-soft-info" onclick="previewTemplate({{ $template->id }})"><i class="ri-eye-line"></i></button>
                    <a href="{{ route('templates.edit', $template) }}" class="btn btn-sm btn-soft-primary"><i class="ri-pencil-line"></i></a>
                    <form action="{{ route('templates.destroy', $template) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this template?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-soft-danger"><i class="ri-delete-bin-line"></i></button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <p class="mb-1"><strong>Subject:</strong> {{ $template->subject_line }}</p>
                <div class="template-preview mt-2" style="max-height:120px;overflow:hidden;">{{ Str::limit($template->body, 200) }}</div>
                @if($template->variables_used)
                <div class="mt-2">
                    @foreach($template->variables_used as $var)
                        <span class="badge bg-light text-dark border">@php echo e('{{ ' . $var . ' }}'); @endphp</span>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center py-5 text-muted">
                No templates yet. <a href="{{ route('templates.create') }}">Create one</a>
            </div>
        </div>
    </div>
    @endforelse
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Template Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p><strong>Subject:</strong> <span id="preview-subject"></span></p>
                <div class="template-preview" id="preview-body"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')
<script>
function previewTemplate(id) {
    fetch('/templates/' + id + '/preview', { headers: { 'Accept': 'application/json' } })
    .then(r => r.json())
    .then(data => {
        document.getElementById('preview-subject').textContent = data.subject;
        document.getElementById('preview-body').textContent = data.body;
        new bootstrap.Modal(document.getElementById('previewModal')).show();
    });
}
</script>
@endpush
