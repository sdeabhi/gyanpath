<?php

namespace App\Enums;

enum ContentStatus: string
{
    case Draft = 'draft';
    case Published = 'published';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Draft => __('messages.status.draft'),
            self::Published => __('messages.status.published'),
            self::Archived => __('messages.status.archived'),
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
