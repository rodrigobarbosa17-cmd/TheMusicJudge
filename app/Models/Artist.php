<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Artist extends Model
{
    protected $fillable = ['deezer_id', 'name', 'picture_url'];

    public function albums(): HasMany
    {
        return $this->hasMany(Album::class);
    }
}
