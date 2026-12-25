<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingRequest;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * @var array<string, array{group: string, type: string}>
     */
    private const DEFINITIONS = [
        'site_tagline' => ['group' => 'branding', 'type' => 'text'],
        'hero_headline' => ['group' => 'branding', 'type' => 'text'],
        'hero_badge' => ['group' => 'branding', 'type' => 'text'],
        'footer_about' => ['group' => 'branding', 'type' => 'textarea'],
        'contact_email' => ['group' => 'branding', 'type' => 'email'],
        'home_featured_subjects_count' => ['group' => 'homepage', 'type' => 'integer'],
        'home_recent_lessons_count' => ['group' => 'homepage', 'type' => 'integer'],
        'ads_enabled' => ['group' => 'homepage', 'type' => 'boolean'],
        'default_meta_description' => ['group' => 'seo', 'type' => 'textarea'],
        'announcement_enabled' => ['group' => 'announcement', 'type' => 'boolean'],
        'announcement_text' => ['group' => 'announcement', 'type' => 'text'],
        'announcement_url' => ['group' => 'announcement', 'type' => 'url'],
    ];

    public function index(Request $request): View|JsonResponse
    {
        $stored = SiteSetting::query()
            ->get(['key', 'group', 'type', 'value_en', 'value_hi'])
            ->keyBy('key');

        if ($request->wantsJson()) {
            $payload = [];
            foreach (self::DEFINITIONS as $key => $meta) {
                $row = $stored->get($key);
                $payload[$key] = [
                    'group' => $meta['group'],
                    'type' => $meta['type'],
                    'value_en' => $row?->value_en ?? '',
                    'value_hi' => $row?->value_hi ?? '',
                ];
            }

            return response()->json(['data' => $payload]);
        }

        $values = [];
        foreach (self::DEFINITIONS as $key => $meta) {
            $row = $stored->get($key);
            $values[$key] = [
                'value_en' => $row?->value_en ?? '',
                'value_hi' => $row?->value_hi ?? '',
            ];
        }

        return view('admin.settings.index', [
            'values' => $values,
            'runtime' => [
                ['label' => __('admin.platform.app_name'), 'value' => (string) config('app.name')],
                ['label' => __('admin.platform.environment'), 'value' => strtoupper((string) config('app.env'))],
                ['label' => __('admin.platform.timezone'), 'value' => (string) config('app.timezone')],
                ['label' => __('admin.platform.db_driver'), 'value' => (string) config('database.default')],
                ['label' => __('admin.platform.cache_store'), 'value' => (string) config('cache.default')],
                ['label' => __('admin.platform.session_driver'), 'value' => (string) config('session.driver')],
            ],
        ]);
    }

    public function update(SettingRequest $request): RedirectResponse|JsonResponse
    {
        $incoming = (array) $request->validated('settings', []);

        DB::transaction(function () use ($incoming): void {
            foreach (self::DEFINITIONS as $key => $meta) {
                $entry = $incoming[$key] ?? [];
                $valueEn = $meta['type'] === 'boolean'
                    ? (! empty($entry['value_en']) ? '1' : '0')
                    : (isset($entry['value_en']) ? trim((string) $entry['value_en']) : '');
                $valueHi = in_array($meta['type'], ['boolean', 'integer', 'email', 'url'], true)
                    ? $valueEn
                    : (isset($entry['value_hi']) ? trim((string) $entry['value_hi']) : '');

                SiteSetting::query()->updateOrCreate(
                    ['key' => $key],
                    [
                        'group' => $meta['group'],
                        'type' => $meta['type'],
                        'value_en' => $valueEn,
                        'value_hi' => $valueHi,
                    ]
                );
            }
        });

        SiteSetting::clearCache();

        Log::info('Admin updated site settings', [
            'actor_id' => $request->user()?->id,
            'keys' => array_keys($incoming),
            'ip' => $request->ip(),
        ]);

        $message = __('admin.settings.saved');

        if ($request->wantsJson()) {
            return response()->json(['message' => $message, 'data' => SiteSetting::allCached()]);
        }

        return redirect()->route('admin.settings.index')->with('success', $message);
    }
}
