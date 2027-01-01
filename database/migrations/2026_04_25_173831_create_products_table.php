<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('slug')->unique();

            // ✅ کد داخلی انبار (SKU)
            $table->string('sku')->unique();

            $table->string('thumbnail')->nullable();

            // ✅ قیمت فروش (بدون اعشار)
            $table->unsignedBigInteger('price')->default(0);

            // ✅ بهای تمام شده برای محاسبه سود
            $table->unsignedBigInteger('cost')->default(0);

            // ✅ موجودی انبار (منفی نمی‌شود)
            $table->unsignedInteger('stock')->default(0);

            // ✅ وضعیت فعال/غیرفعال
            $table->boolean('is_active')->default(true);

            $table->longText('description')->nullable();

            // ✅ ارتباط با دسته‌بندی
            $table->foreignId('category_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->timestamps();

            // ✅ ایندکس‌های بهینه برای کوئری‌های پرتکرار
            $table->index(['is_active', 'stock']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
}
