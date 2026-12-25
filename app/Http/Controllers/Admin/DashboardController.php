<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Subject;
use App\Models\Topic;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'categories' => Category::query()->count(),
            'subjects' => Subject::query()->count(),
            'chapters' => Chapter::query()->count(),
            'topics' => Topic::query()->count(),
            'lessons' => Lesson::query()->count(),
            'questions' => Question::query()->count(),
            'quizzes' => Quiz::query()->count(),
        ];

        return view('admin.dashboard.index', compact('stats'));
    }
}
