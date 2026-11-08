@extends('layouts.app')

@section('title', 'Manage Invoices')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0" style="color:#1B2B4B;">
                <i class="bi bi-receipt me-2"></i>Manage Invoices
            </h4>
            <small class="text-muted">View and manage all client invoices</small>
        </div>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center py-3">
                <div class="fs-4 fw-bold" style="color:#1B2B4B;">{{ $invoices->count() }}</div>
                <div class="small text-muted">Total Invoices</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center py-3">
                <div class="fs-4 fw-bold text-danger">{{ $invoices->where('status','Unpaid')->count() }}</div>
                <div class="small text-muted">Unpaid</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center py-3">
                <div class="fs-4 fw-bold text-success">{{ $invoices->where('status','Paid')->count() }}</div>
                <div class="small text-muted">Paid</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center py-3">
                <div class="fs-4 fw-bold" style="color:#C4922A;">
                    RM {{ number_format($invoices->sum('total_amount'), 2) }}
                </div>
                <div class="small text-muted">Total Revenue</div>
            </div>
        </div>
    </div>

    <!--@if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif-->

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background:#f8f9fa;">
                        <tr>
                            <th class="px-4 py-3">Invoice No.</th>
                            <th class="py-3">Client</th>
                            <th class="py-3">Service</th>
                            <th class="py-3">Amount</th>
                            <th class="py-3">Invoice Date</th>
                            <th class="py-3">Due Date</th>
                            <th class="py-3">Status</th>
                            <th class="py-3 text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoices as $invoice)
                        <tr>
                            <td class="px-4">
                                <span class="fw-semibold" style="color:#1B2B4B;">
                                    {{ $invoice->invoice_number }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $invoice->serviceRequest->client->name }}</div>
                                <small class="text-muted">{{ $invoice->serviceRequest->client->email }}</small>
                            </td>
                            <td>
                                <div>{{ $invoice->serviceRequest->service->service_name }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">RM {{ number_format($invoice->total_amount, 2) }}</div>
                                @if($invoice->addon_amount > 0)
                                    <small class="text-muted">+RM {{ number_format($invoice->addon_amount, 2) }} add-on</small>
                                @endif
                            </td>
                            <td>{{ $invoice->invoice_date->format('d M Y') }}</td>
                            <td>
                                {{ $invoice->due_date->format('d M Y') }}
                                @if($invoice->status === 'Unpaid' && $invoice->due_date->isPast())
                                    <span class="badge bg-danger ms-1" style="font-size:10px;">Overdue</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $invoice->status_color }}">
                                    {{ $invoice->status }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.invoices.show', $invoice->invoice_ID) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="bi bi-receipt fs-2 d-block mb-2"></i>
                                No invoices yet.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection