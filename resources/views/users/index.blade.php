@extends('layouts.app')
@section('title', 'إدارة المستخدمين')

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-2xl font-bold">المستخدمون</h1>
        <a href="{{ route('users.create') }}" class="rounded bg-sky-600 px-4 py-2 text-white hover:bg-sky-500">+ إنشاء حساب</a>
    </div>

    <form method="GET" action="{{ route('users.index') }}" class="mb-4 flex flex-wrap gap-3 rounded-lg bg-white p-4 shadow">
        <input name="q" value="{{ request('q') }}" placeholder="بحث بالاسم أو البريد"
               class="min-w-[14rem] flex-1 rounded border border-slate-300 px-3 py-2">
        <select name="role_id" class="rounded border border-slate-300 px-3 py-2">
            <option value="">كل الأدوار</option>
            @foreach ($roles as $role)
                <option value="{{ $role->id }}" @selected((string) request('role_id') === (string) $role->id)>{{ $role->display_name }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded border border-slate-300 px-3 py-2">
            <option value="">كل الحالات</option>
            <option value="active" @selected(request('status') === 'active')>فعّال</option>
            <option value="inactive" @selected(request('status') === 'inactive')>معطّل</option>
        </select>
        <button class="rounded bg-slate-800 px-4 py-2 text-white">تصفية</button>
    </form>

    <div class="overflow-x-auto rounded-lg bg-white shadow">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-100 text-start">
            <tr>
                <th class="px-4 py-3 text-start">الاسم</th>
                <th class="px-4 py-3 text-start">البريد الإلكتروني</th>
                <th class="px-4 py-3 text-start">الدور</th>
                <th class="px-4 py-3 text-start">الحالة</th>
                <th class="px-4 py-3 text-start">آخر دخول</th>
                <th class="px-4 py-3"></th>
            </tr>
            </thead>
            <tbody class="divide-y">
            @forelse ($users as $u)
                <tr>
                    <td class="px-4 py-3">{{ $u->name }}</td>
                    <td class="px-4 py-3" dir="ltr">{{ $u->email }}</td>
                    <td class="px-4 py-3">{{ $u->role->display_name }}</td>
                    <td class="px-4 py-3">
                        <span class="rounded px-2 py-0.5 text-xs {{ $u->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                            {{ $u->is_active ? 'فعّال' : 'معطّل' }}
                        </span>
                    </td>
                    <td class="px-4 py-3">{{ $u->last_login_at?->format('Y-m-d H:i') ?? '—' }}</td>
                    <td class="px-4 py-3 text-end">
                        <a href="{{ route('users.edit', $u) }}" class="text-sky-700 hover:underline">تعديل</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">لا توجد نتائج مطابقة.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>
@endsection
