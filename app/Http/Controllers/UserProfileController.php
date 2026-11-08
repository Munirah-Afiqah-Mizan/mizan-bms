<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\Client;

class UserProfileController extends Controller
{
    // Show profile page
    public function index()
    {
        if (Auth::guard('admin')->check()) {
            $user = Auth::guard('admin')->user();
            return view('admin.profile.UserProfile', compact('user'));
        }

        $user = Auth::guard('client')->user();
        return view('client.profile.UserProfile', compact('user'));
    }

    // Update profile
    public function update(Request $request)
    {
        if (Auth::guard('admin')->check()) {
            $user = Auth::guard('admin')->user();

            $request->validate([
                'admin_name'  => 'required|string|max:100',
                'admin_email' => 'required|email|unique:admins,admin_email,' . $user->admin_ID . ',admin_ID',
            ]);

            $user->update([
                'admin_name'  => $request->admin_name,
                'admin_email' => $request->admin_email,
            ]);

            if ($request->filled('new_password')) {
                $request->validate([
                    'current_password' => 'required',
                    'new_password'     => 'required|min:8|confirmed',
                ]);

                if (!Hash::check($request->current_password, $user->admin_password)) {
                    return back()->withErrors(['current_password' => 'Current password is incorrect.']);
                }

                $user->update(['admin_password' => Hash::make($request->new_password)]);
            }

            return redirect()->route('admin.profile')->with('success', 'Profile updated successfully.');
        }

        // Client profile update
        $user = Auth::guard('client')->user();

        $request->validate([
            'client_name'    => 'required|string|max:100',
            'client_phone'   => 'required|string|max:20',
            'client_address' => 'required|string|max:255',
        ]);

        $user->update([
            'client_name'    => $request->client_name,
            'client_phone'   => $request->client_phone,
            'client_address' => $request->client_address,
        ]);

        if ($request->filled('new_password')) {
            $request->validate([
                'current_password' => 'required',
                'new_password'     => 'required|min:8|confirmed',
            ]);

            if (!Hash::check($request->current_password, $user->client_password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }

            $user->update(['client_password' => Hash::make($request->new_password)]);
        }

        return redirect()->route('client.profile')->with('success', 'Profile updated successfully.');
    }

    // Show intake form (first login)
    public function showIntake()
    {
        $client = Auth::guard('client')->user();
        if ($client->profile_complete) {
            return redirect()->route('client.dashboard');
        }
        return view('client.auth.IntakeForm', compact('client'));
    }

    // Save intake form
    public function saveIntake(Request $request)
    {
        $request->validate([
            'client_company_name'       => 'nullable|string|max:150',
            'client_register_num'       => 'nullable|string|max:50',
            'client_contact_person'     => 'required|string|max:100',
            'client_phone'              => 'required|string|max:20',
            'client_address'            => 'required|string|max:255',
            'client_financial_year_end' => 'nullable|date',
            'new_password'              => 'required|min:8|confirmed',
        ]);

        $client = Auth::guard('client')->user();

        $client->update([
            'client_company_name'       => $request->client_company_name,
            'client_register_num'       => $request->client_register_num,
            'client_contact_person'     => $request->client_contact_person,
            'client_phone'              => $request->client_phone,
            'client_address'            => $request->client_address,
            'client_financial_year_end' => $request->client_financial_year_end,
            'client_password'           => Hash::make($request->new_password),
            'profile_complete'          => true,
        ]);

        return redirect()->route('client.dashboard')->with('success', 'Profile completed successfully. Welcome to Mizan BMS!');
    }
}