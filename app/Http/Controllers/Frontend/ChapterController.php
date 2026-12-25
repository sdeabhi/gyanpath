<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Subject;
use App\Services\Content\NavigationService;
use App\Support\SeoMeta;
use Illuminate\View\View;

class ChapterController extends Controller
{
    public function show(Subject $subject, Chapter $chapter, NavigationService $navigation): View
    {
        abort_unless(
            $subject->status->value === 'published'
            && $chapter->subject_id === $subject->id
            && $chapter->status->value === 'published',
            404
        );

        $categories = $navigation->getPublishedNavigation();

        $subject->load([
            'chapters' => fn ($q) => $q->published()->ordered()->with([
                'topics' => fn ($tq) => $tq->published()->ordered()->with([
                    'lessons' => fn ($lq) => $lq->published()->ordered(),
                ]),
            ]),
            'quizzes' => fn ($q) => $q->published()->ordered(),
        ]);

        $topics = $chapter->topics()
            ->published()
            ->ordered()
            ->with(['lessons' => fn ($q) => $q->published()->ordered()])
            ->get();

        $seo = new SeoMeta(
            title: $chapter->localized('meta_title') ?: "{$chapter->title} - {$subject->name}",
            description: $chapter->localized('meta_description') ?: ($chapter->description ?? ''),
        );

        return view('frontend.chapters.show', compact('subject', 'chapter', 'topics', 'categories', 'seo'));
    }
}
