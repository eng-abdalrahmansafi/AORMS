<?php

namespace App\Services;

use App\Exceptions\BusinessRuleException;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class UserService
{
    public function __construct(private readonly AuditService $audit)
    {
    }

    /** UC-04: إنشاء حساب جديد (مدير النظام فقط – يُفرض في المسار عبر role:admin) */
    public function create(array $data, User $actor): User
    {
        return DB::transaction(function () use ($data, $actor) {
            $user = User::create([
                'name'      => $data['name'],
                'email'     => $data['email'],
                'password'  => $data['password'],   // يُجزَّأ تلقائياً عبر cast "hashed"
                'role_id'   => $data['role_id'],
                'is_active' => true,
            ]);

            $this->audit->record(
                'user.created', $user, [],
                $user->only(['name', 'email', 'role_id', 'is_active']), $actor
            );

            return $user;
        });
    }

    /** UC-05: تعديل بيانات مستخدم (الاسم والبريد). يُرجع false إن لم يتغير شيء. */
    public function update(User $user, array $data, User $actor): bool
    {
        $user->fill(Arr::only($data, ['name', 'email']));
        $dirty = $user->getDirty();

        if ($dirty === []) {
            return false;
        }

        $old = Arr::only($user->getOriginal(), array_keys($dirty));

        DB::transaction(function () use ($user, $old, $dirty, $actor) {
            $user->save();
            $this->audit->record('user.updated', $user, $old, $dirty, $actor);
        });

        return true;
    }

    /** UC-06: تعطيل/تفعيل حساب دون حذفه. */
    public function setActive(User $target, bool $active, User $actor): bool
    {
        if ($target->is($actor)) {
            throw new BusinessRuleException('لا يمكنك تغيير حالة حسابك الخاص.');
        }

        if ($target->is_active === $active) {
            return false;
        }

        DB::transaction(function () use ($target, $active, $actor) {
            $target->update(['is_active' => $active]);

            if (! $active) {
                // إنهاء جلساته الحالية فوراً (SESSION_DRIVER=database)
                DB::table('sessions')->where('user_id', $target->getKey())->delete();
            }

            $this->audit->record(
                $active ? 'user.activated' : 'user.deactivated',
                $target,
                ['is_active' => ! $active],
                ['is_active' => $active],
                $actor
            );
        });

        return true;
    }

    /** UC-07: تغيير دور مستخدم. */
    public function changeRole(User $target, int $roleId, User $actor): bool
    {
        if ($target->is($actor)) {
            throw new BusinessRuleException('لا يمكنك تغيير دورك الخاص.');
        }

        if ($target->role_id === $roleId) {
            return false;
        }

        $oldRole = $target->role;
        $newRole = Role::findOrFail($roleId);

        DB::transaction(function () use ($target, $newRole, $oldRole, $actor) {
            $target->update(['role_id' => $newRole->getKey()]);

            $this->audit->record(
                'user.role_changed', $target,
                ['role' => $oldRole?->name, 'role_id' => $oldRole?->getKey()],
                ['role' => $newRole->name,  'role_id' => $newRole->getKey()],
                $actor
            );
        });

        return true;
    }

    /** UC-03: تعديل الملف الشخصي (الاسم والبريد فقط – لا يمكن تعديل الدور من هنا). */
    public function updateProfile(User $user, array $data): bool
    {
        $user->fill(Arr::only($data, ['name', 'email']));
        $dirty = $user->getDirty();

        if ($dirty === []) {
            return false;
        }

        $old = Arr::only($user->getOriginal(), array_keys($dirty));

        DB::transaction(function () use ($user, $old, $dirty) {
            $user->save();
            $this->audit->record('profile.updated', $user, $old, $dirty, $user);
        });

        return true;
    }

    /** UC-03: تغيير كلمة المرور (التحقق من القديمة يتم في PasswordUpdateRequest). */
    public function changePassword(User $user, string $newPassword): void
    {
        DB::transaction(function () use ($user, $newPassword) {
            $user->update(['password' => $newPassword]);
            $this->audit->record('profile.password_changed', $user, [], [], $user);
        });
    }
}
