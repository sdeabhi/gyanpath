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
                ['label' => __('admin.platform.xml_sitemap'), 'value' => route('sitemap')],
                ['label' => __('admin.platform.robots_txt'), 'value' => url('/robots.txt')],
                ['label' => __('admin.platform.default_indexing'), 'value' => app()->isProduction() ? 'index, follow' : 'noindex, nofollow (non-production)'],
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
                ['label' => __('admin.platform.filesystem_disk'), 'value' => (string) config('filesystems.default')],
                ['label' => __('admin.platform.public_path'), 'value' => 'storage/app/public'],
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
                'meta' => strtoupper($code).($code === config('app.locale') ? ' · '.__('admin.platform.default_suffix') : ''),
            ];
        }

        return view('admin.modules.platform', [
            'title' => __('admin.nav.localization'),
            'subtitle' => __('admin.modules.localization_subtitle'),
            'cards' => $cards,
            'emptyMessage' => null,
            'details' => [
                ['label' => __('admin.platform.app_locale'), 'value' => (string) config('app.locale')],
                ['label' => __('admin.platform.fallback_locale'), 'value' => (string) config('app.fallback_locale')],
                ['label' => __('admin.platform.translation_files'), 'value' => 'lang/en/, lang/hi/'],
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
                ['label' => __('admin.platform.app_name'), 'value' => (string) config('app.name')],
                ['label' => __('admin.platform.environment'), 'value' => (string) config('app.env')],
                ['label' => __('admin.platform.timezone'), 'value' => (string) config('app.timezone')],
                ['label' => __('admin.platform.db_driver'), 'value' => (string) config('database.default')],
                ['label' => __('admin.platform.cache_store'), 'value' => (string) config('cache.default')],
                ['label' => __('admin.platform.session_driver'), 'value' => (string) config('session.driver')],
            ],
        ]);
    }
}
