<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // افزودن ستون user_id به عنوان کلید خارجی
            $table->foreignId('user_id')->nullable()->constrained()->after('id');
            // نکته: nullable را بر اساس منطق برنامهتان (مثلاً سفارش مهمان) تنظیم کنید.
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};