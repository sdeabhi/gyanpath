<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Support\HasBilingualAttributes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    use HasBilingualAttributes;

    protected $fillable = [
        'subject_id',
        'chapter_id',
        'topic_id',
        'created_by',
        'difficulty',
        'question_en',
        'question_hi',
        'explanation_en',
        'explanation_hi',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => ContentStatus::class,
        ];
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function options(): HasMany
    {
        return $this->hasMany(QuestionOption::class)->orderBy('sort_order');
    }

    public function quizzes(): BelongsToMany
    {
        return $this->belongsToMany(Quiz::class, 'quiz_questions')
            ->using(QuizQuestion::class)
            ->withPivot(['marks', 'sort_order'])
            ->withTimestamps();
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', ContentStatus::Published->value);
    }

    public function getQuestionTextAttribute(): string
    {
        return (string) $this->localized('question');
    }

    public function getExplanationAttribute(): ?string
    {
        return $this->localized('explanation');
    }
}
