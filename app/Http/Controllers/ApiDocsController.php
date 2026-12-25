<?php

namespace App\Http\Controllers;

use App\Support\OpenApiSpecBuilder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApiDocsController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeAccess($request);

        return view('api-docs.index', [
            'title' => config('app.name', 'GyanPath').' — Swagger API Docs',
            'specUrl' => route('api.openapi'),
        ]);
    }

    public function spec(Request $request, OpenApiSpecBuilder $builder): JsonResponse
    {
        $this->authorizeAccess($request);

        return response()->json($builder->build());
    }

    private function authorizeAccess(Request $request): void
    {
        $user = $request->user();
        $isAllowed = app()->environment(['local', 'testing'])
            || ($user && $user->is_active && $user->isAdmin());

        abort_unless($isAllowed, 403, 'API documentation is restricted in this environment.');
    }
}
