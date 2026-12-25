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
use Illuminate\View\View;

class QuizController extends Controller
{
    use InteractsWithAdminCrud;

    public function index(Request $request): View|JsonResponse
    {
        $query = Quiz::query()->ordered()->with('subject')->withCount('questions');
        $records = $this->applyIndexFilters($query, $request, ['title_en', 'title_hi', 'slug'])
            ->paginate($this->perPage())
            ->withQueryString();

        if ($request->wantsJson()) {
            return $this->respondPaginated($request, $records, __('admin.nav.quizzes'), []);
        }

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

    public function store(QuizRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $questionIds = $data['questions'] ?? [];
        unset($data['questions']);

        if ($data['status'] === ContentStatus::Published->value) {
            $data['published_at'] = now();
        }

        $quiz = Quiz::query()->create($data);
        $this->syncQuestions($quiz, $questionIds);

        return redirect()
            ->route('admin.quizzes.index')
            ->with('success', __('admin.actions.created', ['item' => 'Quiz']));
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

    public function update(QuizRequest $request, Quiz $quiz): RedirectResponse
    {
        $data = $request->validated();
        $questionIds = $data['questions'] ?? [];
        unset($data['questions']);

        if ($data['status'] === ContentStatus::Published->value && ! $quiz->published_at) {
            $data['published_at'] = now();
        }

        $quiz->update($data);
        $this->syncQuestions($quiz, $questionIds);

        return redirect()
            ->route('admin.quizzes.index')
            ->with('success', __('admin.actions.updated', ['item' => 'Quiz']));
    }

    public function destroy(Quiz $quiz): RedirectResponse
    {
        $quiz->delete();

        return redirect()
            ->route('admin.quizzes.index')
            ->with('success', __('admin.actions.deleted', ['item' => 'Quiz']));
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
