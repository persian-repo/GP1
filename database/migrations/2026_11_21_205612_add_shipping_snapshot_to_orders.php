<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            //$table->unsignedBigInteger('shipping_cost')->default(0)->after('subtotal');
            $table->decimal('shipping_distance_km', 8, 2)->nullable()->after('shipping_cost');
            $table->enum('shipping_type', ['intra_city', 'inter_city', 'fallback'])
                ->default('fallback')
                ->after('shipping_distance_km');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['shipping_cost', 'shipping_distance_km', 'shipping_type']);
        });
    }
};