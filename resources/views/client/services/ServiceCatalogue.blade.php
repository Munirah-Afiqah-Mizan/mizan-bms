@extends('layouts.app')

@section('title', 'Service Catalogue')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Service Catalogue</h4>
    <small class="text-muted">Browse and request services from Mizan Business Solutions</small>
</div>

<!--@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif-->

<div class="row g-4">
    @forelse($services as $service)
    <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-body d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="fw-bold mb-0">{{ $service->service_name }}</h6>
                    @php $badge = match($service->complexity) { 'High' => 'danger', 'Medium' => 'warning text-dark', default => 'success' }; @endphp
                    <span class="badge bg-{{ $badge }}">{{ $service->complexity }}</span>
                </div>

                @if($service->service_description)
                    <p class="text-muted small mb-2">{{ $service->service_description }}</p>
                @endif

                @if($service->agencies_list !== 'None')
                    <small class="text-muted mb-2"><i class="bi bi-building me-1"></i>{{ $service->agencies_list }}</small>
                @endif

                <div class="mb-3">
                    <span class="badge bg-light text-dark border me-1">
                        <i class="bi bi-arrow-repeat me-1"></i>{{ $service->billing_cycle }}
                    </span>
                    <span class="badge bg-light text-dark border">
                        <i class="bi bi-file-earmark me-1"></i>{{ $service->requiredDocuments->count() }} required docs
                    </span>
                </div>

                @if($service->requiredDocuments->count() > 0)
                <div class="mb-3">
                    <small class="fw-semibold text-muted d-block mb-1">Required Documents:</small>
                    <ul class="list-unstyled mb-0">
                        @foreach($service->requiredDocuments as $doc)
                        <li class="small">
                            <i class="bi bi-{{ $doc->is_mandatory ? 'asterisk text-danger' : 'circle' }} me-1" style="font-size:0.6rem;"></i>
                            {{ $doc->document_name }}
                            @if(!$doc->is_mandatory)<span class="text-muted">(optional)</span>@endif
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('client.services.request') }}" method="POST" class="mt-auto">
                    @csrf
                    <input type="hidden" name="service_ID" value="{{ $service->service_ID }}">
                    <button type="submit" class="btn btn-sm w-100" style="background:#7B5217;color:#fff;border-color:#7B5217;"
                        onclick="return confirm('Request {{ $service->service_name }}?')">
                        <i class="bi bi-send me-1"></i> Request This Service
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5 text-muted">
        <i class="bi bi-grid fs-2 d-block mb-2"></i>No services available at the moment.
    </div>
    @endforelse
</div>
@endsection