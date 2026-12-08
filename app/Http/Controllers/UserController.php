<?php

namespace App\Http\Controllers;

use App\Exceptions\BusinessRuleException;
use App\Http\Requests\ChangeRoleRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(private readonly UserService $users)
    {
    }

    /** UC-05: قائمة المستخدمين مع بحث وتصفية وترقيم */
    public function index(Request $request): View
    {
        $users = User::query()
            ->with('role')
            ->when($request->string('q')->trim()->value(), function ($q, $term) {
                $q->where(fn ($w) => $w->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%"));
            })
            ->when($request->filled('role_id'), fn ($q) => $q->where('role_id', $request->integer('role_id')))
            ->when($request->filled('status'), fn ($q) => $q->where('is_active', $request->input('status') === 'active'))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', ['users' => $users, 'roles' => Role::orderBy('id')->get()]);
    }

    /** UC-04: نموذج إنشاء حساب */
    public function create(): View
    {
        return view('users.create', ['roles' => Role::orderBy('id')->get()]);
    }

    /** UC-04: حفظ الحساب الجديد */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        $user = $this->users->create($request->validated(), $request->user());

        return redirect()->route('users.index')
            ->with('status', "تم إنشاء حساب {$user->name} بنجاح.");
    }

    /** UC-05: نموذج تعديل مستخدم (يتضمن تغيير الدور والتعطيل) */
    public function edit(User $user): View
    {
        return view('users.edit', ['target' => $user->load('role'), 'roles' => Role::orderBy('id')->get()]);
    }

    /** UC-05: حفظ تعديل البيانات */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $changed = $this->users->update($user, $request->validated(), $request->user());

        return redirect()->route('users.edit', $user)
            ->with('status', $changed ? 'تم حفظ التعديلات بنجاح.' : 'لم يطرأ أي تغيير على البيانات.');
    }

    /** UC-06: تعطيل/تفعيل حساب */
    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        try {
            $this->users->setActive($user, ! $user->is_active, $request->user());
        } catch (BusinessRuleException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('status', $user->fresh()->is_active ? 'تم تفعيل الحساب.' : 'تم تعطيل الحساب.');
    }

    /** UC-07: تغيير الدور */
    public function changeRole(ChangeRoleRequest $request, User $user): RedirectResponse
    {
        try {
            $changed = $this->users->changeRole($user, $request->integer('role_id'), $request->user());
        } catch (BusinessRuleException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('status', $changed ? 'تم تغيير الدور بنجاح.' : 'المستخدم يملك هذا الدور مسبقاً.');
    }
}
