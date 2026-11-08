<?php
namespace App\Http\Controllers;

use App\Models\ClientDocument;
use App\Models\ServiceDeadline;
use App\Models\ServiceRequest;
use App\Services\FuzzyLogicService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    // ADMIN: list all active requests with document status
    public function adminIndex() {
        $requests = ServiceRequest::with([
            'client', 'service.requiredDocuments', 'documents.requiredDocument', 'deadline',
        ])->whereIn('status', ['Active', 'Completed'])->orderBy('created_at', 'desc')->get();
        return view('admin.documents.DocumentList', compact('requests'));
    }

    // ADMIN: view/review documents for one request
    public function adminShow($requestId) {
        $serviceRequest = ServiceRequest::with([
            'client', 'service.requiredDocuments', 'documents.requiredDocument', 'deadline',
        ])->findOrFail($requestId);
        return view('admin.documents.DocumentDetail', compact('serviceRequest'));
    }

    // ADMIN: approve a document
    public function approveDocument(Request $request, $documentId) {
        $doc = ClientDocument::findOrFail($documentId);
        $doc->update([
            'status' => 'Approved', 
            'admin_remarks' => $request->input('admin_remarks'), 
            $this->recalculateRisk($doc->request_ID)
            ]);
        return redirect()->route('admin.documents.show', $doc->request_ID)->with('success', 'Document approved.');
    }

    // ADMIN: reject a document
    public function rejectDocument(Request $request, $documentId) {
        $request->validate(['admin_remarks' => 'required|string|max:500']);
        $doc = ClientDocument::findOrFail($documentId);
        $doc->update([
            'status' => 'Rejected', 
            'admin_remarks' => $request->input('admin_remarks'),
            $this->recalculateRisk($doc->request_ID)
            ]);
        return redirect()->route('admin.documents.show', $doc->request_ID)->with('success', 'Document rejected.');
    }

    // ADMIN: set/update deadline
    public function setDeadline(Request $request, $requestId) {
        $request->validate(['deadline_date' => 'required|date|after:today', 'notes' => 'nullable|string|max:500']);
        ServiceDeadline::updateOrCreate(
            ['request_ID' => $requestId],
            ['deadline_date' => $request->deadline_date, 
            'notes' => $request->notes, $this->recalculateRisk($requestId)]
        );
        return redirect()->route('admin.documents.show', $requestId)->with('success', 'Deadline set.');
    }

    // CLIENT: view upload checklist
    public function clientShow($requestId) {
        $clientId = Auth::guard('client')->id();
        $serviceRequest = ServiceRequest::with([
            'service.requiredDocuments', 'documents.requiredDocument', 'deadline',
        ])->where('request_ID', $requestId)->where('client_ID', $clientId)->firstOrFail();

        $uploadedMap = $serviceRequest->documents->sortByDesc('created_at')->keyBy('required_doc_ID');
        return view('client.documents.DocumentUpload', compact('serviceRequest', 'uploadedMap'));
    }

    // CLIENT: upload a file
    public function upload(Request $request, $requestId) {
        $request->validate([
            'required_doc_ID' => 'required|exists:service_required_documents,required_doc_ID',
            'document_file'   => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
        ]);
        $clientId = Auth::guard('client')->id();
        $serviceRequest = ServiceRequest::where('request_ID', $requestId)
            ->where('client_ID', $clientId)->firstOrFail();

        $existing = ClientDocument::where('request_ID', $requestId)
            ->where('required_doc_ID', $request->required_doc_ID)
            ->orderBy('created_at', 'desc')->first();

        if ($existing && in_array($existing->status, ['Pending', 'Approved'])) {
            return redirect()->route('client.documents.show', $requestId)
                ->with('error', 'Document is already ' . strtolower($existing->status) . '. Cannot re-upload.');
        }

        $file = $request->file('document_file');
        $path = $file->store("documents/{$clientId}/{$requestId}", 'local');

        ClientDocument::create([
            'request_ID'      => $requestId,
            'required_doc_ID' => $request->required_doc_ID,
            'file_name'       => $file->getClientOriginalName(),
            'file_path'       => $path,
            'file_type'       => $file->getClientMimeType(),
            'file_size'       => $file->getSize(),
            'status'          => 'Pending',
            'uploaded_at'     => now(),
        ]);
        return redirect()->route('client.documents.show', $requestId)
            ->with('success', 'Document uploaded. Waiting for admin review.');
    }

    // CLIENT: dashboard — list all active service requests
    public function clientIndex()
    {
        $clientId = Auth::guard('client')->id();

        $requests = ServiceRequest::with([
                'service.requiredDocuments',
                'documents',
                'deadline',
            ])
            ->where('client_ID', $clientId)
            ->where('status', 'Active')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('client.documents.DocumentDashboard', compact('requests'));
    }

    public function download($documentId)
    {
        $doc = ClientDocument::findOrFail($documentId);

        if (Auth::guard('client')->check()) {
            abort_unless($doc->serviceRequest->client_ID === Auth::guard('client')->id(), 403);
        } elseif (!Auth::guard('admin')->check()) {
            abort(403);
        }

        // Use Storage facade instead of manual path building
        if (!Storage::disk('local')->exists($doc->file_path)) {
            abort(404, 'File not found.');
        }

        $fullPath = Storage::disk('local')->path($doc->file_path);

        return response()->download($fullPath, $doc->file_name);
    }

    private function recalculateRisk(int $requestId): void
    {
        $serviceRequest = ServiceRequest::with([
            'service', 'documents', 'deadline'
        ])->find($requestId);

        if (!$serviceRequest || !$serviceRequest->deadline) return;

        $daysRemaining  = $serviceRequest->deadline->days_remaining;
        $completeness   = $serviceRequest->document_completeness;
        $complexity     = $serviceRequest->service->complexity;

        $fuzzy  = new FuzzyLogicService();
        $result = $fuzzy->calculate($daysRemaining, $completeness, $complexity);

        $serviceRequest->deadline->update([
            'risk_score'    => $result['score'],
            'risk_level'    => $result['level'],
            'calculated_at' => now(),
        ]);
    }
}