@extends('layouts.app')

@section('title', 'Client Dashboard — Mizan BMS')
@section('page-title', 'Dashboard')

@section('content')
<div class="page-header mb-4">
    <h4>Good morning, {{ $client->client_name }} 👋</h4>
    <p>Here's an overview of your compliance status today.</p>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-label">Active Services</div>
            <div class="stat-value">{{ $activeServices }}</div>
            <div class="text-muted" style="font-size:12px;">Current subscriptions</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-left:3px solid #B45309;">
            <div class="stat-label">Upcoming Deadlines</div>
            <div class="stat-value" style="color:#B45309;">{{ $upcomingDeadlines->count() }}</div>
            <div class="text-muted" style="font-size:12px;">Compliance filings due</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-label">Pending Invoices</div>
            <div class="stat-value">{{ $pendingInvoices }}</div>
            <div class="text-muted" style="font-size:12px;">Awaiting payment</div>
        </div>
    </div>
</div>

{{-- Content --}}
<div class="row g-3">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm" style="border-radius:10px;">
            <div class="card-header bg-white" style="border-radius:10px 10px 0 0;">
                <h6 class="mb-0 fw-semibold" style="color:var(--navy);">Active Services</h6>
            </div>
            <div class="card-body">
                <div class="text-center text-muted py-4" style="font-size:13px;">
                    <i class="bi bi-briefcase" style="font-size:32px; opacity:0.3;"></i>
                    <p class="mt-2 mb-0">No active services yet.<br/>Services will appear here in Increment 2.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm" style="border-radius:10px;">
            <div class="card-header bg-white" style="border-radius:10px 10px 0 0;">
                <h6 class="mb-0 fw-semibold" style="color:var(--navy);">Deadline Alerts</h6>
            </div>
            <div class="card-body">
                <div class="text-center text-muted py-4" style="font-size:13px;">
                    <i class="bi bi-bell" style="font-size:32px; opacity:0.3;"></i>
                    <p class="mt-2 mb-0">No deadline alerts yet.<br/>Alerts will appear here in Increment 3.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection