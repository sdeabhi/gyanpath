<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Enums\ContentType;
use App\Support\PaginationHelper;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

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

    protected function perPage(?Request $request = null): int
    {
        return PaginationHelper::perPage($request, 'admin');
    }

    /**
     * Return a standardized JSON API payload when requested, or the shared admin index view.
     *
     * @param  array<int, string>  $headers
     * @param  array<string, mixed>  $extra
     */
    protected function respondPaginated(
        Request $request,
        LengthAwarePaginator $records,
        string $title,
        array $headers,
        array $extra = [],
    ): View|JsonResponse {
        if ($request->wantsJson()) {
            return PaginationHelper::toJsonResponse($records);
        }

        return view('admin.modules.index', [
            'title' => $title,
            'headers' => $headers,
            'records' => $records,
            'rows' => $records->getCollection(),
            ...$extra,
        ]);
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
