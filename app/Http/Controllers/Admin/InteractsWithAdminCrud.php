<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Enums\ContentType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

trait InteractsWithAdminCrud
{
    /**
     * @return array<string, string>
     */
    protected function statusOptions(): array
    {
        $options = [];

        foreach (ContentStatus::cases() as $status) {
            $options[$status->value] = $status->label();
        }

        return $options;
    }

    /**
     * @return array<string, string>
     */
    protected function contentTypeOptions(): array
    {
        $options = [];

        foreach (ContentType::cases() as $type) {
            $options[$type->value] = $type->label();
        }

        return $options;
    }

    protected function perPage(): int
    {
        return (int) config('gyanpath.pagination.admin', 15);
    }

    /**
     * @param  array<int, string>  $searchableColumns
     */
    protected function applyIndexFilters(Builder $query, Request $request, array $searchableColumns, bool $hasStatus = true): Builder
    {
        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search, $searchableColumns): void {
                foreach ($searchableColumns as $column) {
                    $builder->orWhere($column, 'like', "%{$search}%");
                }
            });
        }

        if ($hasStatus) {
            $status = (string) $request->query('status', '');
            if (in_array($status, ContentStatus::values(), true)) {
                $query->where('status', $status);
            }
        }

        return $query;
    }
}
