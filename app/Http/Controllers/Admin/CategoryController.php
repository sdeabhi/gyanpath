<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    use InteractsWithAdminCrud;

    public function index(Request $request): View|JsonResponse
    {
        $query = Category::query()->ordered()->withCount('subjects');
        $records = $this->applyIndexFilters($query, $request, ['name_en', 'name_hi', 'slug'])
            ->paginate($this->perPage())
            ->withQueryString();

        if ($request->wantsJson()) {
            return $this->respondPaginated($request, $records, __('admin.nav.categories'), []);
        }

        $rows = $records->getCollection()->map(fn (Category $item): array => [
            'primary' => $item->name_en,
            'secondary' => $item->name_hi,
            'cells' => [$item->slug, (string) $item->subjects_count],
            'status' => $item->status,
            'updated' => $item->updated_at?->diffForHumans() ?? '—',
            'public_url' => $item->status->value === 'published' ? route('categories.show', $item->slug) : null,
            'edit_url' => route('admin.categories.edit', $item),
            'delete_url' => route('admin.categories.destroy', $item),
        ]);

        return view('admin.modules.index', [
            'title' => __('admin.nav.categories'),
            'headers' => [__('admin.modules.name'), __('admin.modules.slug'), __('admin.nav.subjects'), __('admin.modules.status'), __('admin.modules.updated')],
            'records' => $records,
            'rows' => $rows,
            'createUrl' => route('admin.categories.create'),
            'filterAction' => route('admin.categories.index'),
            'statusOptions' => $this->statusOptions(),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.form', [
            'category' => new Category(['status' => 'draft', 'sort_order' => 0]),
            'statusOptions' => $this->statusOptions(),
            'isEdit' => false,
        ]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        Category::query()->create($request->validated());

        return redirect()
            ->route('admin.categories.index')
            ->with('success', __('admin.actions.created', ['item' => __('admin.form.category')]));
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', [
            'category' => $category,
            'statusOptions' => $this->statusOptions(),
            'isEdit' => true,
        ]);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()
            ->route('admin.categories.index')
            ->with('success', __('admin.actions.updated', ['item' => __('admin.form.category')]));
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', __('admin.actions.deleted', ['item' => __('admin.form.category')]));
    }
}
