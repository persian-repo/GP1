<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            $table->string('phone')->nullable()->index();
            $table->string('national_code')->nullable()->index();

            $table->boolean('is_active')->default(true);

            // KPI fields
            $table->timestamp('first_purchase_at')->nullable()->index();
            $table->timestamp('last_purchase_at')->nullable()->index();
            $table->unsignedInteger('total_orders')->default(0);
            $table->unsignedBigInteger('total_spent')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
