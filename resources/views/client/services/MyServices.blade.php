@extends('layouts.app')

@section('title', 'My Services')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">My Services</h4>
    <small class="text-muted">All your service requests and their current status</small>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead style="background:#7B5217;color:#fff;">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="py-3">Service</th>
                    <th class="py-3">Regulatory Bodies</th>
                    <th class="py-3">Complexity</th>
                    <th class="py-3">Billing</th>
                    <th class="py-3">Request Date</th>
                    <th class="py-3">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $i => $req)
                <tr>
                    <td class="px-4">{{ $i + 1 }}</td>
                    <td>
                        <div class="fw-semibold">{{ $req->service->service_name }}</div>
                        <small class="text-muted">{{ $req->service->service_description ? Str::limit($req->service->service_description, 50) : '' }}</small>
                    </td>
                    <td><small>{{ $req->service->agencies_list }}</small></td>
                    <td>
                        @php $badge = match($req->service->complexity) { 'High' => 'danger', 'Medium' => 'warning text-dark', default => 'success' }; @endphp
                        <span class="badge bg-{{ $badge }}">{{ $req->service->complexity }}</span>
                    </td>
                    <td>{{ $req->service->billing_cycle }}</td>
                    <td>{{ \Carbon\Carbon::parse($req->request_date)->format('d M Y') }}</td>
                    <td>
                        @php $sb = match($req->status) { 'Active' => 'success', 'Pending' => 'warning text-dark', 'Cancelled' => 'danger', default => 'secondary' }; @endphp
                        <span class="badge bg-{{ $sb }}">{{ $req->status }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-grid fs-3 d-block mb-2"></i>
                        You haven't requested any services yet.
                        <a href="{{ route('client.services.catalogue') }}" class="d-block mt-1">Browse the service catalogue</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection