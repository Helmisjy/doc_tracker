<?php

namespace App\Services;

use App\Models\PurchaseOrder;

class PurchaseOrderService
{
    public function create(array $data): PurchaseOrder
    {
        return PurchaseOrder::create($data);
    }

    public function linkToRequest(PurchaseOrder $po, $purchaseRequestId): PurchaseOrder
    {
        $po->purchase_request_id = $purchaseRequestId;
        $po->save();
        return $po;
    }
}
