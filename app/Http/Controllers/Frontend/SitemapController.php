<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\Subject;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        if (! app()->isProduction()) {
            return response('Sitemap is disabled in non-production environments.', 404)
                ->header('Content-Type', 'text/plain; charset=UTF-8')
                ->header('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');
        }

        $categories = Category::query()->published()->ordered()->get(['slug', 'updated_at']);
        $subjects = Subject::query()->published()->ordered()->get(['slug', 'updated_at']);
        $chapters = Chapter::query()
            ->published()
            ->whereHas('subject', fn ($query) => $query->published())
            ->with('subject:id,slug')
            ->ordered()
            ->get(['id', 'subject_id', 'slug', 'updated_at']);
        $lessons = Lesson::query()->published()->ordered()->get(['slug', 'updated_at']);
        $quizzes = Quiz::query()->published()->ordered()->get(['slug', 'updated_at']);

        return response()
            ->view('frontend.sitemap', compact('categories', 'subjects', 'chapters', 'lessons', 'quizzes'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
