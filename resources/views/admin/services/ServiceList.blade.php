@extends('layouts.app')

@section('title', 'Manage Services')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Manage Services</h4>
        <small class="text-muted">All services offered by Mizan Business Solutions</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary" style="background:#1B2B4B;border-color:#1B2B4B;">
            <i class="bi bi-plus-lg me-1"></i> Add New Service
        </a>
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
                    <th class="py-3">Service Name</th>
                    <th class="py-3">Regulatory Bodies</th>
                    <th class="py-3">Complexity</th>
                    <th class="py-3">Billing Cycle</th>
                    <th class="py-3">Required Docs</th>
                    <th class="py-3">Status</th>
                    <th class="py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $i => $service)
                <tr>
                    <td class="px-4">{{ $i + 1 }}</td>
                    <td>
                        <div class="fw-semibold">{{ $service->service_name }}</div>
                        @if($service->service_description)
                            <small class="text-muted">{{ Str::limit($service->service_description, 60) }}</small>
                        @endif
                    </td>
                    <td><small>{{ $service->agencies_list }}</small></td>
                    <td>
                        @php $badge = match($service->complexity) { 'High' => 'danger', 'Medium' => 'warning text-dark', default => 'success' }; @endphp
                        <span class="badge bg-{{ $badge }}">{{ $service->complexity }}</span>
                    </td>
                    <td>{{ $service->billing_cycle }}</td>
                    <td><span class="badge bg-secondary">{{ $service->requiredDocuments->count() }} docs</span></td>
                    <td>
                        <span class="badge bg-{{ $service->is_active ? 'success' : 'secondary' }}">
                            {{ $service->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.services.edit', $service->service_ID) }}" class="btn btn-sm btn-outline-primary me-1">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.services.toggle', $service->service_ID) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-sm {{ $service->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                onclick="return confirm('{{ $service->is_active ? 'Deactivate' : 'Activate' }} this service?')">
                                <i class="bi bi-{{ $service->is_active ? 'x-circle' : 'check-circle' }}"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-folder2-open fs-3 d-block mb-2"></i>
                        No services added yet. <a href="{{ route('admin.services.create') }}">Add your first service</a>.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection