<?php

namespace App\Support;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaginationHelper
{
    /**
     * Resolve a safe per-page size from the request query string, clamped to configured bounds.
     */
    public static function perPage(?Request $request = null, string $context = 'default'): int
    {
        $request ??= request();

        $default = (int) config(
            "gyanpath.pagination.{$context}",
            config('gyanpath.pagination.default', 15)
        );

        $min = max(1, (int) config('gyanpath.pagination.min', 1));
        $max = max($min, (int) config('gyanpath.pagination.max', 100));

        $raw = $request->query('per_page');

        if ($raw === null || ! is_numeric($raw)) {
            return min($max, max($min, $default));
        }

        return min($max, max($min, (int) $raw));
    }

    /**
     * Paginate an Eloquent query or relation with safe per_page handling and preserved query strings.
     */
    public static function paginate(
        Builder|Relation $query,
        ?Request $request = null,
        string $context = 'default',
        ?int $perPage = null,
    ): LengthAwarePaginator {
        $request ??= request();
        $resolvedPerPage = $perPage ?? self::perPage($request, $context);

        return $query
            ->paginate($resolvedPerPage)
            ->withQueryString();
    }

    /**
     * Allowed per-page dropdown options.
     *
     * @return array<int, int>
     */
    public static function pageOptions(): array
    {
        return array_map(
            'intval',
            (array) config('gyanpath.pagination.options', [10, 15, 25, 50, 100])
        );
    }

    /**
     * Standardized pagination metadata for APIs and frontend components.
     *
     * @return array<string, mixed>
     */
    public static function meta(LengthAwarePaginator $paginator): array
    {
        return [
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
            'from' => $paginator->firstItem(),
            'to' => $paginator->lastItem(),
            'has_more' => $paginator->hasMorePages(),
            'prev_page_url' => $paginator->previousPageUrl(),
            'next_page_url' => $paginator->nextPageUrl(),
        ];
    }

    /**
     * Standardized API payload: { data, meta, links }.
     *
     * @param  (callable(mixed): mixed)|null  $transformer
     * @return array{data: array<int, mixed>, meta: array<string, mixed>, links: array<string, ?string>}
     */
    public static function toApiArray(LengthAwarePaginator $paginator, ?callable $transformer = null): array
    {
        $items = $paginator->items();

        if ($transformer !== null) {
            $items = array_map($transformer, $items);
        }

        return [
            'data' => array_values($items),
            'meta' => self::meta($paginator),
            'links' => [
                'first' => $paginator->url(1),
                'prev' => $paginator->previousPageUrl(),
                'next' => $paginator->nextPageUrl(),
                'last' => $paginator->url($paginator->lastPage()),
            ],
        ];
    }

    /**
     * Standardized JSON response for paginated table API endpoints.
     *
     * @param  (callable(mixed): mixed)|null  $transformer
     */
    public static function toJsonResponse(
        LengthAwarePaginator $paginator,
        ?callable $transformer = null,
        int $status = 200,
    ): JsonResponse {
        return response()->json(self::toApiArray($paginator, $transformer), $status);
    }
}
