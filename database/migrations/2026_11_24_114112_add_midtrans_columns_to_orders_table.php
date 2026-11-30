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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('snap_token')->nullable()->after('status');
            $table->string('payment_status')->default('pending')->after('snap_token');
            $table->string('payment_type')->nullable()->after('payment_status');
            $table->string('midtrans_transaction_id')->nullable()->after('payment_type');
            $table->text('payment_response')->nullable()->after('midtrans_transaction_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'snap_token',
                'payment_status',
                'payment_type',
                'midtrans_transaction_id',
                'payment_response',
            ]);
        });
    }
};
