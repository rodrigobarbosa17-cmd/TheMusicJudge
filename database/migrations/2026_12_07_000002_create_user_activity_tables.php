<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Avaliações: nota de 1 a 10 (= 0,5 a 5 estrelas). Serve para álbuns e faixas (polimórfica).
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->morphs('rateable');
            $table->unsignedTinyInteger('score');
            $table->text('review')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'rateable_type', 'rateable_id'], 'ratings_unique_per_user');
        });

        // Progresso de escuta: quero ouvir / ouvindo / ouvido / abandonei.
        Schema::create('listening_statuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->morphs('listenable');
            $table->string('status');
            $table->unsignedSmallInteger('progress')->nullable(); // faixas ouvidas (só álbuns)
            $table->timestamps();

            $table->unique(['user_id', 'listenable_type', 'listenable_id'], 'listening_unique_per_user');
        });

        // Recomendações enviadas de um usuário para outro.
        Schema::create('recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('to_user_id')->constrained('users')->cascadeOnDelete();
            $table->morphs('recommendable');
            $table->string('message', 280)->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recommendations');
        Schema::dropIfExists('listening_statuses');
        Schema::dropIfExists('ratings');
    }
};
