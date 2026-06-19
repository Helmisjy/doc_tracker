<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

class POImportService
{
    public function import(UploadedFile $file, $user): void
    {
        // parse uploaded file, create PurchaseOrder records, attempt auto-match
    }
}
