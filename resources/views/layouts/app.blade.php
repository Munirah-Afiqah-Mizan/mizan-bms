<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>@yield('title', 'Mizan BMS')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"/>
    <style>
        :root {
            --navy: #1B2B4B;
            --navy-light: #243657;
            --gold: #C4922A;
            --gold-light: #F0C96A;
            --gold-dark: #a67820;
            --sidebar-width: 235px;
        }

        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }

        /* ════════════════════════════════
           SIDEBAR — Navy for Admin
                   — Gold for Client
        ════════════════════════════════ */
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        /* Admin sidebar = Navy */
        .sidebar.sidebar-admin { background-color: var(--navy); }

        /* Client sidebar = Gold gradient */
        .sidebar.sidebar-client { background-color: #7B5217; }

        /* ── Brand ── */
        .sidebar-brand {
            padding: 18px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex; align-items: center; gap: 10px;
        }

        .brand-icon {
            width: 36px; height: 36px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 16px; color: white;
            flex-shrink: 0;
        }

        /* Admin brand icon = Gold */
        .sidebar-admin .brand-icon { background: var(--gold); }

        /* Client brand icon = Glod */
        .sidebar-client .brand-icon { background: var(--gold); }

        .brand-text { font-size: 13px; font-weight: 600; color: white; line-height: 1.3; }
        .brand-text small { font-size: 10px; color: rgba(255,255,255,0.45); display: block; font-weight: 400; }

        /* ── User info strip ── */
        .sidebar-user {
            padding: 12px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .role-badge {
            font-size: 10px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.08em;
            margin-bottom: 2px;
        }

        /* Admin role badge = Gold */
        .sidebar-admin .role-badge { color: var(--gold-light); }

        /* Client role badge = light gold */
        .sidebar-client .role-badge { color: var(--gold-light); }

        .user-name { font-size: 13px; font-weight: 500; color: white; }

        /* ── Nav items ── */
        .sidebar-nav { flex: 1; padding: 10px 10px; overflow-y: auto; }

        .nav-item-custom {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 10px; border-radius: 7px;
            cursor: pointer; font-size: 13px; font-weight: 500;
            text-decoration: none; margin-bottom: 2px;
            transition: all 0.15s;
            color: rgba(255,255,255,0.65);
        }

        .nav-item-custom:hover { background: rgba(255,255,255,0.1); color: white; }

        /* Admin active nav = gold highlight */
        .sidebar-admin .nav-item-custom.active {
            background: rgba(196,146,42,0.2);
            color: var(--gold-light);
        }

        /* Client active nav = navy highlight */
        .sidebar-client .nav-item-custom.active {
            background: rgba(27,43,75,0.2);
            color: white;
        }

        .nav-item-custom i { width: 18px; text-align: center; font-size: 15px; }

        /* ── Footer ── */
        .sidebar-footer {
            padding: 10px 10px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-footer .nav-item-custom { color: rgba(255,255,255,0.5); }
        .sidebar-footer .nav-item-custom:hover { color: white; background: rgba(255,255,255,0.1); }

        /* ════════════════════════════════
           MAIN CONTENT
        ════════════════════════════════ */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex; flex-direction: column;
        }

        .topbar {
            background: white;
            border-bottom: 1px solid #e0dcd5;
            padding: 0 28px; height: 56px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 50;
        }

        .topbar-title { font-size: 15px; font-weight: 600; color: var(--navy); }

        .avatar {
            width: 32px; height: 32px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 600; color: white;
        }

        /* Admin avatar = navy */
        .avatar-admin { background: var(--navy); }

        /* Client avatar = deep brown-gold */
        .avatar-client { background: #7B5217;}

        .page-body { padding: 24px 28px; flex: 1; }

        /* ════════════════════════════════
           COMPONENTS
        ════════════════════════════════ */
        .stat-card {
            background: white; border-radius: 10px;
            padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .stat-card .stat-value { font-size: 28px; font-weight: 700; color: var(--navy); }
        .stat-card .stat-label { font-size: 11px; font-weight: 600; color: #6B7A99; text-transform: uppercase; letter-spacing: 0.06em; }

        /* Risk badges */
        .badge-high   { background: #FDECEA; color: #C0392B; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; }
        .badge-medium { background: #FEF3C7; color: #B45309; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; }
        .badge-low    { background: #E8F5EE; color: #1A7A4A; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; }

        /* Buttons */
        .btn-navy { background-color: var(--navy); color: white; border: none; }
        .btn-navy:hover { background-color: var(--navy-light); color: white; }
        .btn-gold { background-color: var(--gold); color: white; border: none; }
        .btn-gold:hover { background-color: var(--gold-dark); color: white; }

        /* Table */
        .table thead th {
            background-color: #f4f6f9;
            font-size: 11px; font-weight: 600;
            color: #6B7A99; text-transform: uppercase;
            letter-spacing: 0.06em;
            border-bottom: 1px solid #e0dcd5;
        }
        .table td { font-size: 13px; vertical-align: middle; }

        /* Page header */
        .page-header h4 { font-weight: 700; color: var(--navy); margin-bottom: 4px; }
        .page-header p  { font-size: 13px; color: #6B7A99; margin: 0; }

        /* Card */
        .content-card {
            background: white; border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            border: none;
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- ════════════════ SIDEBAR ════════════════ --}}
<div class="sidebar {{ Auth::guard('admin')->check() ? 'sidebar-admin' : 'sidebar-client' }}">

    {{-- Brand --}}
    <div class="sidebar-brand">
        <div class="brand-icon">M</div>
        <div class="brand-text">
            Mizan BMS
            <small>
                @auth('admin') Admin Portal @endauth
                @auth('client') Client Portal @endauth
            </small>
        </div>
    </div>

    {{-- User info --}}
    <div class="sidebar-user">
        @auth('admin')
            <div class="role-badge">Administrator</div>
            <div class="user-name">{{ Auth::guard('admin')->user()->admin_name }}</div>
        @endauth
        @auth('client')
            <div class="role-badge">Client</div>
            <div class="user-name">{{ Auth::guard('client')->user()->client_company_name ?? Auth::guard('client')->user()->client_name }}</div>
        @endauth
    </div>

    {{-- Navigation --}}
    <div class="sidebar-nav">
        @auth('admin')
            <a href="{{ route('admin.dashboard') }}"
               class="nav-item-custom {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> Dashboard
            </a>
            <a href="{{ route('admin.clients.index') }}"
               class="nav-item-custom {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Manage Clients
            </a>
            {{-- Manage Services dropdown --}}
            <div>
                <a class="nav-item-custom d-flex justify-content-between align-items-center {{ request()->is('admin/services*') || request()->is('admin/service-requests*') ? 'active' : '' }}"
                    data-bs-toggle="collapse" href="#servicesMenu" role="button" style="text-decoration:none;">
                    <span>
                        <i class="bi bi-grid-3x3-gap"></i> Manage Services
                        @if($pendingRequestCount > 0)
                            <span class="badge rounded-pill ms-1" style="background:#C4922A;font-size:10px;">
                                {{ $pendingRequestCount }}
                            </span>
                        @endif
                    </span>
                    <i class="bi bi-chevron-down small"></i>
                </a>
                <div class="collapse {{ request()->is('admin/services*') || request()->is('admin/service-requests*') ? 'show' : '' }}" id="servicesMenu">
                    <div class="ms-4 mt-1">
                        <a href="{{ route('admin.services.index') }}" class="nav-item-custom py-2 {{ request()->routeIs('admin.services.index') ? 'active' : '' }}" style="font-size:12px;">
                            <i class="bi bi-list-ul"></i> Service List
                        </a>
                        <a href="{{ route('admin.services.requests') }}" class="nav-item-custom py-2 {{ request()->routeIs('admin.services.requests') ? 'active' : '' }}" style="font-size:12px;">
                            <i class="bi bi-inbox"></i> Service Requests
                            @if($pendingRequestCount > 0)
                                <span class="badge rounded-pill ms-1" style="background:#C4922A;font-size:10px;">
                                    {{ $pendingRequestCount }}
                                </span>
                            @endif
                        </a>
                    </div>
                </div>
            </div>
            <a href="{{ route('admin.documents.index') }}"
            class="nav-item-custom {{ request()->is('admin/documents*') ? 'active' : '' }}">
                <i class="bi bi-folder2-open"></i> Manage Documents
                @if($pendingDocumentCount > 0)
                    <span class="badge rounded-pill ms-1" style="background:#C4922A;font-size:10px;">{{ $pendingDocumentCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.invoices.index') }}"
               class="nav-item-custom {{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i> Manage Invoice
            </a>
            <a href="{{ route('admin.reports.index') }}"
               class="nav-item-custom {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line"></i> Manage Report
            </a>
            <a href="{{ route('admin.profile') }}"
               class="nav-item-custom {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i> My Profile
            </a>
        @endauth

        @auth('client')
            <a href="{{ route('client.dashboard') }}"
               class="nav-item-custom {{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> Dashboard
            </a>
            {{-- Manage Services dropdown --}}
            <div>
                <a class="nav-item-custom d-flex justify-content-between align-items-center {{ request()->is('client/services*') ? 'active' : '' }}"
                    data-bs-toggle="collapse" href="#clientServicesMenu" role="button" style="text-decoration:none;">
                    <span><i class="bi bi-grid"></i> Manage Services</span>
                    <i class="bi bi-chevron-down small"></i>
                </a>
                <div class="collapse {{ request()->is('client/services*') ? 'show' : '' }}" id="clientServicesMenu">
                    <div class="ms-4 mt-1">
                        <a href="{{ route('client.services.catalogue') }}" class="nav-item-custom py-2 {{ request()->routeIs('client.services.catalogue') ? 'active' : '' }}" style="font-size:12px;">
                            <i class="bi bi-shop"></i> Service Catalogue
                        </a>
                        <a href="{{ route('client.services.my') }}" class="nav-item-custom py-2 {{ request()->routeIs('client.services.my') ? 'active' : '' }}" style="font-size:12px;">
                            <i class="bi bi-list-check"></i> My Services
                        </a>
                    </div>
                </div>
            </div>
            <a href="{{ route('client.documents.index') }}"
            class="nav-item-custom {{ request()->routeIs('client.documents.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-arrow-up"></i> Manage Document
            </a>
            <a href="{{ route('client.invoices.index') }}"
               class="nav-item-custom {{ request()->routeIs('client.invoices.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i> Manage Invoice
            </a>
            <a href="{{ route ('client.reports.index') }}"
               class="nav-item-custom {{ request()->routeIs('client.reports.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line"></i> Manage Report
            </a>
            <a href="{{ route('client.profile') }}"
               class="nav-item-custom {{ request()->routeIs('client.profile') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i> My Profile
            </a>
        @endauth
    </div>

    {{-- Logout --}}
    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-item-custom w-100 border-0 bg-transparent text-start">
                <i class="bi bi-box-arrow-left"></i> Sign Out
            </button>
        </form>
    </div>
</div>

{{-- ════════════════ MAIN CONTENT ════════════════ --}}
<div class="main-content">

    {{-- Topbar --}}
    <div class="topbar">
        <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted" style="font-size:13px;">
                @auth('admin'){{ Auth::guard('admin')->user()->admin_name }}@endauth
                @auth('client'){{ Auth::guard('client')->user()->client_name }}@endauth
            </span>
            <div class="avatar {{ Auth::guard('admin')->check() ? 'avatar-admin' : 'avatar-client' }}">
                @auth('admin'){{ strtoupper(substr(Auth::guard('admin')->user()->admin_name,0,1)) }}@endauth
                @auth('client'){{ strtoupper(substr(Auth::guard('client')->user()->client_name,0,1)) }}@endauth
            </div>
        </div>
    </div>

    {{-- Page body --}}
    <div class="page-body">

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert" style="font-size:13px;">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert" style="font-size:13px;">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ session('error') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>