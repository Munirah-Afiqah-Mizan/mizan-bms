@extends('layouts.app')

@section('title', 'Manage Report')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <h4 class="fw-bold mb-0" style="color:#7B5217;">
            <i class="bi bi-bar-chart-line me-2"></i>Manage Report
        </h4>
        <small class="text-muted">Your account summary and service history</small>
    </div>

    {{-- Service Summary --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center py-4">
                <div class="fs-2 fw-bold" style="color:#7B5217;">{{ $summary['total'] }}</div>
                <div class="small text-muted">Total Requests</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center py-4">
                <div class="fs-2 fw-bold text-success">{{ $summary['active'] }}</div>
                <div class="small text-muted">Active</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center py-4">
                <div class="fs-2 fw-bold text-secondary">{{ $summary['completed'] }}</div>
                <div class="small text-muted">Completed</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center py-4">
                <div class="fs-2 fw-bold text-warning">{{ $summary['pending'] }}</div>
                <div class="small text-muted">Pending</div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- Invoice Summary --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header border-0 py-3" style="background:#7B5217;">
                    <h6 class="text-white mb-0"><i class="bi bi-receipt me-2"></i>Invoice Summary</h6>
                </div>
                <div class="card-body">
                    @if($invoiceSummary['total'] === 0)
                        <div class="text-muted small text-center py-4">
                            <i class="bi bi-receipt fs-2 d-block mb-2"></i>
                            No invoices yet.
                        </div>
                    @else
                        <div class="text-center mb-4">
                            <div class="small text-muted">Total Billed</div>
                            <div class="fs-3 fw-bold" style="color:#7B5217;">
                                RM {{ number_format($invoiceSummary['total_paid'] + $invoiceSummary['total_pending'], 2) }}
                            </div>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="small text-muted">Paid</span>
                            <span class="small fw-semibold text-success">RM {{ number_format($invoiceSummary['total_paid'], 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="small text-muted">Outstanding</span>
                            <span class="small fw-semibold text-danger">RM {{ number_format($invoiceSummary['total_pending'], 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-2">
                            <span class="small text-muted">Invoices</span>
                            <span class="small">
                                <span class="badge bg-success">{{ $invoiceSummary['paid'] }} paid</span>
                                <span class="badge bg-danger ms-1">{{ $invoiceSummary['unpaid'] }} unpaid</span>
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Service History --}}
        <div class="col-md-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header border-0 py-3" style="background:#7B5217;">
                    <h6 class="text-white mb-0"><i class="bi bi-clock-history me-2"></i>Service History</h6>
                </div>
                <div class="card-body p-0">
                    @if($requests->isEmpty())
                        <div class="text-muted small text-center py-4">No service history yet.</div>
                    @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead style="background:#f8f9fa;">
                                <tr>
                                    <th class="px-4 py-3 small">Service</th>
                                    <th class="py-3 small">Request Date</th>
                                    <th class="py-3 small">Documents</th>
                                    <th class="py-3 small">Invoice</th>
                                    <th class="py-3 small">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($requests as $req)
                                @php
                                    $required    = $req->service->requiredDocuments->count();
                                    $approved    = $req->documents->where('status','Approved')->count();
                                    $completeness = $required > 0 ? round(($approved/$required)*100) : 100;
                                @endphp
                                <tr>
                                    <td class="px-4 py-3 small fw-semibold" style="color:#7B5217;">
                                        {{ $req->service->service_name }}
                                    </td>
                                    <td class="py-3 small text-muted">
                                        {{ $req->request_date->format('d M Y') }}
                                    </td>
                                    <td class="py-3">
                                        @if($required > 0)
                                        <div class="progress" style="height:6px;width:60px;">
                                            <div class="progress-bar bg-{{ $completeness >= 80 ? 'success' : ($completeness >= 50 ? 'warning' : 'danger') }}"
                                                 style="width:{{ $completeness }}%"></div>
                                        </div>
                                        <small class="text-muted">{{ $completeness }}%</small>
                                        @else
                                            <small class="text-muted">—</small>
                                        @endif
                                    </td>
                                    <td class="py-3 small">
                                        @if($req->invoice)
                                            <span class="badge bg-{{ $req->invoice->status_color }}">
                                                {{ $req->invoice->status }}
                                            </span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        @if($req->status === 'Active')
                                            <span class="badge bg-success">Active</span>
                                        @elseif($req->status === 'Pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($req->status === 'Completed')
                                            <span class="badge bg-secondary">Completed</span>
                                        @else
                                            <span class="badge bg-danger">Cancelled</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
@endsection