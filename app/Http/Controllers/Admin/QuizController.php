<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\QuizRequest;
use App\Models\Chapter;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Subject;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuizController extends Controller
{
    use InteractsWithAdminCrud;

    public function index(Request $request): View|JsonResponse
    {
        $query = Quiz::query()->with('subject')->withCount('questions');
        $records = $this->applyIndexFilters(
            $query,
            $request,
            ['title_en', 'title_hi', 'slug'],
            hasStatus: true,
            exactFilters: [
                'subject_id' => 'subject_id',
                'chapter_id' => 'chapter_id',
            ],
            allowedSorts: ['sort_order', 'title_en', 'updated_at', 'id'],
            defaultSort: 'sort_order',
            defaultDirection: 'asc',
        )
            ->paginate($this->perPage($request))
            ->withQueryString();

        if ($request->wantsJson()) {
            return $this->respondPaginated($request, $records, __('admin.nav.quizzes'), []);
        }

        $subjects = Subject::query()->ordered()->pluck('name_en', 'id')->all();

        $rows = $records->getCollection()->map(fn (Quiz $item): array => [
            'primary' => $item->title_en,
            'secondary' => $item->title_hi,
            'cells' => [$item->subject?->name_en ?? '—', (string) $item->questions_count],
            'status' => $item->status,
            'updated' => $item->updated_at?->diffForHumans() ?? '—',
            'public_url' => $item->status->value === 'published' ? route('quizzes.show', $item->slug) : null,
            'edit_url' => route('admin.quizzes.edit', $item),
            'delete_url' => route('admin.quizzes.destroy', $item),
        ]);

        return view('admin.modules.index', [
            'title' => __('admin.nav.quizzes'),
            'headers' => [__('admin.modules.name'), __('admin.nav.subjects'), __('admin.nav.questions'), __('admin.modules.status'), __('admin.modules.updated')],
            'records' => $records,
            'rows' => $rows,
            'createUrl' => route('admin.quizzes.create'),
            'filterAction' => route('admin.quizzes.index'),
            'statusOptions' => $this->statusOptions(),
            'filters' => [
                ['name' => 'subject_id', 'label' => __('admin.form.subject'), 'options' => $subjects],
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
        return view('admin.quizzes.form', [
            'quiz' => new Quiz(['status' => 'draft', 'duration_minutes' => 15, 'total_marks' => 10, 'passing_score' => 4, 'sort_order' => 0]),
            'subjects' => Subject::query()->ordered()->pluck('name_en', 'id'),
            'chapters' => $this->chapterOptions(),
            'questions' => Question::query()->latest('id')->get(['id', 'question_en']),
            'selectedQuestions' => [],
            'statusOptions' => $this->statusOptions(),
            'isEdit' => false,
        ]);
    }

    public function store(QuizRequest $request): RedirectResponse|JsonResponse
    {
        $data = $request->validated();
        $questionIds = $data['questions'] ?? [];
        unset($data['questions']);

        if ($data['status'] === ContentStatus::Published->value) {
            $data['published_at'] = now();
        }

        $quiz = DB::transaction(function () use ($data, $questionIds): Quiz {
            $quiz = Quiz::query()->create($data);
            $this->syncQuestions($quiz, $questionIds);

            return $quiz;
        });

        return $this->respondCreated($request, $quiz->loadCount('questions'), 'admin.quizzes.index', __('admin.form.quiz'));
    }

    public function edit(Quiz $quiz): View
    {
        return view('admin.quizzes.form', [
            'quiz' => $quiz,
            'subjects' => Subject::query()->ordered()->pluck('name_en', 'id'),
            'chapters' => $this->chapterOptions(),
            'questions' => Question::query()->latest('id')->get(['id', 'question_en']),
            'selectedQuestions' => $quiz->questions()->pluck('questions.id')->all(),
            'statusOptions' => $this->statusOptions(),
            'isEdit' => true,
        ]);
    }

    public function update(QuizRequest $request, Quiz $quiz): RedirectResponse|JsonResponse
    {
        $data = $request->validated();
        $questionIds = $data['questions'] ?? [];
        unset($data['questions']);

        if ($data['status'] === ContentStatus::Published->value && ! $quiz->published_at) {
            $data['published_at'] = now();
        }

        DB::transaction(function () use ($quiz, $data, $questionIds): void {
            $quiz->update($data);
            $this->syncQuestions($quiz, $questionIds);
        });

        return $this->respondUpdated($request, $quiz->fresh()->loadCount('questions'), 'admin.quizzes.index', __('admin.form.quiz'));
    }

    public function destroy(Request $request, Quiz $quiz): RedirectResponse|JsonResponse
    {
        $quiz->delete();

        return $this->respondDeleted($request, 'admin.quizzes.index', __('admin.form.quiz'));
    }

    /**
     * @param  array<int, int|string>  $questionIds
     */
    private function syncQuestions(Quiz $quiz, array $questionIds): void
    {
        $pivotData = [];

        foreach (array_values($questionIds) as $index => $questionId) {
            $pivotData[(int) $questionId] = [
                'marks' => 1,
                'sort_order' => $index + 1,
            ];
        }

        $quiz->questions()->sync($pivotData);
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
}
