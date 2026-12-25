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
        $query = Question::query()->latest('updated_at')->with('subject')->withCount('options');
        $records = $this->applyIndexFilters($query, $request, ['question_en', 'question_hi'])
            ->paginate($this->perPage())
            ->withQueryString();

        if ($request->wantsJson()) {
            return $this->respondPaginated($request, $records, __('admin.nav.questions'), []);
        }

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

    public function store(QuestionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()?->id;

        Question::query()->create($data);

        return redirect()
            ->route('admin.questions.index')
            ->with('success', __('admin.actions.created', ['item' => 'Question']));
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

    public function update(QuestionRequest $request, Question $question): RedirectResponse
    {
        $question->update($request->validated());

        return redirect()
            ->route('admin.questions.index')
            ->with('success', __('admin.actions.updated', ['item' => 'Question']));
    }

    public function destroy(Question $question): RedirectResponse
    {
        $question->delete();

        return redirect()
            ->route('admin.questions.index')
            ->with('success', __('admin.actions.deleted', ['item' => 'Question']));
    }

    /**
     * @return array<string, string>
     */
    private function difficultyOptions(): array
    {
        return [
            'easy' => 'Easy',
            'medium' => 'Medium',
            'hard' => 'Hard',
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
