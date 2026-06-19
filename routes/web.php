<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PurchaseRequestController;
use App\Http\Controllers\PurchaseRequestEmailController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard route
    Route::get('/dashboard',[DashboardController::class, 'index'])->name('dashboard');

    // PO Tracker resource routes
    Route::resource('vendors', App\Http\Controllers\VendorController::class);
    Route::resource('purchase-requests', App\Http\Controllers\PurchaseRequestController::class);
    Route::resource('purchase-orders', App\Http\Controllers\PurchaseOrderController::class);

    Route::get('po-upload', [App\Http\Controllers\POUploadController::class, 'index'])->name('po-upload.index');
    Route::post('po-upload', [App\Http\Controllers\POUploadController::class, 'store'])->name('po-upload.store');

    // Invoice upload route
    Route::post('purchase-requests/{purchaseRequest}/invoices', [App\Http\Controllers\InvoiceController::class, 'store'])->name('invoices.store');

    // generate email route
    Route::post('/purchase-requests/{purchaseRequest}/generate-email',[PurchaseRequestEmailController::class, 'generate'])->name('purchase-requests.generate-email');

    // Preview email route
    Route::get('/purchase-requests/{purchaseRequest}/email-preview',[PurchaseRequestEmailController::class, 'preview'])->name('purchase-requests.email-preview');

    // PO upload form route
    Route::get('/upload-po/{token}', [App\Http\Controllers\POUploadController::class, 'show'])->name('po.upload.form');
    Route::post('/upload-po/{token}', [App\Http\Controllers\POUploadController::class, 'store'])->name('po.upload.submit');

    Route::post('/purchase-requests/{purchaseRequest}/send-email', [PurchaseRequestEmailController::class,'send'])->name('purchase-requests.send-email');

    // smtp connection test route
    Route::get('/test-email', function () {

    Mail::raw(
            'SMTP Working',
            function ($message) {
                $message->to('helmisanjaya868@gmail.com')
                    ->subject('SMTP Test');
            }
        );

        return 'Email Sent';
    });

    Route::resource('reports', App\Http\Controllers\ReportController::class)->only(['index']);
    Route::resource('activity-logs', App\Http\Controllers\ActivityLogController::class)->only(['index','show']);

    // Tom-Select route for vendors
    Route::get('/ajax/vendors/search', [VendorController::class, 'search'])->name('vendors.search');

    // Ajax Route Modal Document
    Route::get('/purchase-requests/{purchaseRequest}/documents', [PurchaseRequestController::class, 'documents']);});

require __DIR__.'/settings.php';
