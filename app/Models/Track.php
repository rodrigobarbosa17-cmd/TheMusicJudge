<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Track extends Model
{
    protected $fillable = ['album_id', 'deezer_id', 'title', 'position', 'duration'];

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }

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
