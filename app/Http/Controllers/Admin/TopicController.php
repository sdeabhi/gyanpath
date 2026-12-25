<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TopicRequest;
use App\Models\Chapter;
use App\Models\Topic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TopicController extends Controller
{
    use InteractsWithAdminCrud;

    public function index(Request $request): View|JsonResponse
    {
        $query = Topic::query()->ordered()->with('chapter.subject')->withCount('lessons');
        $records = $this->applyIndexFilters($query, $request, ['title_en', 'title_hi', 'slug'])
            ->paginate($this->perPage())
            ->withQueryString();

        if ($request->wantsJson()) {
            return $this->respondPaginated($request, $records, __('admin.nav.topics'), []);
        }

        $rows = $records->getCollection()->map(fn (Topic $item): array => [
            'primary' => $item->title_en,
            'secondary' => $item->title_hi,
            'cells' => [$item->chapter?->title_en ?? '—', (string) $item->lessons_count],
            'status' => $item->status,
            'updated' => $item->updated_at?->diffForHumans() ?? '—',
            'public_url' => null,
            'edit_url' => route('admin.topics.edit', $item),
            'delete_url' => route('admin.topics.destroy', $item),
        ]);

        return view('admin.modules.index', [
            'title' => __('admin.nav.topics'),
            'headers' => [__('admin.modules.name'), __('admin.modules.parent'), __('admin.nav.lessons'), __('admin.modules.status'), __('admin.modules.updated')],
            'records' => $records,
            'rows' => $rows,
            'createUrl' => route('admin.topics.create'),
            'filterAction' => route('admin.topics.index'),
            'statusOptions' => $this->statusOptions(),
        ]);
    }

    public function create(): View
    {
        return view('admin.topics.form', [
            'topic' => new Topic(['status' => 'draft', 'sort_order' => 0]),
            'chapters' => $this->chapterOptions(),
            'statusOptions' => $this->statusOptions(),
            'isEdit' => false,
        ]);
    }

    public function store(TopicRequest $request): RedirectResponse
    {
        Topic::query()->create($request->validated());

        return redirect()
            ->route('admin.topics.index')
            ->with('success', __('admin.actions.created', ['item' => __('admin.form.topic')]));
    }

    public function edit(Topic $topic): View
    {
        return view('admin.topics.form', [
            'topic' => $topic,
            'chapters' => $this->chapterOptions(),
            'statusOptions' => $this->statusOptions(),
            'isEdit' => true,
        ]);
    }

    public function update(TopicRequest $request, Topic $topic): RedirectResponse
    {
        $topic->update($request->validated());

        return redirect()
            ->route('admin.topics.index')
            ->with('success', __('admin.actions.updated', ['item' => __('admin.form.topic')]));
    }

    public function destroy(Topic $topic): RedirectResponse
    {
        $topic->delete();

        return redirect()
            ->route('admin.topics.index')
            ->with('success', __('admin.actions.deleted', ['item' => __('admin.form.topic')]));
    }

    /**
     * @return array<int, string>
     */
    private function chapterOptions(): array
    {
        return Chapter::query()
            ->with('subject')
            ->ordered()
            ->get()
            ->mapWithKeys(fn (Chapter $chapter): array => [
                $chapter->id => ($chapter->subject ? "{$chapter->subject->name_en} — " : '').$chapter->title_en,
            ])
            ->all();
    }
}
