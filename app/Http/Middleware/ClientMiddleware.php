<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('client')->check()) {
            return redirect()->route('login')->withErrors(['email' => 'Please log in as client.']);
        }
 
        // Force intake form if profile not complete
        $client = Auth::guard('client')->user();
        if (!$client->profile_complete && $request->route()->getName() !== 'client.intake' && $request->route()->getName() !== 'client.intake.save' && $request->route()->getName() !== 'logout') {
            return redirect()->route('client.intake');
        }
        
        return $next($request);
    }
}
