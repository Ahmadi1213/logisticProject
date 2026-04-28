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
        Schema::create('reference_departments', function (Blueprint $table) {
            $table->id();
            $table->string('name')->index();
            $table->string('number')->nullable();
            $table->string('address')->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('user_id')->nullable()->index();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reference_departments');
    }
};
