@extends('layouts.app')

@section('title', 'Manage Report')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <h4 class="fw-bold mb-0" style="color:#1B2B4B;">
            <i class="bi bi-bar-chart-line me-2"></i>Manage Report
        </h4>
        <small class="text-muted">System-wide analytics and performance overview</small>
    </div>

    {{-- ── 1. OVERVIEW STATS ── --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center py-4">
                    <div class="fs-2 fw-bold" style="color:#1B2B4B;">{{ $overview['total_requests'] }}</div>
                    <div class="small text-muted">Total Requests</div>
                    <div class="d-flex justify-content-center gap-2 mt-2">
                        <span class="badge bg-success" style="font-size:10px;">{{ $overview['completed_requests'] }} completed</span>
                        <span class="badge bg-warning text-dark" style="font-size:10px;">{{ $overview['active_requests'] }} active</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center py-4">
                    <div class="fs-2 fw-bold" style="color:#1B2B4B;">{{ $overview['total_clients'] }}</div>
                    <div class="small text-muted">Total Clients</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center py-4">
                    <div class="fs-2 fw-bold text-success">RM {{ number_format($overview['total_revenue'], 2) }}</div>
                    <div class="small text-muted">Revenue Collected</div>
                    <div class="mt-2">
                        <span class="badge bg-danger" style="font-size:10px;">
                            RM {{ number_format($overview['pending_revenue'], 2) }} pending
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center py-4">
                    <div class="fs-2 fw-bold" style="color:#1B2B4B;">{{ $overview['total_invoices'] }}</div>
                    <div class="small text-muted">Total Invoices</div>
                    <div class="d-flex justify-content-center gap-2 mt-2">
                        <span class="badge bg-success" style="font-size:10px;">{{ $overview['paid_invoices'] }} paid</span>
                        <span class="badge bg-danger" style="font-size:10px;">{{ $overview['unpaid_invoices'] }} unpaid</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">

        {{-- ── 2. USER REPORT ── --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header border-0 py-3" style="background:#1B2B4B;">
                    <h6 class="text-white mb-0"><i class="bi bi-people me-2"></i>User Report</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center mb-4">
                        <div class="col-4">
                            <div class="fs-4 fw-bold" style="color:#1B2B4B;">{{ $userReport['total'] }}</div>
                            <div class="small text-muted">Total Clients</div>
                        </div>
                        <div class="col-4">
                            <div class="fs-4 fw-bold text-success">{{ $userReport['active'] }}</div>
                            <div class="small text-muted">Active</div>
                        </div>
                        <div class="col-4">
                            <div class="fs-4 fw-bold text-secondary">{{ $userReport['inactive'] }}</div>
                            <div class="small text-muted">Inactive</div>
                        </div>
                    </div>

                    <div class="small fw-semibold text-muted mb-2">New Clients (Last 6 Months)</div>
                    @if($userReport['per_month']->isEmpty())
                        <div class="text-muted small text-center py-3">No data available</div>
                    @else
                        @foreach($userReport['per_month'] as $month)
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div style="width:80px;" class="small text-muted">{{ $month['label'] }}</div>
                            <div class="flex-grow-1">
                                <div class="progress" style="height:16px;">
                                    @php
                                        $maxCount = $userReport['per_month']->max('count');
                                        $pct = $maxCount > 0 ? round(($month['count'] / $maxCount) * 100) : 0;
                                    @endphp
                                    <div class="progress-bar" style="width:{{ $pct }}%;background:#1B2B4B;">
                                    </div>
                                </div>
                            </div>
                            <div class="small fw-semibold" style="width:20px;">{{ $month['count'] }}</div>
                        </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        {{-- ── 3. RISK ANALYSIS ── --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header border-0 py-3" style="background:#1B2B4B;">
                    <h6 class="text-white mb-0">
                        <i class="bi bi-shield-exclamation me-2"></i>Risk Analysis
                        <span class="badge ms-2" style="background:#C4922A;font-size:10px;">Fuzzy Logic</span>
                    </h6>
                </div>
                <div class="card-body">
                    @if($totalRisk === 0)
                        <div class="text-muted small text-center py-4">
                            <i class="bi bi-shield-check fs-2 d-block mb-2"></i>
                            No risk data yet. Set deadlines to calculate risk.
                        </div>
                    @else
                        {{-- Risk distribution bars --}}
                        <div class="mb-4">
                            @foreach(['High' => 'danger', 'Medium' => 'warning', 'Low' => 'success'] as $level => $color)
                            @php
                                $count = $riskReport[$level];
                                $pct   = $totalRisk > 0 ? round(($count / $totalRisk) * 100) : 0;
                            @endphp
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <div style="width:60px;">
                                    <span class="badge bg-{{ $color }}">{{ $level }}</span>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="progress" style="height:20px;">
                                        <div class="progress-bar bg-{{ $color }}"
                                             style="width:{{ $pct }}%;">
                                            {{ $pct }}%
                                        </div>
                                    </div>
                                </div>
                                <div class="small fw-bold" style="width:30px;">{{ $count }}</div>
                            </div>
                            @endforeach
                        </div>

                        {{-- Top High Risk --}}
                        @if($highRiskRequests->isNotEmpty())
                        <div class="small fw-semibold text-muted mb-2">Top High Risk Requests</div>
                        @foreach($highRiskRequests as $deadline)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <div class="small fw-semibold">{{ $deadline->serviceRequest->client->name }}</div>
                                <div class="small text-muted">{{ $deadline->serviceRequest->service->service_name }}</div>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-danger">{{ number_format($deadline->risk_score, 1) }}</span>
                                <div class="small text-muted">{{ $deadline->days_remaining }} days left</div>
                            </div>
                        </div>
                        @endforeach
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- ── 4. SERVICE PERFORMANCE ── --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header border-0 py-3" style="background:#1B2B4B;">
                    <h6 class="text-white mb-0"><i class="bi bi-briefcase me-2"></i>Service Performance</h6>
                </div>
                <div class="card-body p-0">
                    @if($servicePerformance->isEmpty())
                        <div class="text-muted small text-center py-4">No service data yet.</div>
                    @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead style="background:#f8f9fa;">
                                <tr>
                                    <th class="px-4 py-3 small">Service</th>
                                    <th class="py-3 small text-center">Total</th>
                                    <th class="py-3 small text-center">Done</th>
                                    <th class="py-3 small">Completion Rate</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($servicePerformance as $svc)
                                <tr>
                                    <td class="px-4 py-3 small fw-semibold">{{ $svc->service_name }}</td>
                                    <td class="py-3 text-center small">{{ $svc->total }}</td>
                                    <td class="py-3 text-center small">{{ $svc->completed }}</td>
                                    <td class="py-3" style="min-width:120px;">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height:8px;">
                                                <div class="progress-bar bg-{{ $svc->completion_rate >= 70 ? 'success' : ($svc->completion_rate >= 40 ? 'warning' : 'danger') }}"
                                                     style="width:{{ $svc->completion_rate }}%"></div>
                                            </div>
                                            <small class="fw-semibold">{{ $svc->completion_rate }}%</small>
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
        </div>

        {{-- ── 5. REVENUE SUMMARY ── --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header border-0 py-3" style="background:#1B2B4B;">
                    <h6 class="text-white mb-0"><i class="bi bi-cash-stack me-2"></i>Revenue Summary (Last 6 Months)</h6>
                </div>
                <div class="card-body">
                    @if($revenuePerMonth->isEmpty())
                        <div class="text-muted small text-center py-4">No revenue data yet.</div>
                    @else
                        @php $maxRevenue = $revenuePerMonth->max('total'); @endphp
                        @foreach($revenuePerMonth as $rev)
                        @php $pct = $maxRevenue > 0 ? round(($rev['total'] / $maxRevenue) * 100) : 0; @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted">{{ $rev['label'] }}</span>
                                <span class="fw-semibold">RM {{ number_format($rev['total'], 2) }}</span>
                            </div>
                            <div class="progress" style="height:12px;">
                                <div class="progress-bar"
                                     style="width:{{ $pct }}%;background:#1B2B4B;"
                                     title="Total: RM {{ number_format($rev['total'], 2) }}">
                                </div>
                            </div>
                            <div class="d-flex gap-3 mt-1">
                                <small class="text-success"><i class="bi bi-check-circle"></i> RM {{ number_format($rev['paid'], 2) }} paid</small>
                                <small class="text-danger"><i class="bi bi-clock"></i> RM {{ number_format($rev['unpaid'], 2) }} unpaid</small>
                            </div>
                        </div>
                        @endforeach

                        <hr>
                        <div class="d-flex justify-content-between">
                            <span class="small text-muted">6-Month Total</span>
                            <span class="fw-bold" style="color:#1B2B4B;">
                                RM {{ number_format($revenuePerMonth->sum('total'), 2) }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
@endsection