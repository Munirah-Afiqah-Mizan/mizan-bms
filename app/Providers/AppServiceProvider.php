<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\ServiceRequest;
use App\Models\ClientDocument;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
       View::composer('layouts.app', function ($view) {
            $pendingRequestCount = 0;
            $pendingDocumentCount = 0;
            if (Auth::guard('admin')->check()) {
                $pendingRequestCount = ServiceRequest::where('status', 'Pending')->count();
                $pendingDocumentCount = ClientDocument::where('status', 'Pending')->count();
            }
            $view->with('pendingRequestCount', $pendingRequestCount);
            $view->with('pendingDocumentCount', $pendingDocumentCount);
        });
    }
}
