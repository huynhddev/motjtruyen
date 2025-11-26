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
        Schema::create('comics', function (Blueprint $table) {
            $table->id(); // BIGINT, PK, AI
            $table->string('title', 255);
            $table->text('slug')->unique()->nullable();
            $table->string('author', 255)->nullable();
            $table->text('description')->nullable();
            $table->enum('status', ['ongoing', 'completed', 'drop'])->default('ongoing');
            $table->string('cover_image', 255)->nullable();
            $table->string('source_url', 255)->nullable()->unique();
            $table->string('youtube_title', 255)->nullable();
            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comics');
    }
};
