<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TagRequest;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TagController extends Controller
{
    use InteractsWithAdminCrud;

    public function index(Request $request): View|JsonResponse
    {
        $query = Tag::query()->withCount('lessons');
        $records = $this->applyIndexFilters(
            $query,
            $request,
            ['name_en', 'name_hi', 'slug'],
            hasStatus: false,
            allowedSorts: ['name_en', 'updated_at', 'id'],
            defaultSort: 'name_en',
            defaultDirection: 'asc',
        )
            ->paginate($this->perPage($request))
            ->withQueryString();

        if ($request->wantsJson()) {
            return $this->respondPaginated($request, $records, __('admin.nav.tags'), []);
        }

        $rows = $records->getCollection()->map(fn (Tag $item): array => [
            'primary' => $item->name_en,
            'secondary' => $item->name_hi,
            'cells' => [$item->slug, (string) $item->lessons_count],
            'status' => 'active',
            'updated' => $item->updated_at?->diffForHumans() ?? '—',
            'public_url' => null,
            'edit_url' => route('admin.tags.edit', $item),
            'delete_url' => route('admin.tags.destroy', $item),
        ]);

        return view('admin.modules.index', [
            'title' => __('admin.nav.tags'),
            'headers' => [__('admin.modules.name'), __('admin.modules.slug'), __('admin.nav.lessons'), __('admin.modules.status'), __('admin.modules.updated')],
            'records' => $records,
            'rows' => $rows,
            'createUrl' => route('admin.tags.create'),
            'filterAction' => route('admin.tags.index'),
            'statusOptions' => null,
            'sortOptions' => [
                'name_en' => __('admin.actions.sort_name'),
                'updated_at' => __('admin.actions.sort_updated'),
            ],
            'directionOptions' => $this->sortDirectionOptions(),
        ]);
    }

    public function create(): View
    {
        return view('admin.tags.form', [
            'tag' => new Tag,
            'isEdit' => false,
        ]);
    }

    public function store(TagRequest $request): RedirectResponse|JsonResponse
    {
        $tag = Tag::query()->create($request->validated());

        return $this->respondCreated($request, $tag, 'admin.tags.index', __('admin.form.tag'));
    }

    public function edit(Tag $tag): View
    {
        return view('admin.tags.form', [
            'tag' => $tag,
            'isEdit' => true,
        ]);
    }

    public function update(TagRequest $request, Tag $tag): RedirectResponse|JsonResponse
    {
        $tag->update($request->validated());

        return $this->respondUpdated($request, $tag->fresh(), 'admin.tags.index', __('admin.form.tag'));
    }

    public function destroy(Request $request, Tag $tag): RedirectResponse|JsonResponse
    {
        $tag->delete();

        return $this->respondDeleted($request, 'admin.tags.index', __('admin.form.tag'));
    }
}
