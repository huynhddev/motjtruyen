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
        Schema::create('chapters', function (Blueprint $table) {
            $table->id(); // BIGINT, PK, AI
            $table->foreignId('comic_id')->constrained('comics')->onDelete('cascade');
            $table->string('title', 255);
            $table->string('youtube_part', 255)->nullable();
            $table->text('slug', 255)->unique()->nullable();
            $table->longText('content', 255)->nullable();
            $table->decimal('chapter_number', 5, 2)->default(0); // ex: 1.5
            $table->string('source', 255)->nullable();
            $table->string('source_url', 255)->nullable();
            $table->integer('crawler_page')->default(1);
            $table->integer('is_crawler')->default(0);
            $table->integer('part_youtube')->default(0);
            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chapters');
    }
};
