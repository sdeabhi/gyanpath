<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Subject;
use App\Services\Content\NavigationService;
use App\Support\SeoMeta;
use Illuminate\View\View;

class SubjectController extends Controller
{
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
