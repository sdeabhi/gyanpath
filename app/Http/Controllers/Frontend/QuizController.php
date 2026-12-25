<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Services\Content\NavigationService;
use App\Services\Quiz\QuizService;
use App\Support\PaginationHelper;
use App\Support\SeoMeta;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(Request $request, QuizService $quizService, NavigationService $navigation): View
    {
        $categories = $navigation->getPublishedNavigation();
        $quizzes = $quizService->getPublishedQuizzes(PaginationHelper::perPage($request, 'quizzes'), $request);

        $seo = new SeoMeta(
            title: __('nav.quizzes'),
            description: __('messages.seo.quizzes_description'),
        );

        return view('frontend.quizzes.index', compact('quizzes', 'categories', 'seo'));
    }

    public function show(Quiz $quiz, NavigationService $navigation): View
    {
        abort_unless($quiz->status->value === 'published', 404);

        $quiz->load([
            'subject',
            'questions' => fn ($q) => $q->published()->with('options'),
        ]);

        if ($quiz->subject) {
            $quiz->subject->load([
                'chapters' => fn ($q) => $q->published()->ordered()->with([
                    'topics' => fn ($tq) => $tq->published()->ordered()->with([
                        'lessons' => fn ($lq) => $lq->published()->ordered(),
                    ]),
                ]),
                'quizzes' => fn ($q) => $q->published()->ordered(),
            ]);
        }
        $categories = $navigation->getPublishedNavigation();

        $seo = new SeoMeta(
            title: $quiz->localized('meta_title') ?: $quiz->title,
            description: $quiz->localized('meta_description') ?: ($quiz->description ?? ''),
        );

        return view('frontend.quizzes.show', compact('quiz', 'categories', 'seo'));
    }
}
