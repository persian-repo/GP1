<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSpecificationGroupsTable extends Migration
{
    public function up()
    {
        Schema::create('specification_groups', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('title');
            
            $table->unsignedInteger('order')->default(0)->index();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('specification_groups');
    }
}
