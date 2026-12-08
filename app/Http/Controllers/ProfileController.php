<?php

namespace App\Http\Controllers;

use App\Http\Requests\PasswordUpdateRequest;
use App\Http\Requests\ProfileUpdateRequest;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(private readonly UserService $users)
    {
    }

    /** UC-03: عرض الملف الشخصي */
    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()->load('role')]);
    }

    /** UC-03: تعديل الاسم والبريد */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $changed = $this->users->updateProfile($request->user(), $request->validated());

        return back()->with('status', $changed ? 'تم تحديث بياناتك بنجاح.' : 'لم يطرأ أي تغيير على بياناتك.');
    }

    /** UC-03: تغيير كلمة المرور */
    public function updatePassword(PasswordUpdateRequest $request): RedirectResponse
    {
        $this->users->changePassword($request->user(), $request->validated('password'));

        return back()->with('status', 'تم تغيير كلمة المرور بنجاح.');
    }
}
