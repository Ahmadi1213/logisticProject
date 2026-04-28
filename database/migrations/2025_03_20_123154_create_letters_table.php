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
        Schema::create('letters', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable()->index();
            $table->integer('number')->nullable()->index();
            $table->string('status')->nullable();
            $table->unsignedBigInteger('reference_department_id')->nullable()->index();
            $table->string('litter_number')->nullable()->index();
            $table->string('file')->nullable();
            $table->text('description')->nullable();
            $table->string('path')->nullable();
            $table->string('type')->nullable();
            $table->unsignedBigInteger('attachment_category_id')->nullable()->index();
            $table->text('second_description')->nullable();
            $table->datetime('date')->nullable();
            $table->unsignedInteger('user_id')->nullable()->index();

            $table->string('day')->nullable();
            $table->string('month')->nullable();
            $table->string('year')->nullable();
            $table->string('hijri_date')->nullable();


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('letters');
    }
};
