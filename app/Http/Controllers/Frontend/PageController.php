<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\SiteSetting;
use App\Services\Content\NavigationService;
use App\Support\SeoMeta;
use Illuminate\View\View;

class PageController extends Controller
{
    public function show(string $page, NavigationService $navigation): View
    {
        $record = Page::query()
            ->published()
            ->whereRaw('LOWER(slug) = ?', [strtolower($page)])
            ->first();

        abort_unless($record !== null, 404);

        $categories = $navigation->getPublishedNavigation();

        $seo = new SeoMeta(
            title: $record->localized('meta_title') ?: $record->title,
            description: $record->localized('meta_description') ?: $record->description,
        );

        $contactEmail = $record->slug === 'contact'
            ? SiteSetting::getValue('contact_email')
            : null;

        return view('frontend.pages.show', [
            'pageTitle' => $record->title,
            'pageDescription' => $record->description,
            'pageContent' => $record->content,
            'contactEmail' => $contactEmail,
            'categories' => $categories,
            'seo' => $seo,
        ]);
    }
}
