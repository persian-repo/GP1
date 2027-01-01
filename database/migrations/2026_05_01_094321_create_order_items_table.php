<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('product_id')
                ->constrained()
                ->restrictOnDelete()
                ->index();

            $table->string('product_title');
            $table->string('product_sku')->nullable();

            $table->unsignedInteger('quantity');

            $table->unsignedBigInteger('unit_price');

            $table->unsignedBigInteger('cost_price')->default(0);

            $table->tinyInteger('discount_percentage')->default(0);
            $table->unsignedBigInteger('discount_amount')->default(0);

            $table->unsignedBigInteger('total_price');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
