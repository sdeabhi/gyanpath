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
        $query = Topic::query()->with('chapter.subject')->withCount('lessons');
        $records = $this->applyIndexFilters(
            $query,
            $request,
            ['title_en', 'title_hi', 'slug'],
            hasStatus: true,
            exactFilters: ['chapter_id' => 'chapter_id'],
            allowedSorts: ['sort_order', 'title_en', 'updated_at', 'id'],
            defaultSort: 'sort_order',
            defaultDirection: 'asc',
        )
            ->paginate($this->perPage($request))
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
            'filters' => [
                ['name' => 'chapter_id', 'label' => __('admin.form.chapter'), 'options' => $this->chapterOptions()],
            ],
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
        return view('admin.topics.form', [
            'topic' => new Topic(['status' => 'draft', 'sort_order' => 0]),
            'chapters' => $this->chapterOptions(),
            'statusOptions' => $this->statusOptions(),
            'isEdit' => false,
        ]);
    }

    public function store(TopicRequest $request): RedirectResponse|JsonResponse
    {
        $topic = Topic::query()->create($request->validated());

        return $this->respondCreated($request, $topic, 'admin.topics.index', __('admin.form.topic'));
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

    public function update(TopicRequest $request, Topic $topic): RedirectResponse|JsonResponse
    {
        $topic->update($request->validated());

        return $this->respondUpdated($request, $topic->fresh(), 'admin.topics.index', __('admin.form.topic'));
    }

    public function destroy(Request $request, Topic $topic): RedirectResponse|JsonResponse
    {
        $topic->delete();

        return $this->respondDeleted($request, 'admin.topics.index', __('admin.form.topic'));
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
