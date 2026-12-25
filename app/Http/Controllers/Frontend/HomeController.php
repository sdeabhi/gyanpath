<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\SiteSetting;
use App\Models\Subject;
use App\Models\Tag;
use App\Services\Content\NavigationService;
use App\Support\SeoMeta;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(NavigationService $navigation): View
    {
        $categories = $navigation->getPublishedNavigation();
        $totalSubjects = $categories->flatMap->subjects->count();
        $subjectsLimit = SiteSetting::getInt('home_featured_subjects_count', 8, 1, 24);
        $lessonsLimit = SiteSetting::getInt('home_recent_lessons_count', 4, 1, 20);

        $featuredSubjects = Subject::query()
            ->published()
            ->ordered()
            ->with('category')
            ->withCount(['chapters' => fn ($query) => $query->published()])
            ->limit($subjectsLimit)
            ->get();

        $recentLessons = Lesson::query()
            ->published()
            ->latest('published_at')
            ->with('topic.chapter.subject')
            ->limit($lessonsLimit)
            ->get();

        $popularTags = Tag::query()
            ->whereHas('lessons', fn ($query) => $query->published())
            ->orderBy('name_en')
            ->limit(6)
            ->get()
            ->map(fn (Tag $tag): string => $tag->localized('name'))
            ->values()
            ->all();

        $practiceCards = Quiz::query()
            ->published()
            ->ordered()
            ->with('subject')
            ->withCount('questions')
            ->limit(4)
            ->get()
            ->values()
            ->map(fn (Quiz $quiz, int $index): array => [
                'badge' => $quiz->subject?->name ?? __('nav.quizzes'),
                'title' => $quiz->title,
                'description' => $quiz->description ?: __('messages.questions_count', ['count' => $quiz->questions_count]).' • '.__('messages.duration_minutes', ['minutes' => $quiz->duration_minutes]),
                'ctaLabel' => __('messages.home.start_quiz'),
                'ctaHref' => route('quizzes.show', $quiz->slug),
                'primary' => $index === 0,
            ])
            ->all();

        if (count($practiceCards) < 4) {
            $needed = 4 - count($practiceCards);
            $fallbackSubjects = $featuredSubjects->take($needed)->values();

            foreach ($fallbackSubjects as $subject) {
                $practiceCards[] = [
                    'badge' => $subject->category?->name ?? __('nav.subjects'),
                    'title' => $subject->name,
                    'description' => $subject->description ?: __('messages.view_subject'),
                    'ctaLabel' => __('messages.start_learning'),
                    'ctaHref' => route('subjects.show', $subject->slug),
                    'primary' => empty($practiceCards),
                ];
            }
        }

        $exams = (array) __('messages.home.exams');
        $features = (array) __('messages.home.features');

        $seo = new SeoMeta(
            title: __('messages.seo.home_title'),
            description: __('messages.seo.home_description'),
        );

        return view('frontend.home', compact(
            'categories',
            'totalSubjects',
            'featuredSubjects',
            'recentLessons',
            'popularTags',
            'exams',
            'practiceCards',
            'features',
            'seo',
        ));
    }
}
