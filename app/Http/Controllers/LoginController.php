<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\Client;

class LoginController extends Controller
{
    // Show login page
    public function showLogin()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        if (Auth::guard('client')->check()) {
            return redirect()->route('client.dashboard');
        }
        return view('auth.login');
    }

    // Handle login
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
            'role'     => 'required|in:admin,client',
        ]);

        if ($request->role === 'admin') {
            $admin = Admin::where('admin_email', $request->email)
                          ->where('is_active', true)
                          ->first();

            if ($admin && Hash::check($request->password, $admin->admin_password)) {
                Auth::guard('admin')->login($admin);
                return redirect()->route('admin.dashboard');
            }

            return back()->withErrors(['email' => 'Invalid email or password.'])->withInput();
        }

        if ($request->role === 'client') {
            $client = Client::where('client_email', $request->email)
                            ->where('is_active', true)
                            ->first();

            if ($client && Hash::check($request->password, $client->client_password)) {
                Auth::guard('client')->login($client);

                // Check if profile is complete
                if (!$client->profile_complete) {
                    return redirect()->route('client.intake');
                }

                return redirect()->route('client.dashboard');
            }

            return back()->withErrors(['email' => 'Invalid email or password.'])->withInput();
        }
    }

    // Handle logout
    public function logout(Request $request)
    {
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        } elseif (Auth::guard('client')->check()) {
            Auth::guard('client')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}