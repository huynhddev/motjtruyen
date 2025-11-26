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
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->string('video_youtube_id', 255)->nullable();
            $table->string('playlist_youtube_id', 255)->nullable();
            $table->decimal('from_chapter', 5, 2);
            $table->decimal('to_chapter', 5, 2);
            $table->integer('is_uploaded')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
