<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

class RobotsController extends Controller
{
    public function __invoke(): Response
    {
        if (! app()->isProduction()) {
            $content = implode("\n", [
                'User-agent: *',
                'Disallow: /',
                '',
            ]);
        } else {
            $content = implode("\n", [
                'User-agent: *',
                'Allow: /',
                'Disallow: /admin/',
                'Disallow: /api/',
                'Disallow: /search',
                '',
                'Sitemap: '.route('sitemap'),
                '',
            ]);
        }

        return response($content, 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
