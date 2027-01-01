<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'shipping_type')) {
                $table->string('shipping_type', 32)->nullable()->after('shipping_cost');
            }
            if (!Schema::hasColumn('orders', 'shipping_distance_km')) {
                $table->decimal('shipping_distance_km', 8, 2)->nullable()->after('shipping_type');
            }
            if (!Schema::hasColumn('orders', 'shipping_latitude')) {
                $table->decimal('shipping_latitude', 10, 7)->nullable()->after('shipping_distance_km');
            }
            if (!Schema::hasColumn('orders', 'shipping_longitude')) {
                $table->decimal('shipping_longitude', 10, 7)->nullable()->after('shipping_latitude');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            foreach (['shipping_type', 'shipping_distance_km', 'shipping_latitude', 'shipping_longitude'] as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};