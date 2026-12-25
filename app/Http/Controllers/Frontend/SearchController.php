<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\SearchRequest;
use App\Models\Lesson;
use App\Models\Subject;
use App\Services\Content\NavigationService;
use App\Support\PaginationHelper;
use App\Support\SeoMeta;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __invoke(SearchRequest $request, NavigationService $navigation): View
    {
        $query = trim((string) $request->validated('q', ''));
        $categories = $navigation->getPublishedNavigation();

        $subjects = collect();
        $lessons = collect();

        if ($query !== '') {
            $subjects = Subject::query()
                ->published()
                ->where(function ($builder) use ($query): void {
                    $builder->where('name_en', 'like', "%{$query}%")
                        ->orWhere('name_hi', 'like', "%{$query}%");
                })
                ->ordered()
                ->limit(10)
                ->get();

            $lessonQuery = Lesson::query()
                ->published()
                ->where(function ($builder) use ($query): void {
                    $builder->where('title_en', 'like', "%{$query}%")
                        ->orWhere('title_hi', 'like', "%{$query}%")
                        ->orWhere('summary_en', 'like', "%{$query}%")
                        ->orWhere('summary_hi', 'like', "%{$query}%");
                })
                ->with('topic.chapter.subject')
                ->ordered();

            $lessons = PaginationHelper::paginate($lessonQuery, $request, 'search');
        }

        $seo = new SeoMeta(
            title: $query !== '' ? __('messages.search_results_for', ['query' => $query]) : __('nav.search'),
            description: __('messages.seo.search_description'),
            robots: 'noindex, follow',
        );

        return view('frontend.search.index', compact('query', 'subjects', 'lessons', 'categories', 'seo'));
    }
}
