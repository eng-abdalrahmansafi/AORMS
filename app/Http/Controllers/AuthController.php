<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    /** UC-01: عرض صفحة الدخول */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /** UC-01: معالجة تسجيل الدخول */
    public function login(LoginRequest $request, AuditService $audit): RedirectResponse
    {
        try {
            $request->authenticate();
        } catch (ValidationException $e) {
            $audit->record('auth.login_failed', null, [], ['email' => $request->input('email')]);
            throw $e;
        }

        $request->session()->regenerate();

        $user = $request->user();
        $user->forceFill(['last_login_at' => now()])->save();
        $audit->record('auth.login', $user, [], [], $user);

        return redirect()->intended(route('dashboard'));
    }

    /** UC-02: تسجيل الخروج */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
