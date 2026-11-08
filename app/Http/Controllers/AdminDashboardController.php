<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Client;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $admin = Auth::guard('admin')->user();
        $totalClients = Client::where('admin_ID', $admin->admin_ID)->count();

        // These will be populated in later increments
        $highRiskCount  = 0;
        $mediumRiskCount = 0;
        $pendingInvoices = 0;

        return view('admin.dashboard', compact(
            'totalClients',
            'highRiskCount',
            'mediumRiskCount',
            'pendingInvoices'
        ));
    }
}