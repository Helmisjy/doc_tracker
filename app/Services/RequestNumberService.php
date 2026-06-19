<?php

namespace App\Services;

use App\Models\PurchaseRequest;

class RequestNumberService
{
    public static function generate(): string
    {
        $prefix = 'PR-' . now()->format('Ym');

        $last = PurchaseRequest::where(
            'request_no',
            'like',
            $prefix . '%'
        )
        ->latest('id')
        ->first();

        $next = $last
            ? ((int) substr($last->request_no, -4)) + 1
            : 1;

        return $prefix . '-' . str_pad(
            $next,
            4,
            '0',
            STR_PAD_LEFT
        );
    }
}