<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {

            $table->dropForeign(['vendor_id']);
            $table->dropForeign(['purchase_order_id']);

            $table->dropColumn([
                'vendor_id',
                'purchase_order_id',
                'invoice_number',
                'amount',
                'invoice_date',
                'matched_by',
                'matched_at'
            ]);

            $table->string('original_filename')->after('purchase_request_id');
            $table->unsignedBigInteger('uploaded_by')->nullable()->after('file_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
