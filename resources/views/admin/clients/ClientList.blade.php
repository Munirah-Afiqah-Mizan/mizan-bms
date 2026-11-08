@extends('layouts.app')

@section('title', 'Manage Clients — Mizan BMS')
@section('page-title', 'Manage Clients')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-header">
        <h4>Manage Clients</h4>
        <p>{{ $clients->count() }} registered client(s)</p>
    </div>
    <a href="{{ route('admin.clients.create') }}" class="btn btn-navy d-flex align-items-center gap-2">
        <i class="bi bi-person-plus"></i> Add New Client
    </a>
</div>

<div class="card border-0 shadow-sm" style="border-radius:10px;">
    <div class="card-body p-0">
        @if($clients->isEmpty())
            <div class="text-center text-muted py-5">
                <i class="bi bi-people" style="font-size:48px; opacity:0.3;"></i>
                <p class="mt-3">No clients registered yet. Click "Add New Client" to get started.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Company</th>
                            <th>Contact Person</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Profile</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clients as $client)
                            <tr>
                                <td>
                                    <div class="fw-semibold" style="color:var(--navy);">{{ $client->client_company_name ?? '—' }}</div>
                                    <div class="text-muted" style="font-size:12px;">{{ $client->client_register_num ?? '—' }}</div>
                                </td>
                                <td>{{ $client->client_contact_person ?? $client->client_name }}</td>
                                <td style="font-size:12px;">{{ $client->client_email }}</td>
                                <td>{{ $client->client_phone ?? '—' }}</td>
                                <td>
                                    @if($client->profile_complete)
                                        <span class="badge badge-low">Complete</span>
                                    @else
                                        <span class="badge badge-medium">Pending</span>
                                    @endif
                                </td>
                                <td>
                                    @if($client->is_active)
                                        <span class="badge badge-low">Active</span>
                                    @else
                                        <span class="badge" style="background:#f0f0f0; color:#888;">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.clients.edit', $client->client_ID) }}" 
                                        class="btn btn-sm btn-outline-secondary" style="font-size:12px;">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        @if($client->is_active)
                                            <form method="POST" action="{{ route('admin.clients.deactivate', $client->client_ID) }}" onsubmit="return confirm('Deactivate this client?')">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger" style="font-size:12px;">Deactivate</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('admin.clients.activate', $client->client_ID) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-success" style="font-size:12px;">Activate</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection