<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuditLogFilterRequest;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    /** UC-13: عرض سجل التدقيق (للقراءة فقط) */
    public function index(AuditLogFilterRequest $request): View
    {
        $f = $request->validated();

        $logs = AuditLog::with('user')
            ->when($f['action'] ?? null, fn ($q, $v) => $q->where('action', $v))
            ->when($f['user_id'] ?? null, fn ($q, $v) => $q->where('user_id', $v))
            ->when($f['from'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($f['to'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '<=', $v))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('audit-logs', [
            'logs'    => $logs,
            'actions' => AuditLog::select('action')->distinct()->orderBy('action')->pluck('action'),
            'users'   => User::orderBy('name')->pluck('name', 'id'),
        ]);
    }
}
