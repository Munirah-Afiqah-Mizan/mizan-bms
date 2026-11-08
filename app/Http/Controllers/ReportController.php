<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\ServiceRequest;
use App\Models\ServiceDeadline;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // ADMIN: full report
    public function adminReport()
    {
        // ── 1. OVERVIEW ──────────────────────────────────────────
        $overview = [
            'total_requests'    => ServiceRequest::count(),
            'active_requests'   => ServiceRequest::where('status', 'Active')->count(),
            'completed_requests'=> ServiceRequest::where('status', 'Completed')->count(),
            'pending_requests'  => ServiceRequest::where('status', 'Pending')->count(),
            'total_clients'     => Client::count(),
            'total_invoices'    => Invoice::count(),
            'paid_invoices'     => Invoice::where('status', 'Paid')->count(),
            'unpaid_invoices'   => Invoice::where('status', 'Unpaid')->count(),
            'total_revenue'     => Invoice::where('status', 'Paid')->sum('total_amount'),
            'pending_revenue'   => Invoice::where('status', 'Unpaid')->sum('total_amount'),
        ];

        // ── 2. USER REPORT ───────────────────────────────────────
        $totalClients = Client::count();

        // New clients per month (last 6 months)
        $clientsPerMonth = Client::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->map(function($item) {
                return [
                    'label' => date('M Y', mktime(0, 0, 0, $item->month, 1, $item->year)),
                    'count' => $item->count,
                ];
            });

        // Clients with active requests
        $activeClients = Client::whereHas('serviceRequests', fn($q) =>
            $q->whereIn('status', ['Active', 'Pending'])
        )->count();

        $userReport = [
            'total'          => $totalClients,
            'active'         => $activeClients,
            'inactive'       => $totalClients - $activeClients,
            'per_month'      => $clientsPerMonth,
        ];

        // ── 3. RISK ANALYSIS (Fuzzy Logic) ───────────────────────
        $riskData = ServiceDeadline::whereNotNull('risk_level')
            ->select('risk_level', DB::raw('COUNT(*) as count'))
            ->groupBy('risk_level')
            ->pluck('count', 'risk_level')
            ->toArray();

        $riskReport = [
            'High'   => $riskData['High']   ?? 0,
            'Medium' => $riskData['Medium'] ?? 0,
            'Low'    => $riskData['Low']    ?? 0,
        ];

        $totalRisk = array_sum($riskReport);

        // Top high-risk requests
        $highRiskRequests = ServiceDeadline::with(['serviceRequest.client', 'serviceRequest.service'])
            ->where('risk_level', 'High')
            ->orderBy('risk_score', 'desc')
            ->take(5)
            ->get();

        // ── 4. SERVICE PERFORMANCE ───────────────────────────────
        $servicePerformance = DB::table('service_requests')
            ->join('services', 'service_requests.service_ID', '=', 'services.service_ID')
            ->select(
                'services.service_name',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN service_requests.status = "Completed" THEN 1 ELSE 0 END) as completed'),
                DB::raw('SUM(CASE WHEN service_requests.status = "Active" THEN 1 ELSE 0 END) as active'),
                DB::raw('SUM(CASE WHEN service_requests.status = "Pending" THEN 1 ELSE 0 END) as pending')
            )
            ->groupBy('services.service_ID', 'services.service_name')
            ->orderBy('total', 'desc')
            ->get()
            ->map(function($item) {
                $item->completion_rate = $item->total > 0
                    ? round(($item->completed / $item->total) * 100)
                    : 0;
                return $item;
            });

        // ── 5. REVENUE SUMMARY ───────────────────────────────────
        $revenuePerMonth = Invoice::select(
                DB::raw('MONTH(invoice_date) as month'),
                DB::raw('YEAR(invoice_date) as year'),
                DB::raw('SUM(total_amount) as total'),
                DB::raw('SUM(CASE WHEN status = "Paid" THEN total_amount ELSE 0 END) as paid'),
                DB::raw('SUM(CASE WHEN status = "Unpaid" THEN total_amount ELSE 0 END) as unpaid')
            )
            ->where('invoice_date', '>=', now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->map(function($item) {
                return [
                    'label'  => date('M Y', mktime(0, 0, 0, $item->month, 1, $item->year)),
                    'total'  => $item->total,
                    'paid'   => $item->paid,
                    'unpaid' => $item->unpaid,
                ];
            });

        return view('admin.reports.AdminReport', compact(
            'overview',
            'userReport',
            'riskReport',
            'totalRisk',
            'highRiskRequests',
            'servicePerformance',
            'revenuePerMonth'
        ));
    }

    // CLIENT: my account summary
    public function clientReport()
    {
        $clientId = Auth::guard('client')->id();

        $requests = ServiceRequest::with(['service', 'documents', 'deadline', 'invoice'])
            ->where('client_ID', $clientId)
            ->orderBy('created_at', 'desc')
            ->get();

        $summary = [
            'total'     => $requests->count(),
            'active'    => $requests->where('status', 'Active')->count(),
            'completed' => $requests->where('status', 'Completed')->count(),
            'pending'   => $requests->where('status', 'Pending')->count(),
        ];

        $invoices = $requests->pluck('invoice')->filter();

        $invoiceSummary = [
            'total'           => $invoices->count(),
            'paid'            => $invoices->where('status', 'Paid')->count(),
            'unpaid'          => $invoices->where('status', 'Unpaid')->count(),
            'total_paid'      => $invoices->where('status', 'Paid')->sum('total_amount'),
            'total_pending'   => $invoices->where('status', 'Unpaid')->sum('total_amount'),
        ];

        return view('client.reports.ClientReport', compact(
            'requests',
            'summary',
            'invoiceSummary'
        ));
    }
}