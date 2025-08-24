<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMedicinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('company');
            $table->decimal('price', 10, 2);
            $table->decimal('mrp', 10, 2);
            $table->text('image');
            $table->text('description');
            $table->string('category');
            $table->decimal('discount', 5, 2);
            $table->decimal('rating', 3, 1)->nullable();
            $table->enum('type', ['indianMnc', 'foreignMnc', 'homeopathic']);
            $table->foreignId('details_id')->constrained('medicine_details')->onDelete('cascade');
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('medicines');
    }
}
