<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\Page;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Subject;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $breakdown = [
            $this->summarizeStatus(Category::class, 'admin.nav.categories', 'admin.categories.index', 'folder'),
            $this->summarizeStatus(Subject::class, 'admin.nav.subjects', 'admin.subjects.index', 'menu_book'),
            $this->summarizeStatus(Chapter::class, 'admin.nav.chapters', 'admin.chapters.index', 'auto_stories'),
            $this->summarizeStatus(Topic::class, 'admin.nav.topics', 'admin.topics.index', 'topic'),
            $this->summarizeStatus(Lesson::class, 'admin.nav.lessons', 'admin.lessons.index', 'article'),
            $this->summarizeStatus(Question::class, 'admin.nav.questions', 'admin.questions.index', 'help'),
            $this->summarizeStatus(Quiz::class, 'admin.nav.quizzes', 'admin.quizzes.index', 'quiz'),
            $this->summarizeStatus(Page::class, 'admin.nav.pages', 'admin.pages.index', 'description'),
        ];

        $totalUsers = User::query()->count();
        $activeUsers = User::query()->where('is_active', true)->count();

        $kpiCards = array_map(fn (array $row): array => [
            'label' => __($row['label']),
            'value' => $row['total'],
            'icon' => $row['icon'],
            'meta' => __('admin.dashboard.total_published', ['count' => $row['published']]),
            'href' => route($row['route']),
        ], $breakdown);

        $kpiCards[] = [
            'label' => __('admin.nav.users'),
            'value' => $totalUsers,
            'icon' => 'group',
            'meta' => __('admin.dashboard.active_users', ['count' => $activeUsers]),
            'href' => route('admin.users.index'),
        ];

        $recentLessons = Lesson::query()
            ->latest('updated_at')
            ->with('topic.chapter.subject')
            ->limit(5)
            ->get();

        $recentQuizzes = Quiz::query()
            ->latest('updated_at')
            ->with('subject')
            ->withCount('questions')
            ->limit(5)
            ->get();

        $systemInfo = [
            ['label' => __('admin.dashboard.laravel_version'), 'value' => app()->version()],
            ['label' => __('admin.dashboard.php_version'), 'value' => PHP_VERSION],
            ['label' => __('admin.dashboard.env'), 'value' => strtoupper((string) config('app.env'))],
            ['label' => __('admin.dashboard.timezone'), 'value' => (string) config('app.timezone')],
            ['label' => __('admin.dashboard.locale'), 'value' => strtoupper(app()->getLocale())],
        ];

        return view('admin.dashboard.index', compact(
            'kpiCards',
            'breakdown',
            'recentLessons',
            'recentQuizzes',
            'systemInfo',
        ));
    }

    /**
     * @param  class-string<Model>  $modelClass
     * @return array{label: string, route: string, icon: string, total: int, published: int, draft: int, archived: int}
     */
    private function summarizeStatus(string $modelClass, string $label, string $route, string $icon): array
    {
        $counts = $modelClass::query()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $published = (int) ($counts->get(ContentStatus::Published->value) ?? 0);
        $draft = (int) ($counts->get(ContentStatus::Draft->value) ?? 0);
        $archived = (int) ($counts->get(ContentStatus::Archived->value) ?? 0);

        return [
            'label' => $label,
            'route' => $route,
            'icon' => $icon,
            'total' => $published + $draft + $archived,
            'published' => $published,
            'draft' => $draft,
            'archived' => $archived,
        ];
    }
}
