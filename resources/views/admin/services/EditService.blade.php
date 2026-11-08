@extends('layouts.app')

@section('title', 'Edit Service')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">Edit Service</h4>
        <small class="text-muted">{{ $service->service_name }}</small>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<form action="{{ route('admin.services.update', $service->service_ID) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header fw-semibold" style="background:#1B2B4B;color:#fff;">Service Information</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Service Name <span class="text-danger">*</span></label>
                    <input type="text" name="service_name" class="form-control" value="{{ old('service_name', $service->service_name) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Billing Cycle <span class="text-danger">*</span></label>
                    <select name="billing_cycle" class="form-select" required>
                        @foreach(['One-time','Monthly','Quarterly','Annual'] as $cycle)
                            <option value="{{ $cycle }}" {{ old('billing_cycle', $service->billing_cycle) == $cycle ? 'selected' : '' }}>{{ $cycle }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Base Price (RM) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">RM</span>
                        <input type="number" name="base_price" class="form-control"
                            step="0.01" min="0"
                            value="{{ old('base_price', $service->base_price ?? '0.00') }}"
                            required>
                    </div>
                    <div class="form-text">Base price for this service. Can be adjusted when generating invoice.</div>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="service_description" class="form-control" rows="3">{{ old('service_description', $service->service_description) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header fw-semibold" style="background:#1B2B4B;color:#fff;">Regulatory Involvement</div>
        <div class="card-body">
            <div class="row g-3">
                @php
                    $agencies = [
                        'involves_ssm'     => ['SSM', 'Suruhanjaya Syarikat Malaysia'],
                        'involves_lhdn'    => ['LHDN', 'Lembaga Hasil Dalam Negeri'],
                        'involves_epf'     => ['KWSP / EPF', 'Kumpulan Wang Simpanan Pekerja'],
                        'involves_socso'   => ['PERKESO / SOCSO', 'Pertubuhan Keselamatan Sosial'],
                        'involves_hrdcorp' => ['HRD Corp', 'Human Resource Development Corporation'],
                        'involves_sst'     => ['SST / Kastam', 'Sales & Service Tax'],
                    ];
                @endphp
                @foreach($agencies as $field => [$label, $sub])
                <div class="col-md-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="{{ $field }}" id="{{ $field }}" value="1"
                            {{ old($field, $service->$field) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="{{ $field }}">{{ $label }}</label>
                        <div class="text-muted small">{{ $sub }}</div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="alert alert-info mt-3 mb-0 py-2 small">
                <i class="bi bi-info-circle me-1"></i>
                <strong>0 selected</strong> = Low &nbsp;·&nbsp; <strong>1 selected</strong> = Medium &nbsp;·&nbsp; <strong>2 or more</strong> = High complexity
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header fw-semibold" style="background:#1B2B4B;color:#fff;">Required Client Documents</div>
        <div class="card-body">
            <div id="doc-list">
                @forelse($service->requiredDocuments as $i => $doc)
                <div class="doc-row row g-2 align-items-center mb-2">
                    <div class="col-md-5">
                        <input type="text" name="document_names[]" class="form-control" value="{{ $doc->document_name }}">
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="document_descriptions[]" class="form-control" value="{{ $doc->document_description }}" placeholder="Description (optional)">
                    </div>
                    <div class="col-md-1 text-center">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_mandatory[{{ $i }}]" {{ $doc->is_mandatory ? 'checked' : '' }}>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-doc" {{ $loop->count == 1 ? 'style=display:none' : '' }}>
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
                @empty
                <div class="doc-row row g-2 align-items-center mb-2">
                    <div class="col-md-5"><input type="text" name="document_names[]" class="form-control" placeholder="Document name"></div>
                    <div class="col-md-5"><input type="text" name="document_descriptions[]" class="form-control" placeholder="Description (optional)"></div>
                    <div class="col-md-1 text-center"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_mandatory[0]" checked></div></div>
                    <div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger remove-doc" style="display:none;"><i class="bi bi-trash"></i></button></div>
                </div>
                @endforelse
            </div>
            <button type="button" id="add-doc" class="btn btn-sm btn-outline-secondary mt-2">
                <i class="bi bi-plus me-1"></i> Add Document
            </button>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary px-4" style="background:#1B2B4B;border-color:#1B2B4B;">
            <i class="bi bi-check-lg me-1"></i> Save Changes
        </button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
    </div>
</form>

<script>
let docIndex = {{ $service->requiredDocuments->count() ?: 1 }};
document.getElementById('add-doc').addEventListener('click', function () {
    const list = document.getElementById('doc-list');
    const row = document.createElement('div');
    row.className = 'doc-row row g-2 align-items-center mb-2';
    row.innerHTML = `
        <div class="col-md-5"><input type="text" name="document_names[]" class="form-control" placeholder="Document name"></div>
        <div class="col-md-5"><input type="text" name="document_descriptions[]" class="form-control" placeholder="Description (optional)"></div>
        <div class="col-md-1 text-center"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_mandatory[${docIndex}]" checked></div></div>
        <div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger remove-doc"><i class="bi bi-trash"></i></button></div>`;
    list.appendChild(row);
    docIndex++;
    updateRemoveButtons();
});
document.addEventListener('click', function (e) {
    if (e.target.closest('.remove-doc')) { e.target.closest('.doc-row').remove(); updateRemoveButtons(); }
});
function updateRemoveButtons() {
    const rows = document.querySelectorAll('.doc-row');
    rows.forEach(row => { row.querySelector('.remove-doc').style.display = rows.length > 1 ? 'inline-block' : 'none'; });
}
</script>
@endsection