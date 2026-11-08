@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <h4 class="fw-bold mb-0" style="color:#7B5217;">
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
                         style="width:80px;height:80px;background:#7B5217;">
                        <span class="text-white fw-bold fs-3">
                            {{ strtoupper(substr($user->client_name, 0, 1)) }}
                        </span>
                    </div>
                    <h5 class="fw-bold mb-1">{{ $user->client_name }}</h5>
                    <div class="text-muted small">{{ $user->client_email }}</div>
                    <span class="badge mt-2" style="background:#7B5217;">Client</span>

                    @if($user->client_phone)
                    <div class="mt-3 small text-muted">
                        <i class="bi bi-telephone me-1"></i>{{ $user->client_phone }}
                    </div>
                    @endif

                    @if($user->client_address)
                    <div class="mt-2 small text-muted">
                        <i class="bi bi-geo-alt me-1"></i>{{ $user->client_address }}
                    </div>
                    @endif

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
                <div class="card-header border-0 py-3" style="background:#7B5217;">
                    <h6 class="text-white mb-0"><i class="bi bi-person me-2"></i>Personal Information</h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('client.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="client_name"
                                       class="form-control @error('client_name') is-invalid @enderror"
                                       value="{{ old('client_name', $user->client_name) }}" required>
                                @error('client_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Phone Number</label>
                                <input type="text" name="client_phone"
                                       class="form-control"
                                       value="{{ old('client_phone', $user->client_phone ?? '') }}"
                                       placeholder="e.g. 012-3456789">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-semibold small">Address</label>
                                <input type="text" name="client_address"
                                       class="form-control"
                                       value="{{ old('client_address', $user->client_address ?? '') }}"
                                       placeholder="Your address">
                            </div>
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-sm" style="background:#7B5217;color:#fff;">
                                <i class="bi bi-check-circle me-1"></i>Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Change Password --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header border-0 py-3" style="background:#7B5217;">
                    <h6 class="text-white mb-0"><i class="bi bi-lock me-2"></i>Change Password</h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('client.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Hidden: keep required fields --}}
                        <input type="hidden" name="client_name"  value="{{ $user->client_name }}">
                        <input type="hidden" name="client_phone" value="{{ $user->client_phone }}">
                        <input type="hidden" name="client_address" value="{{ $user->client_address }}">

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