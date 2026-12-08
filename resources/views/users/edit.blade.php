@extends('layouts.app')
@section('title', 'تعديل مستخدم')

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-2xl font-bold">تعديل المستخدم: {{ $target->name }}</h1>
        <a href="{{ route('users.index') }}" class="text-sky-700 hover:underline">← العودة للقائمة</a>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- البيانات الأساسية (UC-05) --}}
        <section class="rounded-lg bg-white p-6 shadow lg:col-span-2">
            <h2 class="mb-4 font-semibold">البيانات الأساسية</h2>
            <form method="POST" action="{{ route('users.update', $target) }}" class="space-y-4">
                @csrf @method('PUT')

                <div>
                    <label for="name" class="mb-1 block text-sm font-medium">الاسم</label>
                    <input id="name" name="name" value="{{ old('name', $target->name) }}" required
                           class="w-full rounded border border-slate-300 px-3 py-2">
                    @error('name') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="mb-1 block text-sm font-medium">البريد الإلكتروني</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $target->email) }}" required dir="ltr"
                           class="w-full rounded border border-slate-300 px-3 py-2">
                    @error('email') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>

                <button class="rounded bg-sky-600 px-4 py-2 text-white hover:bg-sky-500">حفظ التعديلات</button>
            </form>
        </section>

        <div class="space-y-6">
            {{-- تغيير الدور (UC-07) --}}
            <section class="rounded-lg bg-white p-6 shadow">
                <h2 class="mb-4 font-semibold">الدور</h2>
                <form method="POST" action="{{ route('users.change-role', $target) }}" class="space-y-3">
                    @csrf @method('PATCH')
                    <select name="role_id" class="w-full rounded border border-slate-300 px-3 py-2">
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" @selected($target->role_id === $role->id)>{{ $role->display_name }}</option>
                        @endforeach
                    </select>
                    @error('role_id') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
                    <button class="w-full rounded bg-slate-800 px-4 py-2 text-white">تغيير الدور</button>
                </form>
            </section>

            {{-- تعطيل / تفعيل (UC-06) --}}
            <section class="rounded-lg bg-white p-6 shadow">
                <h2 class="mb-2 font-semibold">حالة الحساب</h2>
                <p class="mb-3 text-sm">
                    الحالة الحالية:
                    <span class="rounded px-2 py-0.5 text-xs {{ $target->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                        {{ $target->is_active ? 'فعّال' : 'معطّل' }}
                    </span>
                </p>
                <form method="POST" action="{{ route('users.toggle-active', $target) }}"
                      onsubmit="return confirm('هل أنت متأكد من تغيير حالة هذا الحساب؟');">
                    @csrf @method('PATCH')
                    <button class="w-full rounded px-4 py-2 text-white {{ $target->is_active ? 'bg-rose-600 hover:bg-rose-500' : 'bg-emerald-600 hover:bg-emerald-500' }}">
                        {{ $target->is_active ? 'تعطيل الحساب' : 'تفعيل الحساب' }}
                    </button>
                </form>
            </section>
        </div>
    </div>
@endsection
