<?php

namespace App\Models;

use App\Support\HasBilingualAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    use HasBilingualAttributes;

    protected $fillable = [
        'slug',
        'name_en',
        'name_hi',
    ];

    public function lessons(): BelongsToMany
    {
        return $this->belongsToMany(Lesson::class, 'lesson_tag')->withTimestamps();
    }

    public function getNameAttribute(): string
    {
        return (string) $this->localized('name');
    }
}
