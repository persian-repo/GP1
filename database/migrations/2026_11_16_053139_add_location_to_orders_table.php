<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // مختصات نقشه — nullable چون ممکن است کاربر فقط آدرس متنی بدهد
            $table->decimal('shipping_latitude', 10, 7)
                ->nullable()
                ->after('shipping_country');

            $table->decimal('shipping_longitude', 10, 7)
                ->nullable()
                ->after('shipping_latitude');
        });

        // استان و شهر حالا از فرم حذف شدند — nullable باشند تا در آینده با reverse geocoding پر شوند
        Schema::table('orders', function (Blueprint $table) {
            $table->string('shipping_state')->nullable()->change();
            $table->string('shipping_city')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['shipping_latitude', 'shipping_longitude']);
        });
    }
};