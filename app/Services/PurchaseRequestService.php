<?php

namespace App\Services;

use App\Models\PurchaseRequest;
use Illuminate\Support\Facades\DB;

class PurchaseRequestService
{

    public function create(array $data): PurchaseRequest
    {
        return DB::transaction(function () use ($data) {

            $purchaseRequest = PurchaseRequest::create([
                'request_no' => RequestNumberService::generate(),

                'user_id' => auth()->id(),

                'vendor_id' => $data['vendor_id'],

                'period' => $data['period'],

                'location' => $data['location'] ?? null,

                'description' => $data['description'] ?? null,

                'top' => $data['top'] ?? null,

                'amount' => $data['amount'] ?? null,

                'delivery_time' => $data['delivery_time'] ?? null,

                'delivery_place' => $data['delivery_place'] ?? null,

                'status' => 'draft',
            ]);

            ActivityLogService::log(
                action: 'purchase_request_created',
                model: $purchaseRequest,
                description: "Purchase Request {$purchaseRequest->request_no} created"
            );

            return $purchaseRequest;
        });
    }

    public function update(PurchaseRequest $pr, array $data): PurchaseRequest
    {
        $pr->update($data);
        return $pr;
    }

    public function delete(PurchaseRequest $pr): void
    {
        $pr->delete();
    }
}
