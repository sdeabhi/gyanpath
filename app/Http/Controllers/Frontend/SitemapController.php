<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\Subject;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $categories = Category::query()->published()->ordered()->get(['slug', 'updated_at']);
        $subjects = Subject::query()->published()->ordered()->get(['slug', 'updated_at']);
        $lessons = Lesson::query()->published()->ordered()->get(['slug', 'updated_at']);
        $quizzes = Quiz::query()->published()->ordered()->get(['slug', 'updated_at']);

        return response()
            ->view('frontend.sitemap', compact('categories', 'subjects', 'lessons', 'quizzes'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
