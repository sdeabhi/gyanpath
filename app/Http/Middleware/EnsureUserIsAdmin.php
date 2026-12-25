<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect()->route('admin.login');
        }

        if (! $user->is_active || ! $user->isAdmin()) {
            Log::warning('Admin access denied', [
                'user_id' => $user->id,
                'role' => $user->role?->value,
                'is_active' => $user->is_active,
                'path' => $request->path(),
                'ip' => $request->ip(),
            ]);

            abort(403, 'You do not have permission to access the admin area.');
        }

        return $next($request);
    }
}
