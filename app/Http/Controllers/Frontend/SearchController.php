<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\SearchRequest;
use App\Models\Lesson;
use App\Models\Subject;
use App\Services\Content\NavigationService;
use App\Support\PaginationHelper;
use App\Support\SeoMeta;
use App\Support\SqlHelper;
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
                    SqlHelper::whereLike($builder, 'name_en', $query);
                    SqlHelper::whereLike($builder, 'name_hi', $query, or: true);
                })
                ->ordered()
                ->limit(10)
                ->get();

            $lessonQuery = Lesson::query()
                ->published()
                ->where(function ($builder) use ($query): void {
                    SqlHelper::whereLike($builder, 'title_en', $query);
                    SqlHelper::whereLike($builder, 'title_hi', $query, or: true);
                    SqlHelper::whereLike($builder, 'summary_en', $query, or: true);
                    SqlHelper::whereLike($builder, 'summary_hi', $query, or: true);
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
