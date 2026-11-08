@extends('layouts.app')

@section('title', 'Add New Service')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">Add New Service</h4>
        <small class="text-muted">Define service details and required client documents</small>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<form action="{{ route('admin.services.store') }}" method="POST">
    @csrf

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header fw-semibold" style="background:#1B2B4B;color:#fff;">
            Service Information
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Service Name <span class="text-danger">*</span></label>
                    <input type="text" name="service_name" class="form-control" value="{{ old('service_name') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Billing Cycle <span class="text-danger">*</span></label>
                    <select name="billing_cycle" class="form-select" required>
                        @foreach(['One-time','Monthly','Quarterly','Annual'] as $cycle)
                            <option value="{{ $cycle }}" {{ old('billing_cycle') == $cycle ? 'selected' : '' }}>{{ $cycle }}</option>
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
                    <label class="form-label fw-semibold">Service Description</label>
                    <textarea name="service_description" class="form-control" rows="3">{{ old('service_description') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header fw-semibold" style="background:#1B2B4B;color:#fff;">
            Regulatory Involvement
            <small class="fw-normal ms-2 opacity-75">Select all government agencies involved in this service</small>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="involves_ssm" id="ssm" value="1" {{ old('involves_ssm') ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="ssm">SSM</label>
                        <div class="text-muted small">Suruhanjaya Syarikat Malaysia</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="involves_lhdn" id="lhdn" value="1" {{ old('involves_lhdn') ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="lhdn">LHDN</label>
                        <div class="text-muted small">Lembaga Hasil Dalam Negeri</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="involves_epf" id="epf" value="1" {{ old('involves_epf') ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="epf">KWSP / EPF</label>
                        <div class="text-muted small">Kumpulan Wang Simpanan Pekerja</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="involves_socso" id="socso" value="1" {{ old('involves_socso') ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="socso">PERKESO / SOCSO</label>
                        <div class="text-muted small">Pertubuhan Keselamatan Sosial</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="involves_hrdcorp" id="hrdcorp" value="1" {{ old('involves_hrdcorp') ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="hrdcorp">HRD Corp</label>
                        <div class="text-muted small">Human Resource Development Corporation</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="involves_sst" id="sst" value="1" {{ old('involves_sst') ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="sst">SST / Kastam</label>
                        <div class="text-muted small">Sales & Service Tax</div>
                    </div>
                </div>
            </div>
            <!--<div class="alert alert-info mt-3 mb-0 py-2 small">
                <i class="bi bi-info-circle me-1"></i>
                <strong>0 selected</strong> = Low complexity &nbsp;·&nbsp;
                <strong>1 selected</strong> = Medium complexity &nbsp;·&nbsp;
                <strong>2 or more</strong> = High complexity &nbsp;·&nbsp;
                Complexity is used automatically by the fuzzy logic deadline risk engine.
            </div>-->
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header fw-semibold" style="background:#1B2B4B;color:#fff;">
            Required Client Documents
            <small class="fw-normal ms-2 opacity-75">Documents the client must submit for this service</small>
        </div>
        <div class="card-body">
            <div id="doc-list">
                <div class="doc-row row g-2 align-items-center mb-2">
                    <div class="col-md-5">
                        <input type="text" name="document_names[]" class="form-control" placeholder="Document name (e.g. IC Copy)">
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="document_descriptions[]" class="form-control" placeholder="Description (optional)">
                    </div>
                    <div class="col-md-1 text-center">
                        <div class="form-check" title="Mandatory">
                            <input class="form-check-input" type="checkbox" name="is_mandatory[0]" checked>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-doc" style="display:none;">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
            <button type="button" id="add-doc" class="btn btn-sm btn-outline-secondary mt-2">
                <i class="bi bi-plus me-1"></i> Add Document
            </button>
            <small class="text-muted d-block mt-1">Check the checkbox to mark a document as mandatory.</small>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary px-4" style="background:#1B2B4B;border-color:#1B2B4B;">
            <i class="bi bi-check-lg me-1"></i> Save Service
        </button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
    </div>
</form>

<script>
let docIndex = 1;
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