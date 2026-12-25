<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\QuestionOptionRequest;
use App\Models\Question;
use App\Models\QuestionOption;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuestionOptionController extends Controller
{
    use InteractsWithAdminCrud;

    public function index(Request $request): View|JsonResponse
    {
        $query = QuestionOption::query()->latest('updated_at')->with('question');
        $records = $this->applyIndexFilters($query, $request, ['option_en', 'option_hi'], hasStatus: false)
            ->paginate($this->perPage())
            ->withQueryString();

        if ($request->wantsJson()) {
            return $this->respondPaginated($request, $records, __('admin.nav.question_options'), []);
        }

        $rows = $records->getCollection()->map(fn (QuestionOption $item): array => [
            'primary' => str($item->option_en)->limit(60)->toString(),
            'secondary' => $item->option_hi ? str($item->option_hi)->limit(60)->toString() : null,
            'cells' => [
                $item->question ? str($item->question->question_en)->limit(45)->toString() : '—',
                $item->is_correct ? __('admin.modules.yes') : __('admin.modules.no'),
            ],
            'status' => $item->is_correct ? 'correct' : 'incorrect',
            'updated' => $item->updated_at?->diffForHumans() ?? '—',
            'public_url' => null,
            'edit_url' => route('admin.question-options.edit', $item),
            'delete_url' => route('admin.question-options.destroy', $item),
        ]);

        return view('admin.modules.index', [
            'title' => __('admin.nav.question_options'),
            'headers' => [__('admin.modules.name'), __('admin.nav.questions'), __('admin.modules.correct'), __('admin.modules.status'), __('admin.modules.updated')],
            'records' => $records,
            'rows' => $rows,
            'createUrl' => route('admin.question-options.create'),
            'filterAction' => route('admin.question-options.index'),
            'statusOptions' => null,
        ]);
    }

    public function create(): View
    {
        return view('admin.question-options.form', [
            'option' => new QuestionOption(['is_correct' => false, 'sort_order' => 1]),
            'questions' => $this->questionOptions(),
            'isEdit' => false,
        ]);
    }

    public function store(QuestionOptionRequest $request): RedirectResponse
    {
        QuestionOption::query()->create($request->validated());

        return redirect()
            ->route('admin.question-options.index')
            ->with('success', __('admin.actions.created', ['item' => 'Question Option']));
    }

    public function edit(QuestionOption $questionOption): View
    {
        return view('admin.question-options.form', [
            'option' => $questionOption,
            'questions' => $this->questionOptions(),
            'isEdit' => true,
        ]);
    }

    public function update(QuestionOptionRequest $request, QuestionOption $questionOption): RedirectResponse
    {
        $questionOption->update($request->validated());

        return redirect()
            ->route('admin.question-options.index')
            ->with('success', __('admin.actions.updated', ['item' => 'Question Option']));
    }

    public function destroy(QuestionOption $questionOption): RedirectResponse
    {
        $questionOption->delete();

        return redirect()
            ->route('admin.question-options.index')
            ->with('success', __('admin.actions.deleted', ['item' => 'Question Option']));
    }

    /**
     * @return array<int, string>
     */
    private function questionOptions(): array
    {
        return Question::query()
            ->latest('id')
            ->get(['id', 'question_en'])
            ->mapWithKeys(fn (Question $question): array => [
                $question->id => "#{$question->id} — ".str($question->question_en)->limit(90)->toString(),
            ])
            ->all();
    }
}
