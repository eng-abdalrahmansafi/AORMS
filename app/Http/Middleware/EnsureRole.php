<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * يسمح بالمرور فقط للأدوار المذكورة: ->middleware('role:admin,coordinator')
 * أي دور آخر يُرفض بالرمز 403 على مستوى الخادم (FR-06).
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! $user->hasRole(...$roles)) {
            abort(403, 'ليست لديك صلاحية للوصول إلى هذه الصفحة.');
        }

        return $next($request);
    }
}
