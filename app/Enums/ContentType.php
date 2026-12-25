<?php

namespace App\Enums;

enum ContentType: string
{
    case Lesson = 'lesson';
    case Article = 'article';
    case Notes = 'notes';
    case Practice = 'practice';
    case Quiz = 'quiz';

    public function label(): string
    {
        return match ($this) {
            self::Lesson => __('messages.content_type.lesson'),
            self::Article => __('messages.content_type.article'),
            self::Notes => __('messages.content_type.notes'),
            self::Practice => __('messages.content_type.practice'),
            self::Quiz => __('messages.content_type.quiz'),
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
