<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Support\HasBilingualAttributes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasBilingualAttributes, HasFactory;

    protected $fillable = [
        'slug',
        'title_en',
        'title_hi',
        'description_en',
        'description_hi',
        'content_en',
        'content_hi',
        'meta_title_en',
        'meta_title_hi',
        'meta_description_en',
        'meta_description_hi',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'status' => ContentStatus::class,
            'sort_order' => 'integer',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', ContentStatus::Published->value);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function getTitleAttribute(): string
    {
        return (string) ($this->localized('title') ?? '');
    }

    public function getDescriptionAttribute(): string
    {
        return (string) ($this->localized('description') ?? '');
    }

    public function getContentAttribute(): string
    {
        return (string) ($this->localized('content') ?? '');
    }
}
