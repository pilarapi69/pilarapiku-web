<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('episodes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anime_id')->constrained('animes')->cascadeOnDelete();
            $table->decimal('number', 6, 2)->index();
            $table->string('title')->nullable();
            $table->string('slug');
            $table->string('thumbnail')->nullable();
            $table->unsignedInteger('duration')->default(0);
            $table->unsignedBigInteger('views')->default(0)->index();
            $table->boolean('is_premium')->default(false)->index();
            $table->text('description')->nullable();
            $table->timestamp('air_date')->nullable();
            $table->timestamps();
            $table->unique(['anime_id', 'number']);
            $table->unique(['anime_id', 'slug']);
        });

        Schema::create('video_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('episode_id')->constrained('episodes')->cascadeOnDelete();
            $table->string('server_name');
            $table->enum('type', ['mp4', 'm3u8', 'embed'])->default('mp4');
            $table->text('url');
            $table->string('quality')->default('720p');
            $table->string('language')->default('sub');
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['episode_id', 'sort_order']);
        });

        Schema::create('subtitles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('episode_id')->constrained('episodes')->cascadeOnDelete();
            $table->string('language', 16);
            $table->string('label')->nullable();
            $table->text('url');
            $table->timestamps();
        });

        Schema::create('downloads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('episode_id')->constrained('episodes')->cascadeOnDelete();
            $table->string('quality')->default('720p');
            $table->string('label')->nullable();
            $table->text('url');
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('downloads');
        Schema::dropIfExists('subtitles');
        Schema::dropIfExists('video_sources');
        Schema::dropIfExists('episodes');
    }
};
