<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadPORequest;
use App\Models\PurchaseOrder;
use App\Models\UploadToken;
use App\Services\ActivityLogService;
use App\Services\POImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\PurchaseRequestCompletedMail;

class POUploadController extends Controller
{
    protected POImportService $importService;

    public function __construct(POImportService $importService)
    {
        $this->importService = $importService;
    }

    public function index()
    {
        return view('po_upload.index');
    }

    public function show(string $token)
    {
        $uploadToken = UploadToken::where(
            'token',
            $token
        )->firstOrFail();

        if ($uploadToken->used_at) {
            return view('public.upload-po-used');
        }

        return view(
            'public.upload-po',
            compact('uploadToken')
        );
    }

    public function store(Request $request, string $token)
    {
        $request->validate([
            'po_number' => 'required|string|max:255',
            'po_file' => 'required|file|mimes:pdf'
        ]);

        $uploadToken = UploadToken::where(
            'token',
            $token
        )->firstOrFail();

        $path = $request
            ->file('po_file')
            ->store(
                'purchase-orders',
                'public'
            );

        $purchaseRequest = $uploadToken->purchaseRequest;

        PurchaseOrder::create([
            'purchase_request_id' => $uploadToken->purchase_request_id,
            'po_number' => $request->po_number,
            'file_path' => $path,
            'vendor_id' => $purchaseRequest->vendor_id,
            'uploaded_at' => now(),
        ]);

        $purchaseRequest->update([
            'status' => 'completed'
        ]);

        $uploadToken->update([
            'used_at' => now(),
            'status' => 'po_uploaded'
        ]);

        // send email when PO uploaded
        Mail::to(
            $purchaseRequest->user->email
        )->send(
            new PurchaseRequestCompletedMail(
                $purchaseRequest
            )
        );

        ActivityLogService::log(
            action: 'po_uploaded',
            model: $uploadToken->purchaseRequest,
            description: "PO {$request->po_number} uploaded"
        );

        return redirect()
            ->route(
                'po.upload.form',
                $token
            )
            ->with(
                'success',
                'Purchase Order uploaded successfully.'
            );
    }

    
    // public function store(UploadPORequest $request)
    // {
    //     $file = $request->file('file');
    //     $this->importService->import($file, auth()->user());
    //     return redirect()->route('po-upload.index')->with('status', 'Upload queued');
    // }
}
