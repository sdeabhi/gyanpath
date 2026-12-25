<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Subject;
use App\Services\Content\NavigationService;
use App\Support\SeoMeta;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(Request $request, NavigationService $navigation): View
    {
        $categories = $navigation->getPublishedNavigation();
        $activeCategorySlug = trim((string) $request->query('category', ''));
        $search = trim((string) $request->query('q', ''));

        $query = Subject::query()
            ->published()
            ->ordered()
            ->with('category')
            ->withCount(['chapters' => fn ($builder) => $builder->published()]);

        $activeCategory = null;
        if ($activeCategorySlug !== '') {
            $activeCategory = $categories->firstWhere('slug', $activeCategorySlug);
            if ($activeCategory) {
                $query->where('category_id', $activeCategory->id);
            }
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('name_en', 'like', "%{$search}%")
                    ->orWhere('name_hi', 'like', "%{$search}%")
                    ->orWhere('description_en', 'like', "%{$search}%")
                    ->orWhere('description_hi', 'like', "%{$search}%");
            });
        }

        $subjects = $query->get();

        $seo = new SeoMeta(
            title: $activeCategory ? "{$activeCategory->name} Subjects" : __('nav.all_subjects'),
            description: __('messages.seo.categories_description'),
            canonical: route('subjects.index'),
        );

        return view('frontend.subjects.index', compact(
            'categories',
            'subjects',
            'activeCategory',
            'activeCategorySlug',
            'search',
            'seo',
        ));
    }

    public function show(Subject $subject, NavigationService $navigation): View
    {
        abort_unless($subject->status->value === 'published', 404);

        $categories = $navigation->getPublishedNavigation();

        $chapters = $subject->chapters()
            ->published()
            ->ordered()
            ->with(['topics' => function ($query): void {
                $query->published()->ordered()->with(['lessons' => function ($q): void {
                    $q->published()->ordered();
                }]);
            }])
            ->get();

        $subject->setRelation('chapters', $chapters);

        $allLessons = $chapters->flatMap(fn ($chapter) => $chapter->topics->flatMap->lessons);
        $firstLesson = $allLessons->first();

        $stats = [
            'chapters' => $chapters->count(),
            'lessons' => $allLessons->count(),
            'topics' => $chapters->sum(fn ($chapter) => $chapter->topics->count()),
            'minutes' => $allLessons->sum('reading_time_minutes'),
        ];

        $relatedQuizzes = Quiz::query()
            ->published()
            ->where('subject_id', $subject->id)
            ->ordered()
            ->withCount('questions')
            ->limit(4)
            ->get();

        $subject->setRelation('quizzes', $relatedQuizzes);

        $seo = new SeoMeta(
            title: $subject->localized('meta_title') ?: "{$subject->name} Tutorial",
            description: $subject->localized('meta_description') ?: ($subject->description ?? ''),
        );

        return view('frontend.subjects.show', compact(
            'subject',
            'chapters',
            'stats',
            'firstLesson',
            'relatedQuizzes',
            'categories',
            'seo',
        ));
    }
}
