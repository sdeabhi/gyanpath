<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\Subject;
use Illuminate\View\View;

class ModuleController extends Controller
{
    public function seo(): View
    {
        $rows = [
            ['label' => __('admin.nav.categories'), 'value' => Category::query()->whereNotNull('meta_title_en')->count().' / '.Category::query()->count(), 'icon' => 'folder', 'meta' => __('admin.modules.seo_meta_ready')],
            ['label' => __('admin.nav.subjects'), 'value' => Subject::query()->whereNotNull('meta_title_en')->count().' / '.Subject::query()->count(), 'icon' => 'menu_book', 'meta' => __('admin.modules.seo_meta_ready')],
            ['label' => __('admin.nav.chapters'), 'value' => Chapter::query()->whereNotNull('meta_title_en')->count().' / '.Chapter::query()->count(), 'icon' => 'auto_stories', 'meta' => __('admin.modules.seo_meta_ready')],
            ['label' => __('admin.nav.lessons'), 'value' => Lesson::query()->whereNotNull('meta_title_en')->count().' / '.Lesson::query()->count(), 'icon' => 'article', 'meta' => __('admin.modules.seo_meta_ready')],
            ['label' => __('admin.nav.quizzes'), 'value' => Quiz::query()->whereNotNull('meta_title_en')->count().' / '.Quiz::query()->count(), 'icon' => 'quiz', 'meta' => __('admin.modules.seo_meta_ready')],
        ];

        return view('admin.modules.platform', [
            'title' => __('admin.nav.seo'),
            'subtitle' => __('admin.modules.seo_subtitle'),
            'cards' => $rows,
            'emptyMessage' => null,
            'details' => [
                ['label' => 'XML Sitemap', 'value' => route('sitemap')],
                ['label' => 'Robots.txt', 'value' => url('/robots.txt')],
                ['label' => 'Default Indexing', 'value' => 'index, follow'],
            ],
        ]);
    }

    public function media(): View
    {
        return view('admin.modules.platform', [
            'title' => __('admin.nav.media'),
            'subtitle' => __('admin.modules.media_subtitle'),
            'cards' => [],
            'emptyMessage' => __('admin.modules.media_empty'),
            'details' => [
                ['label' => 'Filesystem Disk', 'value' => (string) config('filesystems.default')],
                ['label' => 'Public Path', 'value' => 'storage/app/public'],
            ],
        ]);
    }

    public function localization(): View
    {
        $locales = config('gyanpath.locales', []);
        $cards = [];

        foreach ($locales as $code => $meta) {
            $cards[] = [
                'label' => $meta['name'] ?? strtoupper($code),
                'value' => $meta['native'] ?? strtoupper($code),
                'icon' => 'translate',
                'meta' => strtoupper($code).($code === config('app.locale') ? ' · Default' : ''),
            ];
        }

        return view('admin.modules.platform', [
            'title' => __('admin.nav.localization'),
            'subtitle' => __('admin.modules.localization_subtitle'),
            'cards' => $cards,
            'emptyMessage' => null,
            'details' => [
                ['label' => 'App Locale', 'value' => (string) config('app.locale')],
                ['label' => 'Fallback Locale', 'value' => (string) config('app.fallback_locale')],
                ['label' => 'Translation Files', 'value' => 'lang/en/, lang/hi/'],
            ],
        ]);
    }

    public function settings(): View
    {
        return view('admin.modules.platform', [
            'title' => __('admin.nav.settings'),
            'subtitle' => __('admin.modules.settings_subtitle'),
            'cards' => [],
            'emptyMessage' => null,
            'details' => [
                ['label' => 'Application Name', 'value' => (string) config('app.name')],
                ['label' => 'Environment', 'value' => (string) config('app.env')],
                ['label' => 'Timezone', 'value' => (string) config('app.timezone')],
                ['label' => 'Default DB Driver', 'value' => (string) config('database.default')],
                ['label' => 'Cache Store', 'value' => (string) config('cache.default')],
                ['label' => 'Session Driver', 'value' => (string) config('session.driver')],
            ],
        ]);
    }
}
