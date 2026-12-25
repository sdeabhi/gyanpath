<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use InvalidArgumentException;

class SqlHelper
{
    /**
     * Escape SQL LIKE wildcard characters using '!' (ANSI-portable across MySQL & SQLite).
     */
    public static function escapeLike(string $value): string
    {
        return str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $value);
    }

    /**
     * Wrap a search string as a safe literal substring pattern for SQL LIKE clauses.
     */
    public static function likePattern(string $value): string
    {
        return '%'.self::escapeLike($value).'%';
    }

    /**
     * Apply a parameterized LIKE filter with explicit ESCAPE '!' so SQLite and MySQL behave identically.
     */
    public static function whereLike(Builder $query, string $column, string $value, bool $or = false): Builder
    {
        if (! preg_match('/^[a-zA-Z0-9_.]+$/', $column)) {
            throw new InvalidArgumentException("Invalid LIKE column identifier: {$column}");
        }

        $pattern = self::likePattern($value);
        $wrapped = $query->getGrammar()->wrap($column);
        $method = $or ? 'orWhereRaw' : 'whereRaw';

        return $query->{$method}("{$wrapped} LIKE ? ESCAPE '!'", [$pattern]);
    }
}
