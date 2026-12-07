<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artists', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('deezer_id')->unique();
            $table->string('name');
            $table->string('picture_url')->nullable();
            $table->timestamps();
        });

        Schema::create('genres', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('deezer_id')->unique();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('albums', function (Blueprint $table) {
            $table->id();
            $table->foreignId('artist_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('deezer_id')->unique();
            $table->string('title');
            $table->string('cover_url')->nullable();
            $table->date('release_date')->nullable();
            $table->string('record_type')->nullable();
            $table->timestamps();
        });

        Schema::create('album_genre', function (Blueprint $table) {
            $table->foreignId('album_id')->constrained()->cascadeOnDelete();
            $table->foreignId('genre_id')->constrained()->cascadeOnDelete();
            $table->primary(['album_id', 'genre_id']);
        });

        Schema::create('tracks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('album_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('deezer_id')->unique();
            $table->string('title');
            $table->unsignedSmallInteger('position')->default(1);
            $table->unsignedInteger('duration')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracks');
        Schema::dropIfExists('album_genre');
        Schema::dropIfExists('albums');
        Schema::dropIfExists('genres');
        Schema::dropIfExists('artists');
    }
};
