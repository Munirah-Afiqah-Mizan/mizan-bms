@extends('layouts.app')

@section('title', 'Service Requests')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">Service Requests</h4>
        <small class="text-muted">Approve or reject client service requests</small>
    </div>
</div>

<!--@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif-->

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead style="background:#1B2B4B;color:#fff;">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="py-3">Client</th>
                    <th class="py-3">Service</th>
                    <th class="py-3">Complexity</th>
                    <th class="py-3">Request Date</th>
                    <th class="py-3">Status</th>
                    <th class="py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $i => $req)
                <tr>
                    <td class="px-4">{{ $i + 1 }}</td>
                    <td>
                        <div class="fw-semibold">{{ $req->client->client_name }}</div>
                        <small class="text-muted">{{ $req->client->client_company_name }}</small>
                    </td>
                    <td>{{ $req->service->service_name }}</td>
                    <td>
                        @php $badge = match($req->service->complexity) { 'High' => 'danger', 'Medium' => 'warning text-dark', default => 'success' }; @endphp
                        <span class="badge bg-{{ $badge }}">{{ $req->service->complexity }}</span>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($req->request_date)->format('d M Y') }}</td>
                    <td>
                        @php $sb = match($req->status) { 'Active' => 'success', 'Pending' => 'warning text-dark', 'Cancelled' => 'danger', default => 'secondary' }; @endphp
                        <span class="badge bg-{{ $sb }}">{{ $req->status }}</span>
                    </td>
                    <td>
                        @if($req->status === 'Pending')
                        <form action="{{ route('admin.services.approve', $req->request_ID) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-success me-1" onclick="return confirm('Approve this request?')">
                                <i class="bi bi-check-lg"></i> Approve
                            </button>
                        </form>
                        <form action="{{ route('admin.services.reject', $req->request_ID) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Reject this request?')">
                                <i class="bi bi-x-lg"></i> Reject
                            </button>
                        </form>
                        @else
                            <span class="text-muted small">No action</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>No service requests yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection