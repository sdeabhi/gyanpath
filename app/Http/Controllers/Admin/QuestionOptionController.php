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
        $query = QuestionOption::query()->with('question');
        $records = $this->applyIndexFilters(
            $query,
            $request,
            ['option_en', 'option_hi'],
            hasStatus: false,
            exactFilters: [
                'question_id' => 'question_id',
                'is_correct' => 'is_correct',
            ],
            allowedSorts: ['updated_at', 'sort_order', 'id'],
            defaultSort: 'updated_at',
            defaultDirection: 'desc',
        )
            ->paginate($this->perPage($request))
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
            'filters' => [
                ['name' => 'question_id', 'label' => __('admin.form.question'), 'options' => $this->questionOptions()],
                ['name' => 'is_correct', 'label' => __('admin.modules.correct'), 'options' => ['1' => __('admin.modules.yes'), '0' => __('admin.modules.no')]],
            ],
            'sortOptions' => [
                'updated_at' => __('admin.actions.sort_updated'),
                'sort_order' => __('admin.actions.sort_order_label'),
            ],
            'directionOptions' => $this->sortDirectionOptions(),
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

    public function store(QuestionOptionRequest $request): RedirectResponse|JsonResponse
    {
        $option = QuestionOption::query()->create($request->validated());

        return $this->respondCreated($request, $option, 'admin.question-options.index', __('admin.form.question_option'));
    }

    public function edit(QuestionOption $questionOption): View
    {
        return view('admin.question-options.form', [
            'option' => $questionOption,
            'questions' => $this->questionOptions(),
            'isEdit' => true,
        ]);
    }

    public function update(QuestionOptionRequest $request, QuestionOption $questionOption): RedirectResponse|JsonResponse
    {
        $questionOption->update($request->validated());

        return $this->respondUpdated($request, $questionOption->fresh(), 'admin.question-options.index', __('admin.form.question_option'));
    }

    public function destroy(Request $request, QuestionOption $questionOption): RedirectResponse|JsonResponse
    {
        $questionOption->delete();

        return $this->respondDeleted($request, 'admin.question-options.index', __('admin.form.question_option'));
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
