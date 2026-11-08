@extends('layouts.app')

@section('title', 'Invoice ' . $invoice->invoice_number)

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex align-items-center mb-4">
        @if($isAdmin)
        <a href="{{ route('admin.invoices.index') }}" class="btn btn-sm btn-outline-secondary me-3">
            <i class="bi bi-arrow-left"></i>
        </a>
        @else
        <a href="{{ route('client.invoices.index') }}" class="btn btn-sm btn-outline-secondary me-3">
            <i class="bi bi-arrow-left"></i>
        </a>
        @endif
        <div>
            <h4 class="fw-bold mb-0" style="color:{{ $isAdmin ? '#1B2B4B' : '#7B5217' }};">
                <i class="bi bi-receipt me-2"></i>{{ $invoice->invoice_number }}
            </h4>
            <small class="text-muted">Invoice Detail</small>
        </div>
        <div class="ms-auto d-flex gap-2">
            @if($isAdmin && $invoice->status === 'Unpaid')
            <form action="{{ route('admin.invoices.paid', $invoice->invoice_ID) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-sm btn-success"
                        onclick="return confirm('Mark this invoice as paid?')">
                    <i class="bi bi-check-circle me-1"></i>Mark as Paid
                </button>
            </form>
            @endif
            <button onclick="window.print()" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-printer me-1"></i>Print
            </button>
        </div>
    </div>

    <!--@if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif-->

    {{-- Invoice Card --}}
    <div class="card border-0 shadow-sm" id="invoicePrintArea">
        <div class="card-body p-5">

            {{-- Header --}}
            <div class="row mb-5">
                <div class="col-md-6">
                    <h2 class="fw-bold" style="color:#1B2B4B;">MIZAN BMS</h2>
                    <div class="text-muted small">Business Management System</div>
                </div>
                <div class="col-md-6 text-end">
                    <h3 class="fw-bold mb-1" style="color:#1B2B4B;">INVOICE</h3>
                    <div class="fs-5 fw-semibold text-muted">{{ $invoice->invoice_number }}</div>
                    <span class="badge bg-{{ $invoice->status_color }} mt-1">
                        {{ $invoice->status }}
                    </span>
                </div>
            </div>

            <hr class="mb-4">

            {{-- Client & Dates --}}
            <div class="row mb-5">
                <div class="col-md-6">
                    <div class="small text-muted fw-semibold text-uppercase mb-2">Bill To</div>
                    <div class="fw-bold fs-5">{{ $invoice->serviceRequest->client->name }}</div>
                    <div class="text-muted">{{ $invoice->serviceRequest->client->email }}</div>
                    @if($invoice->serviceRequest->client->phone)
                    <div class="text-muted">{{ $invoice->serviceRequest->client->phone }}</div>
                    @endif
                    @if($invoice->serviceRequest->client->address)
                    <div class="text-muted small mt-1">{{ $invoice->serviceRequest->client->address }}</div>
                    @endif
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="row">
                        <div class="col-6 text-muted small">Invoice Date:</div>
                        <div class="col-6 fw-semibold small">{{ $invoice->invoice_date->format('d M Y') }}</div>
                    </div>
                    <div class="row mt-1">
                        <div class="col-6 text-muted small">Due Date:</div>
                        <div class="col-6 fw-semibold small">
                            {{ $invoice->due_date->format('d M Y') }}
                            @if($invoice->status === 'Unpaid' && $invoice->due_date->isPast())
                                <span class="badge bg-danger ms-1" style="font-size:9px;">Overdue</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Service Table --}}
            <table class="table mb-4" style="border-collapse:separate;border-spacing:0;">
                <thead>
                    <tr style="background:#1B2B4B;color:#fff;">
                        <th class="py-3 px-4 rounded-start">Description</th>
                        <th class="py-3 px-4 text-end rounded-end">Amount (RM)</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Base Service --}}
                    <tr>
                        <td class="px-4 py-3">
                            <div class="fw-semibold">{{ $invoice->serviceRequest->service->service_name }}</div>
                            <small class="text-muted">Base service fee</small>
                        </td>
                        <td class="px-4 py-3 text-end fw-semibold">
                            RM {{ number_format($invoice->base_amount, 2) }}
                        </td>
                    </tr>

                    {{-- Add-on (if any) --}}
                    @if($invoice->addon_amount > 0)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="fw-semibold">Additional Charges</div>
                            @if($invoice->addon_description)
                                <small class="text-muted">{{ $invoice->addon_description }}</small>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-end fw-semibold">
                            RM {{ number_format($invoice->addon_amount, 2) }}
                        </td>
                    </tr>
                    @endif
                </tbody>
                <tfoot>
                    <tr style="background:#f8f9fa;">
                        <td class="px-4 py-3 fw-bold text-end">Total Amount</td>
                        <td class="px-4 py-3 text-end">
                            <span class="fw-bold fs-5" style="color:#1B2B4B;">
                                RM {{ number_format($invoice->total_amount, 2) }}
                            </span>
                        </td>
                    </tr>
                </tfoot>
            </table>

            {{-- Notes --}}
            @if($invoice->notes)
            <div class="p-3 rounded mb-4" style="background:#f8f9fa;border-left:4px solid #C4922A;">
                <div class="small fw-semibold text-muted mb-1">Notes</div>
                <div class="small">{{ $invoice->notes }}</div>
            </div>
            @endif

            {{-- Payment Info (for client) --}}
            @if(!$isAdmin)
            {{-- Payment Instructions --}}
            @if($invoice->status === 'Unpaid')
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header border-0 py-3" style="background:#7B5217;">
                    <h6 class="text-white mb-0"><i class="bi bi-bank me-2"></i>Payment Instructions</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">Please make payment via bank transfer to the following account:</p>
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted small" style="width:140px;">Bank</td>
                            <td class="fw-semibold small">Maybank</td>
                        </tr>
                        <tr>
                            <td class="text-muted small">Account Name</td>
                            <td class="fw-semibold small">Mizan Business Solutions</td>
                        </tr>
                        <tr>
                            <td class="text-muted small">Account No.</td>
                            <td class="fw-semibold small">1234-5678-9012</td>
                        </tr>
                        <tr>
                            <td class="text-muted small">Reference</td>
                            <td class="fw-semibold small" style="color:#7B5217;">{{ $invoice->invoice_number }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- Upload Evidence --}}
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-header border-0 py-3" style="background:#7B5217;">
                    <h6 class="text-white mb-0"><i class="bi bi-upload me-2"></i>Upload Payment Evidence</h6>
                </div>
                <div class="card-body">

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($invoice->payment_evidence)
                    <div class="p-3 rounded mb-3" style="background:#f0fff4;border-left:4px solid #28a745;">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-file-earmark-check text-success fs-5"></i>
                            <div>
                                <div class="fw-semibold small">Evidence Uploaded</div>
                                <div class="text-muted small">{{ $invoice->payment_evidence_name }}</div>
                                <div class="text-muted small">{{ $invoice->evidence_uploaded_at->format('d M Y, h:i A') }}</div>
                            </div>
                        </div>
                        <div class="small text-muted mt-2">
                            <i class="bi bi-clock me-1"></i>
                            Pending verification by our team. You may re-upload if needed.
                        </div>
                    </div>
                    @endif

                    <form action="{{ route('client.invoices.evidence', $invoice->invoice_ID) }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">
                                {{ $invoice->payment_evidence ? 'Replace Evidence' : 'Upload Receipt / Bank Slip' }}
                            </label>
                            <input type="file" name="payment_evidence" class="form-control form-control-sm"
                                accept=".jpg,.jpeg,.png,.pdf" required>
                            <div class="form-text">Accepted: JPG, PNG, PDF. Max size: 5MB.</div>
                            @error('payment_evidence')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-sm" style="background:#7B5217;color:#fff;">
                            <i class="bi bi-upload me-1"></i>
                            {{ $invoice->payment_evidence ? 'Re-upload Evidence' : 'Submit Payment Evidence' }}
                        </button>
                    </form>
                </div>
            </div>
            @endif {{-- end Unpaid --}}
            @endif {{-- end !isAdmin --}}

            {{-- ADMIN: view evidence if uploaded --}}
            @if($isAdmin && $invoice->payment_evidence)
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header border-0 py-3" style="background:#1B2B4B;">
                    <h6 class="text-white mb-0"><i class="bi bi-file-earmark-check me-2"></i>Payment Evidence</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-file-earmark-arrow-down fs-3 text-success"></i>
                            <div>
                                <div class="fw-semibold">{{ $invoice->payment_evidence_name }}</div>
                                <div class="text-muted small">
                                    Uploaded: {{ $invoice->evidence_uploaded_at->format('d M Y, h:i A') }}
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('admin.invoices.evidence.download', $invoice->invoice_ID) }}"
                        class="btn btn-sm btn-outline-success">
                            <i class="bi bi-download me-1"></i>Download
                        </a>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>

</div>

<style>
@media print {
    .btn, .alert, nav, .sidebar, form { display: none !important; }
    #invoicePrintArea { box-shadow: none !important; }
}
</style>
@endsection