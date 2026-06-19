<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UploadToken;
use Illuminate\Support\Str;
use App\Models\PurchaseRequest;
use App\Services\ActivityLogService;
use Illuminate\Support\Facades\Mail;
use App\Mail\PurchaseRequestMail;

class PurchaseRequestEmailController extends Controller
{

    public function send(Request $request,PurchaseRequest $purchaseRequest)
    {

//         dd(
//     $purchaseRequest->invoices()->count()
// );

        if (!$purchaseRequest->invoices()->exists()) {

            return back()->with(
                'error',
                'Invoice is required before sending email.'
            );
        }

        $token = UploadToken::firstOrCreate(
            [
                'purchase_request_id' => $purchaseRequest->id
            ],
            [
                'token' => Str::uuid(),
                'expired_at' => now()->addDays(30)
            ]
        );

        $uploadUrl = route(
            'po.upload.form',
            $token->token
        );

        $invoice = $purchaseRequest
            ->invoices()
            ->latest()
            ->first();

        Mail::to($request->email)->send(
            new PurchaseRequestMail(
                purchaseRequest: $purchaseRequest,
                uploadUrl: $uploadUrl,
                invoice: $invoice
            )
        );

        $purchaseRequest->update([
            'status' => 'waiting_po',
            'email_sent_at' => now(),
        ]);

        ActivityLogService::log(
            action: 'po_request_sent',
            model: $purchaseRequest,
            description: 'PO Request sent to Purchasing'
        );

        // if ($purchaseRequest->invoices()->count() === 0) {

        //     return back()->with(
        //         'error',
        //         'Please upload invoice first.'
        //     );
        // }

        

        return back()->with(
            'success',
            'Email sent successfully.'
        );
    }

    public function generate(PurchaseRequest $purchaseRequest)
    {
        $token = UploadToken::firstOrCreate(
            [
                'purchase_request_id' => $purchaseRequest->id
            ],
            [
                'token' => Str::uuid(),
                'expired_at' => now()->addDays(30)
            ]
        );

        $purchaseRequest->update([
            'status' => 'waiting_po'
        ]);

        ActivityLogService::log(
            action: 'po_request_sent',
            model: $purchaseRequest,
            description: 'PO request sent to purchasing'
        );

        return redirect()
            ->route(
                'purchase-requests.email-preview',
                $purchaseRequest
            );
    }

    public function preview(PurchaseRequest $purchaseRequest)
    {
        $token = $purchaseRequest
            ->uploadToken;

        $uploadUrl =
            route(
                'po.upload.form',
                $token->token
            );

        return view(
            'purchase_requests.email_preview',
            compact(
                'purchaseRequest',
                'uploadUrl'
            )
        );
    }
}
