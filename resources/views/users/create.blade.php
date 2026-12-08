@extends('layouts.app')
@section('title', 'إنشاء حساب')

@section('content')
    <h1 class="mb-4 text-2xl font-bold">إنشاء حساب جديد</h1>

    <form method="POST" action="{{ route('users.store') }}" class="max-w-xl space-y-4 rounded-lg bg-white p-6 shadow">
        @csrf

        <div>
            <label for="name" class="mb-1 block text-sm font-medium">الاسم</label>
            <input id="name" name="name" value="{{ old('name') }}" required class="w-full rounded border border-slate-300 px-3 py-2">
            @error('name') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="mb-1 block text-sm font-medium">البريد الإلكتروني</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required dir="ltr"
                   class="w-full rounded border border-slate-300 px-3 py-2">
            @error('email') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="role_id" class="mb-1 block text-sm font-medium">الدور</label>
            <select id="role_id" name="role_id" required class="w-full rounded border border-slate-300 px-3 py-2">
                <option value="">— اختر الدور —</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->id }}" @selected((string) old('role_id') === (string) $role->id)>{{ $role->display_name }}</option>
                @endforeach
            </select>
            @error('role_id') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="mb-1 block text-sm font-medium">كلمة المرور الأولية</label>
            <input id="password" name="password" type="password" required dir="ltr" class="w-full rounded border border-slate-300 px-3 py-2">
            <p class="mt-1 text-xs text-slate-500">8 محارف على الأقل، وتحتوي حرفاً ورقماً.</p>
            @error('password') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-1 block text-sm font-medium">تأكيد كلمة المرور</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required dir="ltr"
                   class="w-full rounded border border-slate-300 px-3 py-2">
        </div>

        <div class="flex gap-3">
            <button class="rounded bg-sky-600 px-4 py-2 text-white hover:bg-sky-500">إنشاء الحساب</button>
            <a href="{{ route('users.index') }}" class="rounded border border-slate-300 px-4 py-2">إلغاء</a>
        </div>
    </form>
@endsection
