<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductKeyFeaturesTable extends Migration
{
    public function up()
    {
        Schema::create('product_key_features', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('title');
            $table->string('value')->nullable(); // اضافه شد برای مقدار (مثل: مشکی، ۵۰۰۰ میلی‌آمپر)
            
            $table->unsignedInteger('order')->default(0)->index();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('product_key_features');
    }
}
