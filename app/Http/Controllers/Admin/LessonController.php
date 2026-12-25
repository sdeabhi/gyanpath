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
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LessonController extends Controller
{
    use InteractsWithAdminCrud;

    public function index(Request $request): View|JsonResponse
    {
        $query = Lesson::query()
            ->select([
                'id',
                'topic_id',
                'author_id',
                'slug',
                'content_type',
                'title_en',
                'title_hi',
                'summary_en',
                'summary_hi',
                'meta_title_en',
                'meta_title_hi',
                'meta_description_en',
                'meta_description_hi',
                'reading_time_minutes',
                'status',
                'sort_order',
                'published_at',
                'created_at',
                'updated_at',
            ])
            ->with('topic.chapter.subject');
        $records = $this->applyIndexFilters(
            $query,
            $request,
            ['title_en', 'title_hi', 'slug'],
            hasStatus: true,
            exactFilters: [
                'topic_id' => 'topic_id',
                'content_type' => 'content_type',
            ],
            allowedSorts: ['updated_at', 'sort_order', 'title_en', 'id'],
            defaultSort: 'updated_at',
            defaultDirection: 'desc',
        )
            ->paginate($this->perPage($request))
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
            'filters' => [
                ['name' => 'topic_id', 'label' => __('admin.form.topic'), 'options' => $this->topicOptions()],
                ['name' => 'content_type', 'label' => __('admin.form.content_type'), 'options' => $this->contentTypeOptions()],
            ],
            'sortOptions' => [
                'updated_at' => __('admin.actions.sort_updated'),
                'title_en' => __('admin.actions.sort_name'),
                'sort_order' => __('admin.actions.sort_order_label'),
            ],
            'directionOptions' => $this->sortDirectionOptions(),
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

    public function store(LessonRequest $request): RedirectResponse|JsonResponse
    {
        $data = $request->validated();
        $tagIds = $data['tags'] ?? [];
        unset($data['tags']);

        $data['author_id'] = $request->user()?->id;
        if ($data['status'] === ContentStatus::Published->value) {
            $data['published_at'] = now();
        }

        $lesson = DB::transaction(function () use ($data, $tagIds): Lesson {
            $lesson = Lesson::query()->create($data);
            $lesson->tags()->sync($tagIds);

            return $lesson;
        });

        return $this->respondCreated($request, $lesson->load('tags'), 'admin.lessons.index', __('admin.form.lesson'));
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

    public function update(LessonRequest $request, Lesson $lesson): RedirectResponse|JsonResponse
    {
        $data = $request->validated();
        $tagIds = $data['tags'] ?? [];
        unset($data['tags']);

        if ($data['status'] === ContentStatus::Published->value && ! $lesson->published_at) {
            $data['published_at'] = now();
        }

        DB::transaction(function () use ($lesson, $data, $tagIds): void {
            $lesson->update($data);
            $lesson->tags()->sync($tagIds);
        });

        return $this->respondUpdated($request, $lesson->fresh()->load('tags'), 'admin.lessons.index', __('admin.form.lesson'));
    }

    public function destroy(Request $request, Lesson $lesson): RedirectResponse|JsonResponse
    {
        $lesson->delete();

        return $this->respondDeleted($request, 'admin.lessons.index', __('admin.form.lesson'));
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
