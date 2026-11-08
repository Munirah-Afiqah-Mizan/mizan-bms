@extends('layouts.app')

@section('title', 'My Invoices')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0" style="color:#7B5217;">
                <i class="bi bi-receipt me-2"></i>My Invoices
            </h4>
            <small class="text-muted">View all invoices for your services</small>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background:#f8f9fa;">
                        <tr>
                            <th class="px-4 py-3">Invoice No.</th>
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
                                <span class="fw-semibold" style="color:#7B5217;">
                                    {{ $invoice->invoice_number }}
                                </span>
                            </td>
                            <td>{{ $invoice->serviceRequest->service->service_name }}</td>
                            <td>
                                <span class="fw-semibold">RM {{ number_format($invoice->total_amount, 2) }}</span>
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
                                <a href="{{ route('client.invoices.show', $invoice->invoice_ID) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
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