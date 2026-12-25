<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Quiz;
use App\Services\Content\NavigationService;
use App\Support\SeoMeta;
use Illuminate\View\View;

class LessonController extends Controller
{
    public function show(Lesson $lesson, NavigationService $navigation): View
    {
        abort_unless($lesson->status->value === 'published', 404);

        $lesson->load(['topic.chapter.subject', 'tags']);

        $categories = $navigation->getPublishedNavigation();
        $subject = $lesson->topic?->chapter?->subject;
        $chapter = $lesson->topic?->chapter;

        $orderedLessons = collect();
        if ($subject) {
            $subject->load([
                'chapters' => fn ($q) => $q->published()->ordered()->with([
                    'topics' => fn ($tq) => $tq->published()->ordered()->with([
                        'lessons' => fn ($lq) => $lq->published()->ordered(),
                    ]),
                ]),
                'quizzes' => fn ($q) => $q->published()->ordered(),
            ]);

            $orderedLessons = $subject->chapters
                ->flatMap(fn ($ch) => $ch->topics->flatMap->lessons)
                ->values();
        }

        $currentIndex = $orderedLessons->search(fn (Lesson $item) => $item->id === $lesson->id);
        $previousLesson = ($currentIndex !== false && $currentIndex > 0) ? $orderedLessons->get($currentIndex - 1) : null;
        $nextLesson = ($currentIndex !== false && $currentIndex < $orderedLessons->count() - 1) ? $orderedLessons->get($currentIndex + 1) : null;

        $relatedLessons = Lesson::query()
            ->published()
            ->where('topic_id', $lesson->topic_id)
            ->whereKeyNot($lesson->id)
            ->ordered()
            ->limit(6)
            ->get();

        $quickQuestion = Question::query()
            ->published()
            ->where('topic_id', $lesson->topic_id)
            ->with('options')
            ->first();

        $relatedQuiz = $subject
            ? Quiz::query()->published()->where('subject_id', $subject->id)->withCount('questions')->first()
            : null;

        $seo = new SeoMeta(
            title: $lesson->localized('meta_title') ?: $lesson->title,
            description: $lesson->localized('meta_description') ?: ($lesson->summary ?? ''),
            ogType: 'article',
        );

        return view('frontend.lessons.show', compact(
            'lesson',
            'subject',
            'chapter',
            'previousLesson',
            'nextLesson',
            'relatedLessons',
            'quickQuestion',
            'relatedQuiz',
            'categories',
            'seo',
        ));
    }
}
