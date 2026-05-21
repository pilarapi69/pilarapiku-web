<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('animes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('alt_title')->nullable();
            $table->string('slug')->unique();
            $table->longText('synopsis')->nullable();
            $table->string('poster')->nullable();
            $table->string('banner')->nullable();
            $table->string('trailer_url')->nullable();
            $table->enum('type', ['TV', 'Movie', 'OVA', 'ONA', 'Special', 'Donghua'])->default('TV')->index();
            $table->enum('source', ['anime', 'donghua'])->default('anime')->index();
            $table->enum('status', ['ongoing', 'completed', 'upcoming'])->default('ongoing')->index();
            $table->string('country')->default('Japan');
            $table->unsignedSmallInteger('year')->nullable()->index();
            $table->string('season')->nullable();
            $table->unsignedInteger('total_episodes')->default(0);
            $table->decimal('rating', 4, 2)->default(0);
            $table->unsignedInteger('duration')->default(0)->comment('average minutes per episode');
            $table->foreignId('studio_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedBigInteger('mal_id')->nullable()->unique();
            $table->unsignedBigInteger('anilist_id')->nullable();
            $table->unsignedBigInteger('views')->default(0)->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_premium')->default(false)->index();
            $table->date('released_at')->nullable();
            $table->string('release_day')->nullable()->index()->comment('Monday..Sunday for schedule');
            $table->text('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->timestamps();
            $table->index(['status', 'source']);
            $table->index(['type', 'status']);
        });

        Schema::create('anime_genre', function (Blueprint $table) {
            $table->foreignId('anime_id')->constrained('animes')->cascadeOnDelete();
            $table->foreignId('genre_id')->constrained('genres')->cascadeOnDelete();
            $table->primary(['anime_id', 'genre_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anime_genre');
        Schema::dropIfExists('animes');
    }
};
