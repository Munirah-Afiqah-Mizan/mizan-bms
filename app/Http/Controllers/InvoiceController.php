<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class InvoiceController extends Controller
{
    // ADMIN: list all invoices
    public function adminIndex()
    {
        $invoices = Invoice::with(['serviceRequest.client', 'serviceRequest.service'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.invoices.InvoiceList', compact('invoices'));
    }

    // ADMIN: show form to generate invoice (mark as completed)
    public function create($requestId)
    {
        $serviceRequest = ServiceRequest::with(['client', 'service', 'invoice'])
            ->findOrFail($requestId);

        // Already has invoice
        if ($serviceRequest->invoice) {
            return redirect()->route('admin.invoices.show', $serviceRequest->invoice->invoice_ID)
                ->with('error', 'Invoice already exists for this request.');
        }

        return view('admin.invoices.CreateInvoice', compact('serviceRequest'));
    }

    // ADMIN: generate invoice + mark service as completed
    public function store(Request $request, $requestId)
    {
        $request->validate([
            'base_amount'       => 'required|numeric|min:0',
            'addon_amount'      => 'nullable|numeric|min:0',
            'addon_description' => 'nullable|string|max:500',
            'due_date'          => 'required|date|after:today',
            'notes'             => 'nullable|string|max:500',
        ]);

        $serviceRequest = ServiceRequest::findOrFail($requestId);

        $baseAmount  = $request->base_amount;
        $addonAmount = $request->addon_amount ?? 0;
        $total       = $baseAmount + $addonAmount;

        $invoice = Invoice::create([
            'request_ID'        => $requestId,
            'invoice_number'    => Invoice::generateNumber(),
            'base_amount'       => $baseAmount,
            'addon_amount'      => $addonAmount,
            'total_amount'      => $total,
            'addon_description' => $request->addon_description,
            'status'            => 'Unpaid',
            'invoice_date'      => now()->toDateString(),
            'due_date'          => $request->due_date,
            'notes'             => $request->notes,
        ]);

        // Mark service request as Completed
        $serviceRequest->update(['status' => 'Completed']);

        return redirect()->route('admin.invoices.show', $invoice->invoice_ID)
            ->with('success', 'Invoice generated and service marked as completed.');
    }

    // ADMIN & CLIENT: view invoice
    public function show($invoiceId)
    {
        $invoice = Invoice::with(['serviceRequest.client', 'serviceRequest.service'])
            ->findOrFail($invoiceId);

        $isAdmin = Auth::guard('admin')->check();

        return view('admin.invoices.InvoiceDetail', compact('invoice', 'isAdmin'));
    }

    // ADMIN: mark invoice as paid
    public function markPaid($invoiceId)
    {
        $invoice = Invoice::findOrFail($invoiceId);
        $invoice->update(['status' => 'Paid']);

        return redirect()->route('admin.invoices.show', $invoiceId)
            ->with('success', 'Invoice marked as paid.');
    }

    // CLIENT: view their invoices
    public function clientIndex()
    {
        $clientId = Auth::guard('client')->id();

        $invoices = Invoice::with(['serviceRequest.service'])
            ->whereHas('serviceRequest', fn($q) => $q->where('client_ID', $clientId))
            ->orderBy('created_at', 'desc')
            ->get();

        return view('client.invoices.InvoiceList', compact('invoices'));
    }

    // CLIENT: view one invoice
    public function clientShow($invoiceId)
    {
        $clientId = Auth::guard('client')->id();

        $invoice = Invoice::with(['serviceRequest.client', 'serviceRequest.service'])
            ->whereHas('serviceRequest', fn($q) => $q->where('client_ID', $clientId))
            ->findOrFail($invoiceId);

        $isAdmin = false;

        return view('admin.invoices.InvoiceDetail', compact('invoice', 'isAdmin'));
    }

    // CLIENT: upload payment evidence
    public function uploadEvidence(Request $request, $invoiceId)
    {
        $request->validate([
            'payment_evidence' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120', // 5MB
        ]);

        $clientId = Auth::guard('client')->id();

        $invoice = Invoice::whereHas('serviceRequest', fn($q) => $q->where('client_ID', $clientId))
            ->findOrFail($invoiceId);

        if ($invoice->status === 'Paid') {
            return back()->with('error', 'Invoice already marked as paid.');
        }

        // Delete old evidence if exists
        if ($invoice->payment_evidence) {
            Storage::disk('local')->delete($invoice->payment_evidence);
        }

        $file     = $request->file('payment_evidence');
        $fileName = $file->getClientOriginalName();
        $path     = $file->store('payment_evidence/' . $clientId, 'local');

        $invoice->update([
            'payment_evidence'      => $path,
            'payment_evidence_name' => $fileName,
            'evidence_uploaded_at'  => now(),
        ]);

        return back()->with('success', 'Payment evidence uploaded successfully. We will verify and update your invoice status shortly.');
    }

    // ADMIN: download/view payment evidence
    public function downloadEvidence($invoiceId)
    {
        $invoice = Invoice::findOrFail($invoiceId);

        if (!$invoice->payment_evidence) {
            return back()->with('error', 'No payment evidence found.');
        }

        $fullPath = Storage::disk('local')->path($invoice->payment_evidence);
        return response()->download($fullPath, $invoice->payment_evidence_name);
    }
}