<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    // ── ADMIN ──────────────────────────────────────────────

    public function index()
    {
        $services = Service::with('requiredDocuments')->orderBy('created_at', 'desc')->get();
        return view('admin.services.ServiceList', compact('services'));
    }

    public function create()
    {
        return view('admin.services.AddNewService');
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_name'        => 'required|string|max:100',
            'service_description' => 'nullable|string',
            'billing_cycle'       => 'required|in:One-time,Monthly,Quarterly,Annual',
            'document_names'      => 'nullable|array',
            'document_names.*'    => 'string|max:150',
        ]);

        $service = Service::create([
            'admin_ID'            => Auth::guard('admin')->id(),
            'service_name'        => $request->service_name,
            'service_description' => $request->service_description,
            'involves_ssm'        => $request->boolean('involves_ssm'),
            'involves_lhdn'       => $request->boolean('involves_lhdn'),
            'involves_epf'        => $request->boolean('involves_epf'),
            'involves_socso'      => $request->boolean('involves_socso'),
            'involves_hrdcorp'    => $request->boolean('involves_hrdcorp'),
            'involves_sst'        => $request->boolean('involves_sst'),
            'billing_cycle'       => $request->billing_cycle,
            'base_price'          => $request->base_price,
            'is_active'           => true,
        ]);

        if ($request->filled('document_names')) {
            foreach ($request->document_names as $i => $docName) {
                if (trim($docName) === '') continue;
                $service->requiredDocuments()->create([
                    'document_name'        => $docName,
                    'document_description' => $request->document_descriptions[$i] ?? null,
                    'is_mandatory'         => isset($request->is_mandatory[$i]),
                ]);
            }
        }

        return redirect()->route('admin.services.index')->with('success', 'Service added successfully.');
    }

    public function edit($id)
    {
        $service = Service::with('requiredDocuments')->findOrFail($id);
        return view('admin.services.EditService', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $request->validate([
            'service_name'        => 'required|string|max:100',
            'service_description' => 'nullable|string',
            'billing_cycle'       => 'required|in:One-time,Monthly,Quarterly,Annual',
        ]);

        $service->update([
            'service_name'        => $request->service_name,
            'service_description' => $request->service_description,
            'involves_ssm'        => $request->boolean('involves_ssm'),
            'involves_lhdn'       => $request->boolean('involves_lhdn'),
            'involves_epf'        => $request->boolean('involves_epf'),
            'involves_socso'      => $request->boolean('involves_socso'),
            'involves_hrdcorp'    => $request->boolean('involves_hrdcorp'),
            'involves_sst'        => $request->boolean('involves_sst'),
            'billing_cycle'       => $request->billing_cycle,
            'base_price'          => $request->base_price,
        ]);

        $service->requiredDocuments()->delete();
        if ($request->filled('document_names')) {
            foreach ($request->document_names as $i => $docName) {
                if (trim($docName) === '') continue;
                $service->requiredDocuments()->create([
                    'document_name'        => $docName,
                    'document_description' => $request->document_descriptions[$i] ?? null,
                    'is_mandatory'         => isset($request->is_mandatory[$i]),
                ]);
            }
        }

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }

    public function toggleActive($id)
    {
        $service = Service::findOrFail($id);
        $service->update(['is_active' => !$service->is_active]);
        $status = $service->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "Service {$status} successfully.");
    }

    public function requests()
    {
        $requests = ServiceRequest::with(['client', 'service'])->orderBy('created_at', 'desc')->get();
        return view('admin.services.ServiceRequests', compact('requests'));
    }

    public function approveRequest($id)
    {
        $req = ServiceRequest::findOrFail($id);
        $req->update(['status' => 'Active']);
        return back()->with('success', 'Service request approved.');
    }

    public function rejectRequest($id)
    {
        $req = ServiceRequest::findOrFail($id);
        $req->update(['status' => 'Cancelled']);
        return back()->with('success', 'Service request rejected.');
    }

    // ── CLIENT ─────────────────────────────────────────────

    public function catalogue()
    {
        $services = Service::where('is_active', true)->with('requiredDocuments')->get();
    
        $clientId = Auth::guard('client')->id();
        $myRequestedIds = ServiceRequest::where('client_ID', $clientId)
            ->whereIn('status', ['Pending', 'Active'])
            ->pluck('service_ID')
            ->toArray();

        return view('client.services.ServiceCatalogue', compact('services', 'myRequestedIds'));
    }

    public function requestService(Request $request)
    {
        $request->validate([
            'service_ID' => 'required|exists:services,service_ID',
            'notes'      => 'nullable|string',
        ]);

        $clientId = Auth::guard('client')->id();

        $existing = ServiceRequest::where('client_ID', $clientId)
            ->where('service_ID', $request->service_ID)
            ->whereIn('status', ['Pending', 'Active'])
            ->first();

        if ($existing) {
            return back()->with('error', 'You already have an active or pending request for this service.');
        }

        ServiceRequest::create([
            'client_ID'    => $clientId,
            'service_ID'   => $request->service_ID,
            'status'       => 'Pending',
            'request_date' => now()->toDateString(),
            'notes'        => $request->notes,
        ]);

        return back()->with('success', 'Service request submitted. The admin will review and approve it shortly.');
    }

    public function myServices()
    {
        $clientId = Auth::guard('client')->id();
        $requests = ServiceRequest::with('service')
            ->where('client_ID', $clientId)
            ->orderBy('created_at', 'desc')
            ->get();
        return view('client.services.MyServices', compact('requests'));
    }
}