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
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->string('type')->nullable(); // 'poetry', 'hadith', etc.
            $table->text('content'); // The content of the message (the text itself)
            $table->text('translation')->nullable(); // The content of the message (the text itself)
            $table->string('author')->nullable(); // Author or source of the message (e.g., "Prophet Muhammad")
            $table->string('source')->nullable(); // Source reference (e.g., "Sahih Bukhari")
            $table->unsignedInteger('user_id')->nullable()->index();
           
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
