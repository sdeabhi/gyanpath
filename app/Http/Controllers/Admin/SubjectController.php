<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SubjectRequest;
use App\Models\Category;
use App\Models\Subject;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubjectController extends Controller
{
    use InteractsWithAdminCrud;

    public function index(Request $request): View|JsonResponse
    {
        $query = Subject::query()->ordered()->with('category')->withCount('chapters');
        $records = $this->applyIndexFilters($query, $request, ['name_en', 'name_hi', 'slug'])
            ->paginate($this->perPage())
            ->withQueryString();

        if ($request->wantsJson()) {
            return $this->respondPaginated($request, $records, __('admin.nav.subjects'), []);
        }

        $rows = $records->getCollection()->map(fn (Subject $item): array => [
            'primary' => $item->name_en,
            'secondary' => $item->name_hi,
            'cells' => [$item->category?->name_en ?? '—', (string) $item->chapters_count],
            'status' => $item->status,
            'updated' => $item->updated_at?->diffForHumans() ?? '—',
            'public_url' => $item->status->value === 'published' ? route('subjects.show', $item->slug) : null,
            'edit_url' => route('admin.subjects.edit', $item),
            'delete_url' => route('admin.subjects.destroy', $item),
        ]);

        return view('admin.modules.index', [
            'title' => __('admin.nav.subjects'),
            'headers' => [__('admin.modules.name'), __('admin.modules.parent'), __('admin.nav.chapters'), __('admin.modules.status'), __('admin.modules.updated')],
            'records' => $records,
            'rows' => $rows,
            'createUrl' => route('admin.subjects.create'),
            'filterAction' => route('admin.subjects.index'),
            'statusOptions' => $this->statusOptions(),
        ]);
    }

    public function create(): View
    {
        return view('admin.subjects.form', [
            'subject' => new Subject(['status' => 'draft', 'sort_order' => 0]),
            'categories' => Category::query()->ordered()->pluck('name_en', 'id'),
            'statusOptions' => $this->statusOptions(),
            'isEdit' => false,
        ]);
    }

    public function store(SubjectRequest $request): RedirectResponse
    {
        Subject::query()->create($request->validated());

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', __('admin.actions.created', ['item' => __('admin.form.subject')]));
    }

    public function edit(Subject $subject): View
    {
        return view('admin.subjects.form', [
            'subject' => $subject,
            'categories' => Category::query()->ordered()->pluck('name_en', 'id'),
            'statusOptions' => $this->statusOptions(),
            'isEdit' => true,
        ]);
    }

    public function update(SubjectRequest $request, Subject $subject): RedirectResponse
    {
        $subject->update($request->validated());

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', __('admin.actions.updated', ['item' => __('admin.form.subject')]));
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        $subject->delete();

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', __('admin.actions.deleted', ['item' => __('admin.form.subject')]));
    }
}
