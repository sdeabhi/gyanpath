<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Enums\ContentType;
use App\Support\HasBilingualAttributes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Lesson extends Model
{
    use HasBilingualAttributes;

    protected $fillable = [
        'topic_id',
        'author_id',
        'slug',
        'content_type',
        'title_en',
        'title_hi',
        'summary_en',
        'summary_hi',
        'content_en',
        'content_hi',
        'meta_title_en',
        'meta_title_hi',
        'meta_description_en',
        'meta_description_hi',
        'reading_time_minutes',
        'status',
        'sort_order',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'content_type' => ContentType::class,
            'status' => ContentStatus::class,
            'reading_time_minutes' => 'integer',
            'sort_order' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'lesson_tag')->withTimestamps();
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
        return (string) $this->localized('title');
    }

    public function getSummaryAttribute(): ?string
    {
        return $this->localized('summary');
    }

    public function getContentAttribute(): ?string
    {
        return $this->localized('content');
    }
}
