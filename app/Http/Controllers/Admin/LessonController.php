<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LessonRequest;
use App\Models\Lesson;
use App\Models\Tag;
use App\Models\Topic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LessonController extends Controller
{
    use InteractsWithAdminCrud;

    public function index(Request $request): View|JsonResponse
    {
        $query = Lesson::query()->latest('updated_at')->with('topic.chapter.subject');
        $records = $this->applyIndexFilters($query, $request, ['title_en', 'title_hi', 'slug'])
            ->paginate($this->perPage())
            ->withQueryString();

        if ($request->wantsJson()) {
            return $this->respondPaginated($request, $records, __('admin.nav.lessons'), []);
        }

        $rows = $records->getCollection()->map(fn (Lesson $item): array => [
            'primary' => $item->title_en,
            'secondary' => $item->title_hi,
            'cells' => [$item->topic?->chapter?->subject?->name_en ?? '—', $item->slug],
            'status' => $item->status,
            'updated' => $item->updated_at?->diffForHumans() ?? '—',
            'public_url' => $item->status->value === 'published' ? route('lessons.show', $item->slug) : null,
            'edit_url' => route('admin.lessons.edit', $item),
            'delete_url' => route('admin.lessons.destroy', $item),
        ]);

        return view('admin.modules.index', [
            'title' => __('admin.nav.lessons'),
            'headers' => [__('admin.modules.name'), __('admin.modules.parent'), __('admin.modules.slug'), __('admin.modules.status'), __('admin.modules.updated')],
            'records' => $records,
            'rows' => $rows,
            'createUrl' => route('admin.lessons.create'),
            'filterAction' => route('admin.lessons.index'),
            'statusOptions' => $this->statusOptions(),
        ]);
    }

    public function create(): View
    {
        return view('admin.lessons.form', [
            'lesson' => new Lesson(['status' => 'draft', 'content_type' => 'lesson', 'reading_time_minutes' => 5, 'sort_order' => 0]),
            'topics' => $this->topicOptions(),
            'tags' => Tag::query()->orderBy('name_en')->pluck('name_en', 'id'),
            'selectedTags' => [],
            'statusOptions' => $this->statusOptions(),
            'contentTypeOptions' => $this->contentTypeOptions(),
            'isEdit' => false,
        ]);
    }

    public function store(LessonRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $tagIds = $data['tags'] ?? [];
        unset($data['tags']);

        $data['author_id'] = $request->user()?->id;
        if ($data['status'] === ContentStatus::Published->value) {
            $data['published_at'] = now();
        }

        $lesson = Lesson::query()->create($data);
        $lesson->tags()->sync($tagIds);

        return redirect()
            ->route('admin.lessons.index')
            ->with('success', __('admin.actions.created', ['item' => 'Lesson']));
    }

    public function edit(Lesson $lesson): View
    {
        return view('admin.lessons.form', [
            'lesson' => $lesson,
            'topics' => $this->topicOptions(),
            'tags' => Tag::query()->orderBy('name_en')->pluck('name_en', 'id'),
            'selectedTags' => $lesson->tags()->pluck('tags.id')->all(),
            'statusOptions' => $this->statusOptions(),
            'contentTypeOptions' => $this->contentTypeOptions(),
            'isEdit' => true,
        ]);
    }

    public function update(LessonRequest $request, Lesson $lesson): RedirectResponse
    {
        $data = $request->validated();
        $tagIds = $data['tags'] ?? [];
        unset($data['tags']);

        if ($data['status'] === ContentStatus::Published->value && ! $lesson->published_at) {
            $data['published_at'] = now();
        }

        $lesson->update($data);
        $lesson->tags()->sync($tagIds);

        return redirect()
            ->route('admin.lessons.index')
            ->with('success', __('admin.actions.updated', ['item' => 'Lesson']));
    }

    public function destroy(Lesson $lesson): RedirectResponse
    {
        $lesson->delete();

        return redirect()
            ->route('admin.lessons.index')
            ->with('success', __('admin.actions.deleted', ['item' => 'Lesson']));
    }

    /**
     * @return array<int, string>
     */
    private function topicOptions(): array
    {
        return Topic::query()
            ->with('chapter.subject')
            ->ordered()
            ->get()
            ->mapWithKeys(fn (Topic $topic): array => [
                $topic->id => collect([
                    $topic->chapter?->subject?->name_en,
                    $topic->chapter?->title_en,
                    $topic->title_en,
                ])->filter()->implode(' › '),
            ])
            ->all();
    }
}
