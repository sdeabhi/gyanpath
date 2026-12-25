<?php

namespace Database\Seeders\Concerns;

use Illuminate\Database\Eloquent\Model;

trait SeedsSafely
{
    /**
     * Production-safe idempotent upsert that NEVER overwrites manually edited or reviewed fields.
     *
     * - Creates the record if no row matches $uniqueBy.
     * - If the record already exists, only populates columns listed in $fillIfBlank that are
     *   currently blank/null.
     *
     * @param  class-string<Model>  $modelClass
     * @param  array<string, mixed>  $uniqueBy
     * @param  array<string, mixed>  $attributes
     * @param  array<int, string>  $fillIfBlank
     * @return array{model: Model, status: 'created'|'filled'|'skipped'}
     */
    protected function seedRecordSafely(
        string $modelClass,
        array $uniqueBy,
        array $attributes,
        array $fillIfBlank = [],
    ): array {
        /** @var Model|null $existing */
        $existing = $modelClass::query()->where($uniqueBy)->first();

        if (! $existing) {
            /** @var Model $created */
            $created = $modelClass::query()->create([
                ...$uniqueBy,
                ...$attributes,
            ]);

            return ['model' => $created, 'status' => 'created'];
        }

        $updates = [];
        foreach ($fillIfBlank as $field) {
            if (blank($existing->{$field}) && filled($attributes[$field] ?? null)) {
                $updates[$field] = $attributes[$field];
            }
        }

        if (! empty($updates)) {
            $existing->update($updates);

            return ['model' => $existing->fresh() ?? $existing, 'status' => 'filled'];
        }

        return ['model' => $existing, 'status' => 'skipped'];
    }
}
