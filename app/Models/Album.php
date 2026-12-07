<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Album extends Model
{
    protected $fillable = [
        'artist_id', 'deezer_id', 'title', 'cover_url', 'release_date', 'record_type',
    ];

    protected function casts(): array
    {
        return [
            'release_date' => 'date',
        ];
    }

    public function artist(): BelongsTo
    {
        return $this->belongsTo(Artist::class);
    }

    public function tracks(): HasMany
    {
        return $this->hasMany(Track::class)->orderBy('position');
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class, 'album_genre');
    }

    // Relações polimórficas: a mesma tabela atende álbuns e faixas.
    public function ratings(): MorphMany
    {
        return $this->morphMany(Rating::class, 'rateable');
    }

    public function listeningStatuses(): MorphMany
    {
        return $this->morphMany(ListeningStatus::class, 'listenable');
    }

    public function recommendations(): MorphMany
    {
        return $this->morphMany(Recommendation::class, 'recommendable');
    }
}
