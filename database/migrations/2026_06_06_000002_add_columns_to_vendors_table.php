<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->string('vendor_code')->unique()->nullable()->after('name');
            $table->string('slug')->nullable()->after('vendor_code');
            $table->string('website')->nullable()->after('phone');
            $table->unsignedBigInteger('payment_term_id')->nullable()->after('website');
            $table->boolean('is_recurring')->default(false)->after('payment_term_id');
            $table->enum('status', ['Registered', 'Draft'])->default('Draft')->after('is_recurring');
        });
    }

    public function down()
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn(['vendor_code', 'slug', 'website', 'payment_term_id', 'is_recurring', 'status']);
        });
    }
};
