@extends('layouts.app')

@section('title', 'Upload Documents')

@section('content')
<div class="container-fluid py-4">

    <a href="{{ route('client.services.my') }}" class="btn btn-sm btn-outline-secondary mb-3">
        <i class="bi bi-arrow-left"></i> Back to My Services
    </a>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="fw-bold mb-1" style="color:#7B5217;">
                        <i class="bi bi-folder2-open me-2"></i>{{ $serviceRequest->service->service_name }}
                    </h5>
                    <div class="text-muted small">Upload the required documents. Admin will review each one.</div>
                    @if($serviceRequest->service->agencies_list !== 'None')
                    <div class="mt-1">
                        <small class="text-muted">Regulatory bodies: </small>
                        <small class="fw-semibold">{{ $serviceRequest->service->agencies_list }}</small>
                    </div>
                    @endif
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    @php
                        $required     = $serviceRequest->service->requiredDocuments->count();
                        $approvedCnt  = $serviceRequest->documents->where('status','Approved')->count();
                        $completeness = $required > 0 ? round(($approvedCnt / $required) * 100) : 100;
                    @endphp
                    <div class="fw-bold fs-3" style="color:#7B5217;">{{ $completeness }}%</div>
                    <div class="text-muted small mb-1">Documents Complete</div>
                    <div class="progress" style="height:10px;">
                        <div class="progress-bar {{ $completeness >= 80 ? 'bg-success' : ($completeness >= 50 ? 'bg-warning' : 'bg-danger') }}"
                            style="width:{{ $completeness }}%"></div>
                    </div>
                    <small class="text-muted">{{ $approvedCnt }} / {{ $required }} approved</small>
                </div>
            </div>
        </div>
    </div>

    @if($serviceRequest->deadline)
    @php $dl = $serviceRequest->deadline; @endphp
    <div class="alert alert-{{ $dl->urgency_color }} d-flex align-items-center mb-4">
        <i class="bi bi-calendar-event me-2 fs-5"></i>
        <div>
            <strong>Deadline: {{ $dl->deadline_date->format('d F Y') }}</strong>
            —
            @if($dl->days_remaining >= 0)
                {{ $dl->days_remaining }} day(s) remaining
            @else
                {{ abs($dl->days_remaining) }} day(s) overdue
            @endif
            <span class="badge bg-{{ $dl->urgency_color }} ms-2">{{ $dl->urgency_label }}</span>
            @if($dl->notes)
            <div class="small mt-1">{{ $dl->notes }}</div>
            @endif
        </div>
    </div>
    @endif
    @if($serviceRequest->deadline?->risk_level)
    <div class="alert alert-{{ $serviceRequest->deadline->risk_color }} mb-4">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-exclamation-triangle fs-5"></i>
            <div>
                <strong>Deadline Risk: {{ $serviceRequest->deadline->risk_level }}</strong>
                <div class="small">
                    @if($serviceRequest->deadline->risk_level === 'High')
                        Please upload all required documents immediately!
                    @elseif($serviceRequest->deadline->risk_level === 'Medium')
                        Please complete your document submission soon.
                    @else
                        You are on track. Keep uploading your documents.
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($serviceRequest->service->requiredDocuments->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5 text-muted">
                <i class="bi bi-check-circle fs-1 text-success d-block mb-2"></i>
                No documents required for this service.
            </div>
        </div>
    @else
        @foreach($serviceRequest->service->requiredDocuments as $reqDoc)
        @php $uploaded = $uploadedMap[$reqDoc->required_doc_ID] ?? null; @endphp
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <div class="row align-items-start">
                    <div class="col-md-5">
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

                    <div class="col-md-3">
                        @if($uploaded)
                            @if($uploaded->status === 'Approved')
                                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Approved</span>
                            @elseif($uploaded->status === 'Rejected')
                                <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Rejected</span>
                            @else
                                <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>Pending Review</span>
                            @endif
                            <small class="text-muted d-block mt-1">{{ $uploaded->file_name }}</small>
                            @if($uploaded->admin_remarks)
                            <div class="alert alert-warning py-1 px-2 mt-2 small">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                <strong>Remark:</strong> {{ $uploaded->admin_remarks }}
                            </div>
                            @endif
                        @else
                            <span class="text-muted small"><i class="bi bi-dash-circle me-1"></i>Not uploaded yet</span>
                        @endif
                    </div>

                    <div class="col-md-4">
                        @if(!$uploaded || $uploaded->status === 'Rejected')
                        <form method="POST"
                              action="{{ route('client.documents.upload', $serviceRequest->request_ID) }}"
                              enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="required_doc_ID" value="{{ $reqDoc->required_doc_ID }}">
                            <div class="input-group input-group-sm">
                                <input type="file" name="document_file" class="form-control"
                                       accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" required>
                                <button type="submit" class="btn btn-sm" style="background:#7B5217;color:#fff;">
                                    <i class="bi bi-upload"></i> {{ $uploaded ? 'Re-upload' : 'Upload' }}
                                </button>
                            </div>
                            <div class="form-text">PDF, JPG, PNG, DOC — max 5 MB</div>
                        </form>
                        @elseif($uploaded->status === 'Pending')
                            <small class="text-muted"><i class="bi bi-hourglass-split me-1"></i>Waiting for admin review.</small>
                        @elseif($uploaded->status === 'Approved')
                            <small class="text-success"><i class="bi bi-shield-check me-1"></i>Document accepted.</small>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    @endif

</div>
@endsection