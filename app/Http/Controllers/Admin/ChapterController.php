<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ChapterRequest;
use App\Models\Chapter;
use App\Models\Subject;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChapterController extends Controller
{
    use InteractsWithAdminCrud;

    public function index(Request $request): View|JsonResponse
    {
        $query = Chapter::query()->ordered()->with('subject')->withCount('topics');
        $records = $this->applyIndexFilters($query, $request, ['title_en', 'title_hi', 'slug'])
            ->paginate($this->perPage())
            ->withQueryString();

        if ($request->wantsJson()) {
            return $this->respondPaginated($request, $records, __('admin.nav.chapters'), []);
        }

        $rows = $records->getCollection()->map(fn (Chapter $item): array => [
            'primary' => $item->title_en,
            'secondary' => $item->title_hi,
            'cells' => [$item->subject?->name_en ?? '—', (string) $item->topics_count],
            'status' => $item->status,
            'updated' => $item->updated_at?->diffForHumans() ?? '—',
            'public_url' => ($item->status->value === 'published' && $item->subject) ? route('chapters.show', [$item->subject->slug, $item->slug]) : null,
            'edit_url' => route('admin.chapters.edit', $item),
            'delete_url' => route('admin.chapters.destroy', $item),
        ]);

        return view('admin.modules.index', [
            'title' => __('admin.nav.chapters'),
            'headers' => [__('admin.modules.name'), __('admin.modules.parent'), __('admin.nav.topics'), __('admin.modules.status'), __('admin.modules.updated')],
            'records' => $records,
            'rows' => $rows,
            'createUrl' => route('admin.chapters.create'),
            'filterAction' => route('admin.chapters.index'),
            'statusOptions' => $this->statusOptions(),
        ]);
    }

    public function create(): View
    {
        return view('admin.chapters.form', [
            'chapter' => new Chapter(['status' => 'draft', 'sort_order' => 0]),
            'subjects' => Subject::query()->ordered()->pluck('name_en', 'id'),
            'statusOptions' => $this->statusOptions(),
            'isEdit' => false,
        ]);
    }

    public function store(ChapterRequest $request): RedirectResponse
    {
        Chapter::query()->create($request->validated());

        return redirect()
            ->route('admin.chapters.index')
            ->with('success', __('admin.actions.created', ['item' => __('admin.form.chapter')]));
    }

    public function edit(Chapter $chapter): View
    {
        return view('admin.chapters.form', [
            'chapter' => $chapter,
            'subjects' => Subject::query()->ordered()->pluck('name_en', 'id'),
            'statusOptions' => $this->statusOptions(),
            'isEdit' => true,
        ]);
    }

    public function update(ChapterRequest $request, Chapter $chapter): RedirectResponse
    {
        $chapter->update($request->validated());

        return redirect()
            ->route('admin.chapters.index')
            ->with('success', __('admin.actions.updated', ['item' => __('admin.form.chapter')]));
    }

    public function destroy(Chapter $chapter): RedirectResponse
    {
        $chapter->delete();

        return redirect()
            ->route('admin.chapters.index')
            ->with('success', __('admin.actions.deleted', ['item' => __('admin.form.chapter')]));
    }
}
