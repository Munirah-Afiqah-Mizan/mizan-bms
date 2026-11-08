@extends('layouts.app')

@section('title', 'Review Documents')

@section('content')
<div class="container-fluid py-4">

    <a href="{{ route('admin.documents.index') }}" class="btn btn-sm btn-outline-secondary mb-3">
        <i class="bi bi-arrow-left"></i> Back to Document List
    </a>

    @if($serviceRequest->status === 'Active' && !$serviceRequest->invoice)
    <a href="{{ route('admin.invoices.create', $serviceRequest->request_ID) }}"
    class="btn btn-sm ms-2" style="background:#C4922A;color:#fff;">
        <i class="bi bi-receipt me-1"></i> Generate Invoice & Complete
    </a>
    @elseif($serviceRequest->invoice)
    <a href="{{ route('admin.invoices.show', $serviceRequest->invoice->invoice_ID) }}"
    class="btn btn-sm btn-outline-secondary ms-2">
        <i class="bi bi-receipt me-1"></i> View Invoice
    </a>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-1" style="color:#1B2B4B;">{{ $serviceRequest->client->full_name }}</h5>
                    <div class="text-muted small mb-2">{{ $serviceRequest->client->email }}</div>
                    <div class="d-flex gap-3 flex-wrap">
                        <span><i class="bi bi-grid me-1"></i>{{ $serviceRequest->service->service_name }}</span>
                        <span>
                            @php $c = $serviceRequest->service->complexity; @endphp
                            <span class="badge rounded-pill {{ $c === 'High' ? 'bg-danger' : ($c === 'Medium' ? 'bg-warning text-dark' : 'bg-success') }}">
                                {{ $c }} Complexity
                            </span>
                        </span>
                        <span><i class="bi bi-calendar me-1"></i>Requested: {{ $serviceRequest->request_date }}</span>
                    </div>
                    @if($serviceRequest->service->agencies_list !== 'None')
                    <div class="mt-2">
                        <small class="text-muted">Regulatory Agencies: </small>
                        <small class="fw-semibold">{{ $serviceRequest->service->agencies_list }}</small>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            @php
                $required     = $serviceRequest->service->requiredDocuments->count();
                $approvedCnt  = $serviceRequest->documents->where('status','Approved')->count();
                $completeness = $required > 0 ? round(($approvedCnt / $required) * 100) : 100;
                $deadline     = $serviceRequest->deadline;
            @endphp
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="fw-bold fs-4" style="color:#1B2B4B;">{{ $completeness }}%</div>
                    <div class="text-muted small">Document Completeness</div>
                    <div class="progress mt-1" style="height:10px;">
                        <div class="progress-bar {{ $completeness >= 80 ? 'bg-success' : ($completeness >= 50 ? 'bg-warning' : 'bg-danger') }}"
                            style="width:{{ $completeness }}%"></div>
                    </div>
                    @if($deadline)
                    <hr>
                    <div class="fw-bold fs-5 text-{{ $deadline->urgency_color }}">
                        {{ $deadline->days_remaining >= 0 ? $deadline->days_remaining . ' days left' : abs($deadline->days_remaining) . ' days overdue' }}
                    </div>
                    <div class="text-muted small">Deadline: {{ $deadline->deadline_date->format('d M Y') }}</div>
                    <span class="badge bg-{{ $deadline->urgency_color }}">{{ $deadline->urgency_label }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header fw-semibold py-3" style="background:#1B2B4B;color:#fff;">
                    <i class="bi bi-files me-2"></i>Required Documents
                </div>
                <div class="card-body p-0">
                    @foreach($serviceRequest->service->requiredDocuments as $reqDoc)
                    @php
                        $uploaded = $serviceRequest->documents
                            ->where('required_doc_ID', $reqDoc->required_doc_ID)
                            ->sortByDesc('created_at')
                            ->first();
                    @endphp
                    <div class="border-bottom p-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="fw-semibold">
                                    {{ $reqDoc->document_name }}
                                    @if($reqDoc->is_mandatory)
                                        <span class="badge bg-danger ms-1" style="font-size:10px;">Required</span>
                                    @else
                                        <span class="badge bg-secondary ms-1" style="font-size:10px;">Optional</span>
                                    @endif
                                </div>
                                @if($reqDoc->document_description)
                                <small class="text-muted">{{ $reqDoc->document_description }}</small>
                                @endif
                            </div>
                            <div class="ms-3 text-end" style="min-width:120px;">
                                @if($uploaded)
                                    @if($uploaded->status === 'Approved')
                                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Approved</span>
                                    @elseif($uploaded->status === 'Rejected')
                                        <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Rejected</span>
                                    @else
                                        <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>Pending</span>
                                    @endif
                                @else
                                    <span class="badge bg-secondary">Not Uploaded</span>
                                @endif
                            </div>
                        </div>

                        @if($uploaded)
                        <div class="mt-2 p-2 rounded" style="background:#f8f9fa;">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <div>
                                    <i class="bi bi-paperclip me-1 text-muted"></i>
                                    <small>{{ $uploaded->file_name }}</small>
                                    <small class="text-muted ms-2">{{ $uploaded->file_size_formatted }}</small>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.documents.download', $uploaded->document_ID) }}"
                                       class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-download"></i> Download
                                    </a>
                                    @if($uploaded->status === 'Pending')
                                    <form method="POST" action="{{ route('admin.documents.approve', $uploaded->document_ID) }}" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-success"><i class="bi bi-check-lg"></i> Approve</button>
                                    </form>
                                    <button class="btn btn-sm btn-danger" type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#rejectForm{{ $uploaded->document_ID }}">
                                        <i class="bi bi-x-lg"></i> Reject
                                    </button>
                                    @endif
                                </div>
                            </div>
                            @if($uploaded->admin_remarks)
                            <div class="mt-1">
                                <small class="text-muted"><i class="bi bi-chat-left-text me-1"></i>Remark: {{ $uploaded->admin_remarks }}</small>
                            </div>
                            @endif
                            @if($uploaded->status === 'Pending')
                            <div class="collapse mt-2" id="rejectForm{{ $uploaded->document_ID }}">
                                <form method="POST" action="{{ route('admin.documents.reject', $uploaded->document_ID) }}">
                                    @csrf @method('PATCH')
                                    <div class="input-group">
                                        <input type="text" name="admin_remarks" class="form-control form-control-sm"
                                               placeholder="Reason for rejection (required)" required>
                                        <button class="btn btn-sm btn-danger" type="submit">Confirm Reject</button>
                                    </div>
                                </form>
                            </div>
                            @endif
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header fw-semibold py-3" style="background:#1B2B4B;color:#fff;">
                    <i class="bi bi-calendar-event me-2"></i>Set Deadline
                </div>
                <div class="card-body">
                    @if($serviceRequest->deadline)
                    <div class="alert alert-info py-2 small mb-3">
                        Current deadline: <strong>{{ $serviceRequest->deadline->deadline_date->format('d M Y') }}</strong>
                    </div>
                    @endif
                    <form method="POST" action="{{ route('admin.documents.deadline', $serviceRequest->request_ID) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Deadline Date <span class="text-danger">*</span></label>
                            <input type="date" name="deadline_date" class="form-control"
                                   value="{{ $serviceRequest->deadline?->deadline_date?->format('Y-m-d') }}"
                                   min="{{ now()->addDay()->format('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Notes (optional)</label>
                            <textarea name="notes" class="form-control" rows="3">{{ $serviceRequest->deadline?->notes }}</textarea>
                        </div>
                        <button type="submit" class="btn w-100" style="background:#1B2B4B;color:#fff;">
                            <i class="bi bi-calendar-check me-1"></i>
                            {{ $serviceRequest->deadline ? 'Update Deadline' : 'Set Deadline' }}
                        </button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-3">
                <div class="card-header fw-semibold py-3" style="background:#C4922A;color:#fff;">
                    <i class="bi bi-diagram-3 me-2"></i>Fuzzy Logic Inputs
                </div>
                <div class="card-body">
                    <table class="table table-sm mb-0">
                        <tr>
                            <td class="text-muted small">Days Remaining</td>
                            <td class="fw-semibold small text-end">
                                @if($serviceRequest->deadline)
                                    {{ $serviceRequest->deadline->days_remaining }} days
                                @else
                                    <span class="text-muted">No deadline</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted small">Doc. Completeness</td>
                            <td class="fw-semibold small text-end">{{ $completeness }}%</td>
                        </tr>
                        <tr>
                            <td class="text-muted small">Service Complexity</td>
                            <td class="fw-semibold small text-end">{{ $serviceRequest->service->complexity }}</td>
                        </tr>
                    </table>
                    {{-- Dalam card Fuzzy Logic Inputs, lepas </table> --}}
                    @if($serviceRequest->deadline?->risk_level)
                    <hr>
                    <div class="text-center">
                        <div class="small text-muted mb-1">Deadline Risk</div>
                        <span class="badge fs-6 bg-{{ $serviceRequest->deadline->risk_color }}">
                            {{ $serviceRequest->deadline->risk_level }} Risk
                        </span>
                        <div class="small text-muted mt-1">
                            Score: {{ $serviceRequest->deadline->risk_score }}/100
                        </div>
                        <div class="small text-muted">
                            Calculated: {{ $serviceRequest->deadline->calculated_at?->format('d M Y, h:i A') }}
                        </div>
                    </div>
                    @else
                    <hr>
                    <div class="text-center small text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Set a deadline to calculate risk.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection