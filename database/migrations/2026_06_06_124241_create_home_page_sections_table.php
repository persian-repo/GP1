<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_page_sections', function (Blueprint $table) {
            $table->id();

            $table->string('title')->nullable();

            $table->string('slug')->unique();

            $table->enum('type', [
                'hero_slider',
                'banner',
                'product_slider',
                'category_grid',
                'post_slider',
                'custom_html',
            ])->index();

            $table->json('data')->nullable();

            $table->unsignedInteger('sort_order')
                ->default(0)
                ->index();

            $table->boolean('is_active')
                ->default(true)
                ->index();

            $table->timestamp('starts_at')->nullable()->index();
            $table->timestamp('ends_at')->nullable()->index();

            $table->timestamps();

            // برای کوئری‌های اصلی هوم‌پیج
            $table->index(['is_active', 'starts_at', 'ends_at', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_page_sections');
    }
};
