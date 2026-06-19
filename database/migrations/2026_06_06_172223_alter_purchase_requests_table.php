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
        Schema::table('purchase_requests', function (Blueprint $table) {

            $table->string('request_no')
                ->unique()
                ->nullable()
                ->after('id');

            $table->string('location')
                ->nullable()
                ->after('period');

            $table->string('top')
                ->nullable()
                ->after('location');

            $table->string('delivery_time')
                ->nullable()
                ->after('top');

            $table->string('delivery_place')
                ->nullable()
                ->after('delivery_time');

            $table->timestamp('email_sent_at')
                ->nullable()
                ->after('requested_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_requests', function (Blueprint $table) {

            $table->dropColumn([
                'request_no',
                'location',
                'top',
                'delivery_time',
                'delivery_place',
                'email_sent_at',
            ]);
        });
    }
};
