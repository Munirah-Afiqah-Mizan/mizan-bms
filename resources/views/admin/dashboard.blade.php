@extends('layouts.app')

@section('title', 'Admin Dashboard — Mizan BMS')
@section('page-title', 'Dashboard')

@section('content')
<div class="page-header mb-4">
    <h4>Good morning, {{ Auth::guard('admin')->user()->admin_name }} 👋</h4>
    <p>Here's your firm's compliance overview for today.</p>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-label">Total Clients</div>
            <div class="stat-value">{{ $totalClients }}</div>
            <div class="text-muted" style="font-size:12px;">Registered clients</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="border-left:3px solid #C0392B;">
            <div class="stat-label">High Risk Deadlines</div>
            <div class="stat-value" style="color:#C0392B;">{{ $highRiskCount }}</div>
            <div class="text-muted" style="font-size:12px;">Require immediate action</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="border-left:3px solid #B45309;">
            <div class="stat-label">Medium Risk</div>
            <div class="stat-value" style="color:#B45309;">{{ $mediumRiskCount }}</div>
            <div class="text-muted" style="font-size:12px;">Monitor closely</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-label">Pending Invoices</div>
            <div class="stat-value">{{ $pendingInvoices }}</div>
            <div class="text-muted" style="font-size:12px;">Awaiting payment</div>
        </div>
    </div>
</div>

{{-- Quick links --}}
<div class="row g-3">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm" style="border-radius:10px;">
            <div class="card-header bg-white d-flex justify-content-between align-items-center" style="border-radius:10px 10px 0 0;">
                <h6 class="mb-0 fw-semibold" style="color:var(--navy);">High Risk Deadlines</h6>
                <a href="#" class="btn btn-sm btn-outline-secondary" style="font-size:12px;">View All</a>
            </div>
            <div class="card-body">
                <div class="text-center text-muted py-4" style="font-size:13px;">
                    <i class="bi bi-clock" style="font-size:32px; opacity:0.3;"></i>
                    <p class="mt-2 mb-0">No active deadlines yet.<br/>Deadlines will appear here in Increment 3.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm" style="border-radius:10px;">
            <div class="card-header bg-white" style="border-radius:10px 10px 0 0;">
                <h6 class="mb-0 fw-semibold" style="color:var(--navy);">Quick Actions</h6>
            </div>
            <div class="card-body d-flex flex-column gap-2">
                <a href="{{ route('admin.clients.create') }}" class="btn btn-navy d-flex align-items-center gap-2">
                    <i class="bi bi-person-plus"></i> Register New Client
                </a>
                <a href="{{ route('admin.clients.index') }}" class="btn btn-outline-secondary d-flex align-items-center gap-2">
                    <i class="bi bi-people"></i> View All Clients
                </a>
            </div>
        </div>
    </div>
</div>
@endsection