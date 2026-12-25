<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    use InteractsWithAdminCrud;

    private const TRUST_PAGE_ROUTES = [
        'about' => 'pages.about',
        'contact' => 'pages.contact',
        'privacy-policy' => 'pages.privacy',
        'terms' => 'pages.terms',
        'disclaimer' => 'pages.disclaimer',
        'editorial-policy' => 'pages.editorial',
    ];

    public function index(Request $request): View|JsonResponse
    {
        $query = Page::query()->select([
            'id',
            'slug',
            'title_en',
            'title_hi',
            'description_en',
            'description_hi',
            'meta_title_en',
            'meta_title_hi',
            'meta_description_en',
            'meta_description_hi',
            'status',
            'sort_order',
            'created_at',
            'updated_at',
        ]);

        $records = $this->applyIndexFilters(
            $query,
            $request,
            ['title_en', 'title_hi', 'slug'],
            hasStatus: true,
            allowedSorts: ['sort_order', 'title_en', 'updated_at', 'id'],
            defaultSort: 'sort_order',
            defaultDirection: 'asc',
        )
            ->paginate($this->perPage($request))
            ->withQueryString();

        if ($request->wantsJson()) {
            return $this->respondPaginated($request, $records, __('admin.nav.pages'), []);
        }

        $rows = $records->getCollection()->map(fn (Page $item): array => [
            'primary' => $item->title_en,
            'secondary' => $item->title_hi,
            'cells' => [$item->slug, (string) $item->sort_order],
            'status' => $item->status,
            'updated' => $item->updated_at?->diffForHumans() ?? '—',
            'public_url' => $item->status->value === 'published'
                ? (isset(self::TRUST_PAGE_ROUTES[$item->slug])
                    ? route(self::TRUST_PAGE_ROUTES[$item->slug])
                    : route('pages.show', $item->slug))
                : null,
            'edit_url' => route('admin.pages.edit', $item),
            'delete_url' => route('admin.pages.destroy', $item),
        ]);

        return view('admin.modules.index', [
            'title' => __('admin.nav.pages'),
            'headers' => [__('admin.modules.name'), __('admin.modules.slug'), __('admin.form.sort_order'), __('admin.modules.status'), __('admin.modules.updated')],
            'records' => $records,
            'rows' => $rows,
            'createUrl' => route('admin.pages.create'),
            'filterAction' => route('admin.pages.index'),
            'statusOptions' => $this->statusOptions(),
            'sortOptions' => [
                'sort_order' => __('admin.actions.sort_order_label'),
                'title_en' => __('admin.actions.sort_name'),
                'updated_at' => __('admin.actions.sort_updated'),
            ],
            'directionOptions' => $this->sortDirectionOptions(),
        ]);
    }

    public function create(): View
    {
        return view('admin.pages.form', [
            'page' => new Page(['status' => 'draft', 'sort_order' => 0]),
            'statusOptions' => $this->statusOptions(),
            'isEdit' => false,
        ]);
    }

    public function store(PageRequest $request): RedirectResponse|JsonResponse
    {
        $page = Page::query()->create($request->validated());

        return $this->respondCreated($request, $page, 'admin.pages.index', __('admin.form.page'));
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', [
            'page' => $page,
            'statusOptions' => $this->statusOptions(),
            'isEdit' => true,
        ]);
    }

    public function update(PageRequest $request, Page $page): RedirectResponse|JsonResponse
    {
        $page->update($request->validated());

        return $this->respondUpdated($request, $page->fresh(), 'admin.pages.index', __('admin.form.page'));
    }

    public function destroy(Request $request, Page $page): RedirectResponse|JsonResponse
    {
        $page->delete();

        return $this->respondDeleted($request, 'admin.pages.index', __('admin.form.page'));
    }
}
