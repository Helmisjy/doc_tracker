<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\PurchaseRequest;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function store(Request $request,PurchaseRequest $purchaseRequest)
    {

        $request->validate([
            'file_path' => 'required|file|mimes:pdf',
        ]);

        $path = $request
            ->file('file_path')
            ->store('invoices', 'public');

        Invoice::create([
            'purchase_request_id' => $purchaseRequest->id,
            'original_filename' => $request->file('file_path')->getClientOriginalName(),
            'file_path' => $path,
            'uploaded_by' => auth()->id(),
        ]);

        ActivityLogService::log(
            action: 'invoice_uploaded',
            model: $purchaseRequest,
            description: "Invoice uploaded"
        );

        return back()
            ->with(
                'success',
                'Invoice uploaded successfully.'
            );
    }

    // mothode debug file upload
    // public function store(
    //     Request $request,
    //     PurchaseRequest $purchaseRequest
    // )
    // {
    //     $request->validate([
    //         'attachment' => 'required|file|mimes:pdf',
    //     ]);

    //     $path = $request
    //         ->file('attachment')
    //         ->store('invoices', 'public');

    //     dd([
    //         'stored' => true,
    //         'path' => $path,
    //     ]);
    // }
}
