<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Client;
use App\Mail\ClientCredentialsMail;
use Illuminate\Support\Facades\Mail;

class RegisterClientController extends Controller
{
    // Show client list
    public function index()
    {
        $clients = Client::where('admin_ID', Auth::guard('admin')->id())->orderBy('created_at', 'desc')->get();
        return view('admin.clients.ClientList', compact('clients'));
    }

    // Show register new client form
    public function create()
    {
        return view('admin.clients.RegisterNewClient');
    }

    // Store new client
    public function store(Request $request)
    {
        $request->validate([
            'client_name'           => 'required|string|max:100',
            'client_email'          => 'required|email|unique:clients,client_email',
            'client_contact_person' => 'required|string|max:100',
            'client_phone'          => 'required|string|max:20',
            'client_company_name'   => 'nullable|string|max:150',
            'client_register_num'   => 'nullable|string|max:50',
        ]);

        // Generate temporary password
        $tempPassword = Str::random(10);

        $client = Client::create([
            'admin_ID'              => Auth::guard('admin')->id(),
            'client_name'           => $request->client_name,
            'client_email'          => $request->client_email,
            'client_password'       => Hash::make($tempPassword),
            'client_contact_person' => $request->client_contact_person,
            'client_phone'          => $request->client_phone,
            'client_company_name'   => $request->client_company_name,
            'client_register_num'   => $request->client_register_num,
            'profile_complete'      => false,
            'is_active'             => true,
        ]);

        // TODO: Send email with credentials in Increment 1 completion
        try {
            Mail::to($client->client_email)->send(
                new ClientCredentialsMail($client->client_name, $client->client_email, $tempPassword)
            );
            $emailStatus = 'Login credentials have been sent to ' . $client->client_email;
        } catch (\Exception $e) {
            // Email failed but client still created
            $emailStatus = 'Client created but email could not be sent. Temporary password: ' . $tempPassword;
        }

        return redirect()->route('admin.clients.index')
                         ->with('success', 'Client account created successfully. Login credentials: Email: ' . $client->client_email . ' | Password: ' . $tempPassword);
    }

    // Deactivate client
    public function deactivate($id)
    {
        $client = Client::where('client_ID', $id)
                        ->where('admin_ID', Auth::guard('admin')->id())
                        ->firstOrFail();
        $client->update(['is_active' => false]);

        return redirect()->route('admin.clients.index')
                         ->with('success', 'Client account deactivated successfully.');
    }

    // Activate client
    public function activate($id)
    {
        $client = Client::where('client_ID', $id)
                        ->where('admin_ID', Auth::guard('admin')->id())
                        ->firstOrFail();
        $client->update(['is_active' => true]);

        return redirect()->route('admin.clients.index')
                         ->with('success', 'Client account activated successfully.');
    }

    // Show edit form
    public function edit($id)
    {
        $client = Client::where('client_ID', $id)
                        ->where('admin_ID', Auth::guard('admin')->id())
                        ->firstOrFail();
        return view('admin.clients.EditClient', compact('client'));
    }

    // Update client info
    public function updateClient(Request $request, $id)
    {
        $client = Client::where('client_ID', $id)
                        ->where('admin_ID', Auth::guard('admin')->id())
                        ->firstOrFail();

        $request->validate([
            'client_name'           => 'required|string|max:100',
            'client_contact_person' => 'required|string|max:100',
            'client_phone'          => 'required|string|max:20',
            'client_company_name'   => 'nullable|string|max:150',
            'client_register_num'   => 'nullable|string|max:50',
            'client_financial_year_end' => 'nullable|date',
        ]);

        $client->update([
            'client_name'               => $request->client_name,
            'client_contact_person'     => $request->client_contact_person,
            'client_phone'              => $request->client_phone,
            'client_company_name'       => $request->client_company_name,
            'client_register_num'       => $request->client_register_num,
            'client_financial_year_end' => $request->client_financial_year_end,
        ]);

        return redirect()->route('admin.clients.index')
                        ->with('success', 'Client information updated successfully.');
    }
}