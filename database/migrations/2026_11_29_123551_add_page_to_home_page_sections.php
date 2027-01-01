<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('home_page_sections', function (Blueprint $table) {
            $table->string('page', 50)->default('home')->index()->after('type');
        });
    }

    public function down(): void
    {
        Schema::table('home_page_sections', function (Blueprint $table) {
            $table->dropIndex(['page']);
            $table->dropColumn('page');
        });
    }
};