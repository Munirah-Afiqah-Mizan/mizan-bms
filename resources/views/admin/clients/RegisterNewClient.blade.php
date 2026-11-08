@extends('layouts.app')

@section('title', 'Register New Client — Mizan BMS')
@section('page-title', 'Register New Client')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-header">
        <h4>Register New Client</h4>
        <p>Create a client account and send login credentials</p>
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

        <form method="POST" action="{{ route('admin.clients.store') }}">
            @csrf

            <h6 class="fw-semibold mb-3" style="color:var(--navy);">Company Information</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Company Name <span class="text-muted">(optional)</span></label>
                    <input type="text" name="client_company_name" class="form-control" value="{{ old('client_company_name') }}" placeholder="ABC Trading Sdn Bhd"/>
                </div>
                <div class="col-md-6">
                    <label class="form-label">SSM Registration Number <span class="text-muted">(optional)</span></label>
                    <input type="text" name="client_register_num" class="form-control" value="{{ old('client_register_num') }}" placeholder="Leave blank if not yet registered"/>
                </div>
            </div>

            <hr class="my-3"/>
            <h6 class="fw-semibold mb-3" style="color:var(--navy);">Contact Person</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="client_name" class="form-control" value="{{ old('client_name') }}" placeholder="Full name" required/>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email Address <span class="text-danger">*</span></label>
                    <input type="email" name="client_email" class="form-control" value="{{ old('client_email') }}" placeholder="client@email.com" required/>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Contact Person <span class="text-danger">*</span></label>
                    <input type="text" name="client_contact_person" class="form-control" value="{{ old('client_contact_person') }}" placeholder="Primary contact person" required/>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                    <input type="text" name="client_phone" class="form-control" value="{{ old('client_phone') }}" placeholder="01X-XXXXXXXX" required/>
                </div>
            </div>

            <!--<div class="alert alert-info d-flex align-items-start gap-2" style="font-size:13px;">
                <i class="bi bi-info-circle mt-1"></i>
                <div>A temporary password will be automatically generated and displayed after saving. The client will be asked to complete their profile on first login.</div>
            </div>-->

            <div class="d-flex gap-2 justify-content-end mt-3">
                <a href="{{ route('admin.clients.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-navy d-flex align-items-center gap-2">
                    <i class="bi bi-person-check"></i> Create Account & Send Credentials
                </button>
            </div>
        </form>
    </div>
</div>
@endsection