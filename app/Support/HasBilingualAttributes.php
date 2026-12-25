<?php

namespace App\Support;

trait HasBilingualAttributes
{
    /**
     * Resolve a localized attribute (e.g. title_en / title_hi) for the active locale,
     * falling back to the English column when the Hindi value is empty.
     */
    public function localized(string $field, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();
        $primary = "{$field}_{$locale}";
        $fallback = "{$field}_en";

        $value = $this->getAttribute($primary);

        if (is_string($value) && trim($value) !== '') {
            return $value;
        }

        return $this->getAttribute($fallback);
    }
}
