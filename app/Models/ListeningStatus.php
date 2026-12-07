<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ListeningStatus extends Model
{
    public const LABELS = [
        'want' => 'Quero ouvir',
        'listening' => 'Ouvindo',
        'listened' => 'Ouvido',
        'dropped' => 'Abandonei',
    ];

    protected $fillable = ['user_id', 'status', 'progress'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function listenable(): MorphTo
    {
        return $this->morphTo();
    }

    public function getLabelAttribute(): string
    {
        return self::LABELS[$this->status] ?? $this->status;
    }
}
