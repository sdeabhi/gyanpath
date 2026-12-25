<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Enums\ContentType;
use App\Support\PaginationHelper;
use App\Support\SqlHelper;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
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
     * Return 201 JSON for API clients or redirect with success flash for HTML forms.
     */
    protected function respondCreated(Request $request, Model $model, string $redirectRoute, string $itemLabel): RedirectResponse|JsonResponse
    {
        $message = __('admin.actions.created', ['item' => $itemLabel]);

        if ($request->wantsJson()) {
            return response()->json(['message' => $message, 'data' => $model], 201);
        }

        return redirect()->route($redirectRoute)->with('success', $message);
    }

    /**
     * Return 200 JSON for API clients or redirect with success flash for HTML forms.
     */
    protected function respondUpdated(Request $request, Model $model, string $redirectRoute, string $itemLabel): RedirectResponse|JsonResponse
    {
        $message = __('admin.actions.updated', ['item' => $itemLabel]);

        if ($request->wantsJson()) {
            return response()->json(['message' => $message, 'data' => $model]);
        }

        return redirect()->route($redirectRoute)->with('success', $message);
    }

    /**
     * Return 200 JSON for API clients or redirect with success flash for HTML forms.
     */
    protected function respondDeleted(Request $request, string $redirectRoute, string $itemLabel): RedirectResponse|JsonResponse
    {
        Log::info('Admin deleted resource', [
            'actor_id' => $request->user()?->id,
            'resource' => $itemLabel,
            'route' => $request->route()?->getName(),
            'params' => $request->route()?->originalParameters() ?? [],
            'ip' => $request->ip(),
        ]);

        $message = __('admin.actions.deleted', ['item' => $itemLabel]);

        if ($request->wantsJson()) {
            return response()->json(['message' => $message]);
        }

        return redirect()->route($redirectRoute)->with('success', $message);
    }

    /**
     * Return error JSON for API clients or redirect with error flash for HTML forms.
     */
    protected function respondError(Request $request, string $redirectRoute, string $message, int $status = 422): RedirectResponse|JsonResponse
    {
        if ($request->wantsJson()) {
            return response()->json(['message' => $message], $status);
        }

        return redirect()->route($redirectRoute)->with('error', $message);
    }

    /**
     * Apply search, status, exact-match filters, and whitelisted sorting.
     *
     * @param  array<int, string>  $searchableColumns
     * @param  array<string, string>  $exactFilters  Map of query param => database column
     * @param  array<int, string>  $allowedSorts
     */
    protected function applyIndexFilters(
        Builder $query,
        Request $request,
        array $searchableColumns,
        bool $hasStatus = true,
        array $exactFilters = [],
        array $allowedSorts = [],
        string $defaultSort = 'id',
        string $defaultDirection = 'desc',
    ): Builder {
        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search, $searchableColumns): void {
                foreach ($searchableColumns as $column) {
                    SqlHelper::whereLike($builder, $column, $search, or: true);
                }
            });
        }

        if ($hasStatus) {
            $status = (string) $request->query('status', '');
            if (in_array($status, ContentStatus::values(), true)) {
                $query->where('status', $status);
            }
        }

        foreach ($exactFilters as $param => $column) {
            $value = $request->query($param);
            if ($value !== null && $value !== '') {
                if (in_array($value, ['true', 'false'], true)) {
                    $value = $value === 'true' ? 1 : 0;
                }
                $query->where($column, $value);
            }
        }

        if (! empty($allowedSorts)) {
            $requestedSort = (string) $request->query('sort', $defaultSort);
            $sortColumn = in_array($requestedSort, $allowedSorts, true) ? $requestedSort : $defaultSort;

            $requestedDir = strtolower((string) $request->query('direction', $defaultDirection));
            $direction = in_array($requestedDir, ['asc', 'desc'], true) ? $requestedDir : $defaultDirection;

            $query->orderBy($sortColumn, $direction);
        }

        return $query;
    }

    /**
     * @return array<string, string>
     */
    protected function sortDirectionOptions(): array
    {
        return [
            'asc' => __('admin.actions.sort_asc'),
            'desc' => __('admin.actions.sort_desc'),
        ];
    }
}
