<?php

namespace App\Support;

readonly class SeoMeta
{
    public function __construct(
        public string $title,
        public string $description = '',
        public ?string $canonical = null,
        public string $ogType = 'website',
        public string $robots = 'index, follow',
    ) {}

    public function resolvedTitle(): string
    {
        $appName = config('app.name', 'GyanPath');

        return str_contains($this->title, $appName)
            ? $this->title
            : "{$this->title} | {$appName}";
    }

    public function resolvedCanonical(): string
    {
        return $this->canonical ?? url()->current();
    }
}
