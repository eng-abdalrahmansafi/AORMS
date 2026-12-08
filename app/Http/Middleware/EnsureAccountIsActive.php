<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** يُنهي جلسة أي مستخدم عُطِّل حسابه أثناء جلسته ويعيده إلى صفحة الدخول. */
class EnsureAccountIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'هذا الحساب معطّل. يرجى مراجعة مدير النظام.']);
        }

        return $next($request);
    }
}
