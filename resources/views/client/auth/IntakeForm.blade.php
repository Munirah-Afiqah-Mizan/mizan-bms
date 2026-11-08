<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Complete Your Profile — Mizan BMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <style>
        :root { --navy: #1B2B4B; --gold: #C4922A; }
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .brand-icon { width:40px; height:40px; background:var(--gold); border-radius:8px; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:18px; color:white; }
        .card { border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.08); border:none; }
        .btn-navy { background:var(--navy); color:white; border:none; }
        .btn-navy:hover { background:#243657; color:white; }
        .form-label { font-size:11px; font-weight:600; color:#6B7A99; text-transform:uppercase; letter-spacing:0.06em; }
        .form-control { border:1.5px solid #ddd8cf; border-radius:8px; font-size:14px; }
        .form-control:focus { border-color:var(--navy); box-shadow:none; }
        .step-bar { display:flex; margin-bottom:28px; }
        .step { flex:1; text-align:center; padding:8px; font-size:12px; font-weight:500; color:#6B7A99; border-bottom:2px solid #ddd8cf; }
        .step.active { color:var(--gold); border-color:var(--gold); }
    </style>
</head>
<body>
<div class="min-vh-100 d-flex align-items-center justify-content-center p-4">
    <div style="width:100%; max-width:680px;">

        <div class="text-center mb-4">
            <div class="brand-icon mx-auto mb-3">M</div>
            <h4 style="font-weight:700; color:var(--navy);">Complete Your Profile</h4>
            <p class="text-muted" style="font-size:13px;">Please fill in your details before accessing your portal.</p>
        </div>

        <div class="step-bar">
            <div class="step active">Company Info</div>
            <div class="step active">Contact Details</div>
            <div class="step active">Financial Info</div>
            <div class="step active">Set Password</div>
        </div>

        <div class="card">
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

                <form method="POST" action="{{ route('client.intake.save') }}">
                    @csrf

                    {{-- Company Info --}}
                    <h6 style="font-weight:600; color:var(--navy); margin-bottom:16px;">Company Information</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Registered Company Name <span class="text-muted">(optional)</span></label>
                            <input type="text" name="client_company_name" class="form-control" value="{{ old('client_company_name', $client->client_company_name) }}" placeholder="e.g. ABC Trading Sdn Bhd"/>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">SSM Registration Number <span class="text-muted">(optional)</span></label>
                            <input type="text" name="client_register_num" class="form-control" value="{{ old('client_register_num', $client->client_register_num) }}" placeholder="Leave blank if not yet registered"/>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Business Address <span class="text-danger">*</span></label>
                            <input type="text" name="client_address" class="form-control" value="{{ old('client_address', $client->client_address) }}" placeholder="Full registered business address" required/>
                        </div>
                    </div>

                    <hr class="my-3"/>
                    {{-- Contact Details --}}
                    <h6 style="font-weight:600; color:var(--navy); margin-bottom:16px;">Contact Details</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Contact Person Name <span class="text-danger">*</span></label>
                            <input type="text" name="client_contact_person" class="form-control" value="{{ old('client_contact_person', $client->client_contact_person) }}" placeholder="Full name" required/>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" name="client_phone" class="form-control" value="{{ old('client_phone', $client->client_phone) }}" placeholder="01X-XXXXXXXX" required/>
                        </div>
                    </div>

                    <hr class="my-3"/>
                    {{-- Financial Info --}}
                    <h6 style="font-weight:600; color:var(--navy); margin-bottom:16px;">Financial Information</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Financial Year End Date <span class="text-muted">(optional)</span></label>
                            <input type="date" name="client_financial_year_end" class="form-control" value="{{ old('client_financial_year_end', $client->client_financial_year_end) }}"/>
                        </div>
                    </div>

                    <hr class="my-3"/>
                    {{-- Set Password --}}
                    <h6 style="font-weight:600; color:var(--navy); margin-bottom:8px;">Set Your Password</h6>
                    <p class="text-muted mb-3" style="font-size:12px;">You received a temporary password via email. Please set a new password to secure your account.</p>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">New Password <span class="text-danger">*</span></label>
                            <input type="password" name="new_password" class="form-control" placeholder="Minimum 8 characters" required minlength="8"/>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                            <input type="password" name="new_password_confirmation" class="form-control" placeholder="Re-enter new password" required minlength="8"/>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-navy px-4">
                            Save & Continue to Dashboard
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>