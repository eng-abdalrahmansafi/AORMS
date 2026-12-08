<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class AuditService
{
    /** حقول لا تُسجَّل أبداً في سجل التدقيق */
    private const HIDDEN = ['password', 'password_confirmation', 'current_password', 'remember_token'];

    public function record(
        string $action,
        ?Model $subject = null,
        array $old = [],
        array $new = [],
        ?User $actor = null,
    ): AuditLog {
        $actor ??= Auth::user();

        return AuditLog::create([
            'user_id'        => $actor?->getKey(),
            'action'         => $action,
            'auditable_type' => $subject ? $subject->getMorphClass() : null,
            'auditable_id'   => $subject?->getKey(),
            'old_values'     => $old === [] ? null : Arr::except($old, self::HIDDEN),
            'new_values'     => $new === [] ? null : Arr::except($new, self::HIDDEN),
            'ip_address'     => request()->ip(),
            'user_agent'     => mb_substr((string) request()->userAgent(), 0, 255),
            'created_at'     => now(),
        ]);
    }
}
