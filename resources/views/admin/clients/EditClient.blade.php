@extends('layouts.app')

@section('title', 'Edit Client — Mizan BMS')
@section('page-title', 'Edit Client')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-header">
        <h4>Edit Client</h4>
        <p>Update client information</p>
    </div>
    <a href="{{ route('admin.clients.index') }}" class="btn btn-outline-secondary d-flex align-items-center gap-2">
        <i class="bi bi-arrow-left"></i> Back to Clients
    </a>
</div>

<div class="card border-0 shadow-sm" style="border-radius:10px; max-width:640px;">
    <div class="card-body p-4">

        @if($errors->any())
            <div class="alert alert-danger mb-3" style="font-size:13px;">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.clients.update', $client->client_ID) }}">
            @csrf
            @method('PUT')

            <h6 class="fw-semibold mb-3" style="color:var(--navy);">Company Information</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Company Name <span class="text-muted">(optional)</span></label>
                    <input type="text" name="client_company_name" class="form-control" value="{{ old('client_company_name', $client->client_company_name) }}" placeholder="ABC Trading Sdn Bhd"/>
                </div>
                <div class="col-md-6">
                    <label class="form-label">SSM Registration Number <span class="text-muted">(optional)</span></label>
                    <input type="text" name="client_register_num" class="form-control" value="{{ old('client_register_num', $client->client_register_num) }}" placeholder="202301012345"/>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Financial Year End <span class="text-muted">(optional)</span></label>
                    <input type="date" name="client_financial_year_end" class="form-control" value="{{ old('client_financial_year_end', $client->client_financial_year_end) }}"/>
                </div>
            </div>

            <hr class="my-3"/>
            <h6 class="fw-semibold mb-3" style="color:var(--navy);">Contact Person</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="client_name" class="form-control" value="{{ old('client_name', $client->client_name) }}" required/>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Contact Person <span class="text-danger">*</span></label>
                    <input type="text" name="client_contact_person" class="form-control" value="{{ old('client_contact_person', $client->client_contact_person) }}" required/>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                    <input type="text" name="client_phone" class="form-control" value="{{ old('client_phone', $client->client_phone) }}" required/>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email Address</label>
                    <input type="email" class="form-control" value="{{ $client->client_email }}" disabled/>
                    <div class="form-text">Email cannot be changed.</div>
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-end mt-3">
                <a href="{{ route('admin.clients.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-navy d-flex align-items-center gap-2">
                    <i class="bi bi-check-lg"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection