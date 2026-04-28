<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
             $table->string('name');
             $table->integer('category_id')->unsigned()->nullable();
             $table->integer('unit_id')->unsigned()->nullable();
             $table->text('description')->nullable();
             $table->string('brand')->nullable();
             $table->string('model')->nullable();
             $table->json('specifications')->nullable();
             $table->decimal('price', 15, 2)->nullable();
             $table->string('currency', 3)->nullable();
             $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
