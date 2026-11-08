@extends('layouts.app')

@section('title', 'Document Management')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0" style="color:#1B2B4B;">
                <i class="bi bi-folder2-open me-2"></i>Document Management
            </h4>
            <small class="text-muted">Review and approve client-uploaded documents</small>
        </div>
    </div>

    @php
        $totalRequests  = $requests->count();
        $pendingDocs    = $requests->sum(fn($r) => $r->documents->where('status','Pending')->count());
        $approvedDocs   = $requests->sum(fn($r) => $r->documents->where('status','Approved')->count());
        $rejectedDocs   = $requests->sum(fn($r) => $r->documents->where('status','Rejected')->count());
    @endphp
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center py-3">
                <div class="fs-3 fw-bold" style="color:#1B2B4B;">{{ $totalRequests }}</div>
                <div class="text-muted small">Active Requests</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center py-3">
                <div class="fs-3 fw-bold text-warning">{{ $pendingDocs }}</div>
                <div class="text-muted small">Pending Review</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center py-3">
                <div class="fs-3 fw-bold text-success">{{ $approvedDocs }}</div>
                <div class="text-muted small">Approved</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center py-3">
                <div class="fs-3 fw-bold text-danger">{{ $rejectedDocs }}</div>
                <div class="text-muted small">Rejected</div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if($requests->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-folder-x fs-1 d-block mb-2"></i>
                    No active service requests yet.
                </div>
            @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background:#1B2B4B; color:#fff;">
                        <tr>
                            <th class="px-4 py-3">Client</th>
                            <th>Service</th>
                            <th>Complexity</th>
                            <th>Completeness</th>
                            <th>Deadline</th>
                            <th>Days Left</th>
                            <th>Pending Docs</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $req)
                        @php
                            $required     = $req->service->requiredDocuments->count();
                            $approved     = $req->documents->where('status','Approved')->count();
                            $pending      = $req->documents->where('status','Pending')->count();
                            $completeness = $required > 0 ? round(($approved/$required)*100) : 100;
                            $deadline     = $req->deadline;
                        @endphp
                        <tr>
                            <td class="px-4">
                                <div class="fw-semibold">{{ $req->client->full_name }}</div>
                                <small class="text-muted">{{ $req->client->email }}</small>
                            </td>
                            <td>{{ $req->service->service_name }}</td>
                            <td>
                                @php $c = $req->service->complexity; @endphp
                                <span class="badge rounded-pill {{ $c === 'High' ? 'bg-danger' : ($c === 'Medium' ? 'bg-warning text-dark' : 'bg-success') }}">
                                    {{ $c }}
                                </span>
                            </td>
                            <td style="min-width:140px;">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height:8px;">
                                        <div class="progress-bar {{ $completeness >= 80 ? 'bg-success' : ($completeness >= 50 ? 'bg-warning' : 'bg-danger') }}"
                                            style="width:{{ $completeness }}%"></div>
                                    </div>
                                    <small>{{ $completeness }}%</small>
                                </div>
                            </td>
                            <td>
                                @if($deadline)
                                    {{ $deadline->deadline_date->format('d M Y') }}
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                @if($deadline)
                                    @php $days = $deadline->days_remaining; @endphp
                                    <span class="badge rounded-pill bg-{{ $deadline->urgency_color }}">
                                        {{ $days >= 0 ? $days . ' days' : abs($days) . ' days ago' }}
                                    </span>
                                @else
                                    <span class="text-muted">Not set</span>
                                @endif
                            </td>
                            <td>
                                @if($pending > 0)
                                    <span class="badge bg-warning text-dark">{{ $pending }} pending</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.documents.show', $req->request_ID) }}"
                                   class="btn btn-sm" style="background:#1B2B4B;color:#fff;">
                                    <i class="bi bi-eye"></i> Review
                                </a>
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
@endsection