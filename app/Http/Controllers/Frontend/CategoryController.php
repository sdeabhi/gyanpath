<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\Content\NavigationService;
use App\Support\SeoMeta;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(NavigationService $navigation): View
    {
        $categories = $navigation->getPublishedNavigation();

        $seo = new SeoMeta(
            title: __('nav.categories'),
            description: __('messages.seo.categories_description'),
        );

        return view('frontend.categories.index', compact('categories', 'seo'));
    }

    public function show(Category $category, NavigationService $navigation): View
    {
        abort_unless($category->status->value === 'published', 404);

        $categories = $navigation->getPublishedNavigation();
        $subjects = $category->subjects()->published()->ordered()->get();

        $seo = new SeoMeta(
            title: $category->localized('meta_title') ?: $category->name,
            description: $category->localized('meta_description') ?: ($category->description ?? ''),
        );

        return view('frontend.categories.show', compact('category', 'subjects', 'categories', 'seo'));
    }
}
