<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\QuestionRequest;
use App\Models\Chapter;
use App\Models\Question;
use App\Models\Subject;
use App\Models\Topic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuestionController extends Controller
{
    use InteractsWithAdminCrud;

    public function index(Request $request): View|JsonResponse
    {
        $query = Question::query()->with('subject')->withCount('options');
        $records = $this->applyIndexFilters(
            $query,
            $request,
            ['question_en', 'question_hi'],
            hasStatus: true,
            exactFilters: [
                'subject_id' => 'subject_id',
                'chapter_id' => 'chapter_id',
                'topic_id' => 'topic_id',
                'difficulty' => 'difficulty',
            ],
            allowedSorts: ['updated_at', 'id', 'difficulty'],
            defaultSort: 'updated_at',
            defaultDirection: 'desc',
        )
            ->paginate($this->perPage($request))
            ->withQueryString();

        if ($request->wantsJson()) {
            return $this->respondPaginated($request, $records, __('admin.nav.questions'), []);
        }

        $subjects = Subject::query()->ordered()->pluck('name_en', 'id')->all();

        $rows = $records->getCollection()->map(fn (Question $item): array => [
            'primary' => str($item->question_en)->limit(80)->toString(),
            'secondary' => $item->question_hi ? str($item->question_hi)->limit(80)->toString() : null,
            'cells' => [$item->subject?->name_en ?? '—', (string) $item->options_count],
            'status' => $item->status,
            'updated' => $item->updated_at?->diffForHumans() ?? '—',
            'public_url' => null,
            'edit_url' => route('admin.questions.edit', $item),
            'delete_url' => route('admin.questions.destroy', $item),
        ]);

        return view('admin.modules.index', [
            'title' => __('admin.nav.questions'),
            'headers' => [__('admin.modules.name'), __('admin.nav.subjects'), __('admin.nav.question_options'), __('admin.modules.status'), __('admin.modules.updated')],
            'records' => $records,
            'rows' => $rows,
            'createUrl' => route('admin.questions.create'),
            'filterAction' => route('admin.questions.index'),
            'statusOptions' => $this->statusOptions(),
            'filters' => [
                ['name' => 'subject_id', 'label' => __('admin.form.subject'), 'options' => $subjects],
                ['name' => 'chapter_id', 'label' => __('admin.form.chapter'), 'options' => $this->chapterOptions()],
                ['name' => 'topic_id', 'label' => __('admin.form.topic'), 'options' => $this->topicOptions()],
                ['name' => 'difficulty', 'label' => __('admin.form.difficulty'), 'options' => $this->difficultyOptions()],
            ],
            'sortOptions' => [
                'updated_at' => __('admin.actions.sort_updated'),
                'difficulty' => __('admin.form.difficulty'),
                'id' => __('admin.actions.sort_newest'),
            ],
            'directionOptions' => $this->sortDirectionOptions(),
        ]);
    }

    public function create(): View
    {
        return view('admin.questions.form', [
            'question' => new Question(['status' => 'draft', 'difficulty' => 'medium']),
            'subjects' => Subject::query()->ordered()->pluck('name_en', 'id'),
            'chapters' => $this->chapterOptions(),
            'topics' => $this->topicOptions(),
            'difficultyOptions' => $this->difficultyOptions(),
            'statusOptions' => $this->statusOptions(),
            'isEdit' => false,
        ]);
    }

    public function store(QuestionRequest $request): RedirectResponse|JsonResponse
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()?->id;

        $question = Question::query()->create($data);

        return $this->respondCreated($request, $question, 'admin.questions.index', __('admin.form.question'));
    }

    public function edit(Question $question): View
    {
        return view('admin.questions.form', [
            'question' => $question,
            'subjects' => Subject::query()->ordered()->pluck('name_en', 'id'),
            'chapters' => $this->chapterOptions(),
            'topics' => $this->topicOptions(),
            'difficultyOptions' => $this->difficultyOptions(),
            'statusOptions' => $this->statusOptions(),
            'isEdit' => true,
        ]);
    }

    public function update(QuestionRequest $request, Question $question): RedirectResponse|JsonResponse
    {
        $question->update($request->validated());

        return $this->respondUpdated($request, $question->fresh(), 'admin.questions.index', __('admin.form.question'));
    }

    public function destroy(Request $request, Question $question): RedirectResponse|JsonResponse
    {
        $question->delete();

        return $this->respondDeleted($request, 'admin.questions.index', __('admin.form.question'));
    }

    /**
     * @return array<string, string>
     */
    private function difficultyOptions(): array
    {
        return [
            'easy' => __('admin.difficulty.easy'),
            'medium' => __('admin.difficulty.medium'),
            'hard' => __('admin.difficulty.hard'),
        ];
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
                $chapter->id => ($chapter->subject ? "{$chapter->subject->name_en} › " : '').$chapter->title_en,
            ])
            ->all();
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
