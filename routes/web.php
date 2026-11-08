<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterClientController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ClientDashboardController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ReportController;

// ── Public routes ──────────────────────────────────────────────
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ── Admin routes ───────────────────────────────────────────────
Route::middleware(['auth.admin', 'no.cache'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [UserProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update', [UserProfileController::class, 'update'])->name('profile.update');

    Route::get('/clients', [RegisterClientController::class, 'index'])->name('clients.index');
    Route::get('/clients/create', [RegisterClientController::class, 'create'])->name('clients.create');
    Route::post('/clients/store', [RegisterClientController::class, 'store'])->name('clients.store');
    Route::post('/clients/{id}/deactivate', [RegisterClientController::class, 'deactivate'])->name('clients.deactivate');
    Route::post('/clients/{id}/activate', [RegisterClientController::class, 'activate'])->name('clients.activate');
    Route::get('/clients/{id}/edit', [RegisterClientController::class, 'edit'])->name('clients.edit');
    Route::put('/clients/{id}', [RegisterClientController::class, 'updateClient'])->name('clients.update');

    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
    Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
    Route::get('/services/{id}/edit', [ServiceController::class, 'edit'])->name('services.edit');
    Route::put('/services/{id}', [ServiceController::class, 'update'])->name('services.update');
    Route::patch('/services/{id}/toggle', [ServiceController::class, 'toggleActive'])->name('services.toggle');

    Route::get('/service-requests', [ServiceController::class, 'requests'])->name('services.requests');
    Route::patch('/service-requests/{id}/approve', [ServiceController::class, 'approveRequest'])->name('services.approve');
    Route::patch('/service-requests/{id}/reject', [ServiceController::class, 'rejectRequest'])->name('services.reject');

    Route::get('/documents', [DocumentController::class, 'adminIndex'])->name('documents.index');
    Route::get('/documents/{requestId}', [DocumentController::class, 'adminShow'])->name('documents.show');
    Route::patch('/documents/{documentId}/approve', [DocumentController::class, 'approveDocument'])->name('documents.approve');
    Route::patch('/documents/{documentId}/reject', [DocumentController::class, 'rejectDocument'])->name('documents.reject');
    Route::post('/documents/{requestId}/deadline', [DocumentController::class, 'setDeadline'])->name('documents.deadline');
    Route::get('/documents/download/{documentId}', [DocumentController::class, 'download'])->name('documents.download');

    Route::get('/invoices', [InvoiceController::class, 'adminIndex'])->name('invoices.index');
    Route::get('/invoices/create/{requestId}', [InvoiceController::class, 'create'])->name('invoices.create');
    Route::post('/invoices/{requestId}', [InvoiceController::class, 'store'])->name('invoices.store');
    Route::get('/invoices/{invoiceId}', [InvoiceController::class, 'show'])->name('invoices.show');
    Route::patch('/invoices/{invoiceId}/paid', [InvoiceController::class, 'markPaid'])->name('invoices.paid');
    Route::get('/invoices/{invoiceId}/evidence', [InvoiceController::class, 'downloadEvidence'])->name('invoices.evidence.download');

    Route::get('/reports', [ReportController::class, 'adminReport'])->name('reports.index');

});

// ── Client routes ──────────────────────────────────────────────
Route::middleware(['auth.client', 'no.cache'])->prefix('client')->name('client.')->group(function () {

    Route::get('/intake', [UserProfileController::class, 'showIntake'])->name('intake');
    Route::post('/intake/save', [UserProfileController::class, 'saveIntake'])->name('intake.save');

    Route::get('/dashboard', [ClientDashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [UserProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update', [UserProfileController::class, 'update'])->name('profile.update');

    Route::get('/services', [ServiceController::class, 'catalogue'])->name('services.catalogue');
    Route::post('/services/request', [ServiceController::class, 'requestService'])->name('services.request');
    Route::get('/services/my', [ServiceController::class, 'myServices'])->name('services.my');

    Route::get('/documents/{requestId}', [DocumentController::class, 'clientShow'])->name('documents.show');
    Route::post('/documents/{requestId}/upload', [DocumentController::class, 'upload'])->name('documents.upload');

    Route::get('/documents', [DocumentController::class, 'clientIndex'])->name('documents.index');

    Route::get('/invoices', [InvoiceController::class, 'clientIndex'])->name('invoices.index');
    Route::get('/invoices/{invoiceId}', [InvoiceController::class, 'clientShow'])->name('invoices.show');
    Route::post('/invoices/{invoiceId}/evidence', [InvoiceController::class, 'uploadEvidence'])->name('invoices.evidence');

    Route::get('/reports', [ReportController::class, 'clientReport'])->name('reports.index');
});