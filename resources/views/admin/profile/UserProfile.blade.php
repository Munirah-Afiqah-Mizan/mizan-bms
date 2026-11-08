@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <h4 class="fw-bold mb-0" style="color:#1B2B4B;">
            <i class="bi bi-person-circle me-2"></i>My Profile
        </h4>
        <small class="text-muted">Manage your account information</small>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- LEFT: Profile Card --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-5">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                         style="width:80px;height:80px;background:#1B2B4B;">
                        <span class="text-white fw-bold fs-3">
                            {{ strtoupper(substr($user->admin_name, 0, 1)) }}
                        </span>
                    </div>
                    <h5 class="fw-bold mb-1">{{ $user->admin_name }}</h5>
                    <div class="text-muted small">{{ $user->admin_email }}</div>
                    <span class="badge mt-2" style="background:#C4922A;">Administrator</span>

                    <div class="mt-3 small text-muted">
                        <i class="bi bi-calendar me-1"></i>
                        Member since {{ $user->created_at->format('M Y') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT: Edit Forms --}}
        <div class="col-md-8">

            {{-- Personal Info --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header border-0 py-3" style="background:#1B2B4B;">
                    <h6 class="text-white mb-0"><i class="bi bi-person me-2"></i>Personal Information</h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="admin_name"
                                       class="form-control @error('admin_name') is-invalid @enderror"
                                       value="{{ old('admin_name', $user->admin_name) }}" required>
                                @error('admin_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="admin_email"
                                       class="form-control @error('admin_email') is-invalid @enderror"
                                       value="{{ old('admin_email', $user->admin_email) }}" required>
                                @error('admin_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-sm" style="background:#1B2B4B;color:#fff;">
                                <i class="bi bi-check-circle me-1"></i>Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Change Password --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header border-0 py-3" style="background:#1B2B4B;">
                    <h6 class="text-white mb-0"><i class="bi bi-lock me-2"></i>Change Password</h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Hidden: keep required fields --}}
                        <input type="hidden" name="admin_name"  value="{{ $user->admin_name }}">
                        <input type="hidden" name="admin_email" value="{{ $user->admin_email }}">

                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label fw-semibold small">Current Password</label>
                                <input type="password" name="current_password"
                                       class="form-control @error('current_password') is-invalid @enderror"
                                       placeholder="Enter current password">
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">New Password</label>
                                <input type="password" name="new_password"
                                       class="form-control"
                                       placeholder="Min. 8 characters">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Confirm New Password</label>
                                <input type="password" name="new_password_confirmation"
                                       class="form-control"
                                       placeholder="Repeat new password">
                            </div>
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-lock me-1"></i>Change Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection