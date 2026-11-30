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
            $table->string('province')->nullable()->after('address');
            $table->unsignedInteger('province_id')->nullable()->after('province');
            $table->unsignedInteger('city_id')->nullable()->after('city');
            $table->string('courier')->nullable()->after('shipping_fee');
            $table->string('courier_service')->nullable()->after('courier');
            $table->unsignedInteger('weight')->nullable()->after('courier_service');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'province',
                'province_id',
                'city_id',
                'courier',
                'courier_service',
                'weight',
            ]);
        });
    }
};
