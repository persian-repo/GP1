<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSpecificationItemsTable extends Migration
{
    public function up()
    {
        Schema::create('specification_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('specification_group_id')
                ->constrained('specification_groups')
                ->cascadeOnDelete();

            $table->string('title');
            $table->string('value');
            
            $table->unsignedInteger('order')->default(0)->index();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('specification_items');
    }
}
