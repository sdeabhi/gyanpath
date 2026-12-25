<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Subject;
use App\Services\Content\NavigationService;
use App\Support\SeoMeta;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(NavigationService $navigation): View
    {
        $categories = $navigation->getPublishedNavigation();

        $featuredSubjects = Subject::query()
            ->published()
            ->ordered()
            ->with('category')
            ->withCount(['chapters' => fn ($query) => $query->published()])
            ->limit(8)
            ->get();

        $recentLessons = Lesson::query()
            ->published()
            ->latest('published_at')
            ->with('topic.chapter.subject')
            ->limit(4)
            ->get();

        $popularTags = [
            'UP GK Ancient History',
            'Coding-Decoding',
            'Indian Constitution',
            'Percentage Formulas',
            'Full Forms',
        ];

        $exams = [
            ['title' => 'SSC Exams', 'subtitle' => 'CGL, CHSL, MTS'],
            ['title' => 'Railway Exams', 'subtitle' => 'RRB NTPC, Group D'],
            ['title' => 'Banking Exams', 'subtitle' => 'IBPS PO, Clerk, SBI'],
            ['title' => 'UP Police', 'subtitle' => 'Constable, SI'],
            ['title' => 'UPSSSC', 'subtitle' => 'PET, Lekhpal, VDO'],
            ['title' => 'Bihar Police', 'subtitle' => 'BPSC, CSBC'],
            ['title' => 'State Govt', 'subtitle' => 'PCS & Clerical'],
        ];

        $practiceCards = [
            [
                'badge' => 'Updated Daily',
                'title' => 'Daily MCQ Challenge',
                'description' => '15 mixed questions on Current Affairs & Static GK.',
                'ctaLabel' => 'Start Challenge',
                'ctaHref' => route('quizzes.index'),
                'primary' => true,
            ],
            [
                'badge' => 'Bilingual (EN / HI)',
                'title' => 'General Knowledge Questions',
                'description' => 'History, Geography, Polity & UP/Bihar Special.',
                'ctaLabel' => 'Practice GK',
                'ctaHref' => route('subjects.show', 'general-knowledge'),
                'primary' => false,
            ],
            [
                'badge' => 'Speed Builder',
                'title' => 'Reasoning Practice',
                'description' => 'Number Series, Analogy, Syllogism & Puzzles.',
                'ctaLabel' => 'Practice Reasoning',
                'ctaHref' => route('subjects.show', 'reasoning'),
                'primary' => false,
            ],
            [
                'badge' => 'Step-by-Step Solutions',
                'title' => 'Mathematics Practice',
                'description' => 'Arithmetic & Advance Maths with shortcut methods.',
                'ctaLabel' => 'Practice Maths',
                'ctaHref' => route('subjects.show', 'mathematics'),
                'primary' => false,
            ],
        ];

        $features = [
            ['icon' => 'account_tree', 'title' => 'Structured Learning', 'description' => 'Subject → Chapter → Topic hierarchy for zero confusion.'],
            ['icon' => 'auto_stories', 'title' => 'Easy Explanations', 'description' => 'Clear English & Hindi notes built for fast revision.'],
            ['icon' => 'checklist', 'title' => 'Topic-Wise Study', 'description' => 'Mark completed topics and track syllabus coverage.'],
            ['icon' => 'fact_check', 'title' => 'Practice Questions', 'description' => 'Instant MCQ feedback with detailed explanations.'],
            ['icon' => 'bolt', 'title' => 'Free & Lightweight', 'description' => 'Loads rapidly on Android phones and slow networks.'],
        ];

        $seo = new SeoMeta(
            title: __('messages.seo.home_title'),
            description: __('messages.seo.home_description'),
        );

        return view('frontend.home', compact(
            'categories',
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
