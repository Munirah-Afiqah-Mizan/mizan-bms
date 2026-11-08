@extends('layouts.app')

@section('title', 'Manage Documents')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0" style="color:#7B5217;">
                <i class="bi bi-folder2-open me-2"></i>Manage Documents
            </h4>
            <small class="text-muted">Upload and manage your service documents</small>
        </div>
    </div>

    @if($requests->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5 text-muted">
                <i class="bi bi-folder-x fs-1 d-block mb-2"></i>
                No active services yet.
                <div class="mt-2">
                    <a href="{{ route('client.services.catalogue') }}" class="btn btn-sm"
                       style="background:#7B5217;color:#fff;">Browse Services</a>
                </div>
            </div>
        </div>
    @else
        @foreach($requests as $req)
        @php
            $required     = $req->service->requiredDocuments->count();
            $approvedCnt  = $req->documents->where('status','Approved')->count();
            $pendingCnt   = $req->documents->where('status','Pending')->count();
            $rejectedCnt  = $req->documents->where('status','Rejected')->count();
            $completeness = $required > 0 ? round(($approvedCnt/$required)*100) : 100;
            $deadline     = $req->deadline;
        @endphp
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <div class="row align-items-center">

                    {{-- Service Info --}}
                    <div class="col-md-3">
                        <div class="fw-bold" style="color:#7B5217;">
                            {{ $req->service->service_name }}
                        </div>
                        <small class="text-muted">
                            Requested: {{ \Carbon\Carbon::parse($req->request_date)->format('d M Y') }}
                        </small>
                        <div class="mt-1">
                            <span class="badge bg-success">Active</span>
                            @php $c = $req->service->complexity; @endphp
                            <span class="badge rounded-pill ms-1 {{ $c === 'High' ? 'bg-danger' : ($c === 'Medium' ? 'bg-warning text-dark' : 'bg-success') }}">
                                {{ $c }}
                            </span>
                        </div>
                    </div>

                    {{-- Document Progress --}}
                    <div class="col-md-4">
                        <div class="small text-muted mb-1">Document Completeness</div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height:8px;">
                                <div class="progress-bar
                                    {{ $completeness >= 80 ? 'bg-success' : ($completeness >= 50 ? 'bg-warning' : 'bg-danger') }}"
                                    style="width:{{ $completeness }}%"></div>
                            </div>
                            <small class="fw-semibold">{{ $completeness }}%</small>
                        </div>
                        <div class="d-flex gap-3 mt-1">
                            <small class="text-success"><i class="bi bi-check-circle"></i> {{ $approvedCnt }} approved</small>
                            <small class="text-warning"><i class="bi bi-clock"></i> {{ $pendingCnt }} pending</small>
                            @if($rejectedCnt > 0)
                            <small class="text-danger"><i class="bi bi-x-circle"></i> {{ $rejectedCnt }} rejected</small>
                            @endif
                        </div>
                    </div>

                    {{-- Deadline --}}
                    <div class="col-md-3">
                        @if($deadline)
                        <div class="small text-muted">Deadline</div>
                        <div class="fw-semibold">{{ $deadline->deadline_date->format('d M Y') }}</div>
                        <span class="badge bg-{{ $deadline->urgency_color }}">
                            @if($deadline->days_remaining >= 0)
                                {{ $deadline->days_remaining }} days left
                            @else
                                {{ abs($deadline->days_remaining) }} days overdue
                            @endif
                        </span>
                        @else
                            <small class="text-muted"><i class="bi bi-calendar-x me-1"></i>No deadline set yet</small>
                        @endif
                    </div>

                    {{-- Action --}}
                    <div class="col-md-2 text-end">
                        <a href="{{ route('client.documents.show', $req->request_ID) }}"
                           class="btn btn-sm w-100" style="background:#7B5217;color:#fff;">
                            <i class="bi bi-folder2-open"></i> Manage
                            @if($rejectedCnt > 0)
                                <span class="badge bg-danger ms-1">!</span>
                            @endif
                        </a>
                    </div>

                </div>
            </div>
        </div>
        @endforeach
    @endif

</div>
@endsection