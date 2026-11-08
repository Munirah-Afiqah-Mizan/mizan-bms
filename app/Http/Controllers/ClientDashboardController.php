<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class ClientDashboardController extends Controller
{
    public function index()
    {
        $client = Auth::guard('client')->user();

        // These will be populated in later increments
        $activeServices  = 0;
        $pendingInvoices = 0;
        $upcomingDeadlines = collect();

        return view('client.dashboard', compact(
            'client',
            'activeServices',
            'pendingInvoices',
            'upcomingDeadlines'
        ));
    }
}