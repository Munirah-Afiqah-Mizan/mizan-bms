@extends('layouts.app')

@section('title', 'Generate Invoice')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('admin.documents.show', $serviceRequest->request_ID) }}"
           class="btn btn-sm btn-outline-secondary me-3">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 class="fw-bold mb-0" style="color:#1B2B4B;">
                <i class="bi bi-receipt me-2"></i>Generate Invoice
            </h4>
            <small class="text-muted">Mark service as completed and issue invoice to client</small>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- LEFT: Client & Service Summary --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header border-0 py-3" style="background:#1B2B4B;">
                    <h6 class="text-white mb-0"><i class="bi bi-person-circle me-2"></i>Client Info</h6>
                </div>
                <div class="card-body">
                    <div class="fw-bold">{{ $serviceRequest->client->name }}</div>
                    <div class="text-muted small">{{ $serviceRequest->client->email }}</div>
                    <div class="text-muted small mt-1">{{ $serviceRequest->client->phone ?? '-' }}</div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header border-0 py-3" style="background:#1B2B4B;">
                    <h6 class="text-white mb-0"><i class="bi bi-briefcase me-2"></i>Service Info</h6>
                </div>
                <div class="card-body">
                    <div class="fw-bold">{{ $serviceRequest->service->service_name }}</div>
                    <div class="text-muted small mt-1">
                        Request Date: {{ $serviceRequest->request_date->format('d M Y') }}
                    </div>
                    <div class="mt-2">
                        <div class="small text-muted">Base Price (Reference)</div>
                        <div class="fw-bold fs-5" style="color:#C4922A;">
                            RM {{ number_format($serviceRequest->service->base_price, 2) }}
                        </div>
                    </div>

                    {{-- Document Completeness --}}
                    @php
                        $required     = $serviceRequest->service->requiredDocuments->count();
                        $approved     = $serviceRequest->documents->where('status','Approved')->count();
                        $completeness = $required > 0 ? round(($approved/$required)*100) : 100;
                    @endphp
                    <div class="mt-3">
                        <div class="small text-muted mb-1">Document Completeness</div>
                        <div class="progress" style="height:8px;">
                            <div class="progress-bar bg-{{ $completeness >= 80 ? 'success' : ($completeness >= 50 ? 'warning' : 'danger') }}"
                                 style="width:{{ $completeness }}%"></div>
                        </div>
                        <small class="text-muted">{{ $approved }}/{{ $required }} documents approved ({{ $completeness }}%)</small>
                    </div>
                </div>
            </div>

            {{-- Warning if docs incomplete --}}
            @if($completeness < 100)
            <div class="alert alert-warning border-0 shadow-sm">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <strong>Note:</strong> Not all documents are approved yet. You may still generate the invoice if agreed with the client.
            </div>
            @endif
        </div>

        {{-- RIGHT: Invoice Form --}}
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-0 py-3" style="background:#1B2B4B;">
                    <h6 class="text-white mb-0"><i class="bi bi-receipt me-2"></i>Invoice Details</h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.invoices.store', $serviceRequest->request_ID) }}" method="POST">
                        @csrf

                        {{-- Base Amount --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Base Service Amount (RM) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">RM</span>
                                <input type="number" name="base_amount" class="form-control"
                                       step="0.01" min="0"
                                       value="{{ old('base_amount', $serviceRequest->service->base_price) }}"
                                       id="baseAmount" required>
                            </div>
                            <div class="form-text">Pre-filled from service base price. Adjust if needed.</div>
                        </div>

                        {{-- Add-on Charges --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Add-on / Additional Charges (RM)</label>
                            <div class="input-group">
                                <span class="input-group-text">RM</span>
                                <input type="number" name="addon_amount" class="form-control"
                                       step="0.01" min="0"
                                       value="{{ old('addon_amount', '0.00') }}"
                                       id="addonAmount">
                            </div>
                        </div>

                        {{-- Add-on Description --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Add-on Description</label>
                            <textarea name="addon_description" class="form-control" rows="3"
                                      placeholder="e.g. Rush processing fee, Extra consultation session, SSM express fee...">{{ old('addon_description') }}</textarea>
                            <div class="form-text">Describe what the additional charges are for.</div>
                        </div>

                        {{-- Total Preview --}}
                        <div class="p-3 rounded mb-4" style="background:#f0f4ff;border-left:4px solid #1B2B4B;">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold">Estimated Total</span>
                                <span class="fw-bold fs-5" style="color:#1B2B4B;" id="totalPreview">
                                    RM {{ number_format($serviceRequest->service->base_price, 2) }}
                                </span>
                            </div>
                        </div>

                        {{-- Due Date --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Payment Due Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="due_date" class="form-control"
                                   value="{{ old('due_date', now()->addDays(14)->format('Y-m-d')) }}"
                                   min="{{ now()->addDay()->format('Y-m-d') }}"
                                   required>
                            <div class="form-text">Default: 14 days from today.</div>
                        </div>

                        {{-- Notes --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Invoice Notes (Optional)</label>
                            <textarea name="notes" class="form-control" rows="2"
                                      placeholder="Any additional notes for the client...">{{ old('notes') }}</textarea>
                        </div>

                        {{-- Confirmation Warning --}}
                        <div class="alert alert-info border-0 mb-4">
                            <i class="bi bi-info-circle me-2"></i>
                            Generating this invoice will <strong>mark the service request as Completed</strong>.
                            This action cannot be undone.
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn"
                                    style="background:#1B2B4B;color:#fff;">
                                <i class="bi bi-receipt me-2"></i>Generate Invoice & Mark Completed
                            </button>
                            <a href="{{ route('admin.documents.show', $serviceRequest->request_ID) }}"
                               class="btn btn-outline-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    // Live total preview
    const baseInput  = document.getElementById('baseAmount');
    const addonInput = document.getElementById('addonAmount');
    const totalPreview = document.getElementById('totalPreview');

    function updateTotal() {
        const base  = parseFloat(baseInput.value)  || 0;
        const addon = parseFloat(addonInput.value) || 0;
        totalPreview.textContent = 'RM ' + (base + addon).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    }

    baseInput.addEventListener('input', updateTotal);
    addonInput.addEventListener('input', updateTotal);
</script>
@endsection