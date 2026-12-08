@extends('layouts.app')
@section('title', 'الملف الشخصي')

@section('content')
    <h1 class="mb-4 text-2xl font-bold">الملف الشخصي</h1>

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="rounded-lg bg-white p-6 shadow">
            <h2 class="mb-4 font-semibold">بياناتي</h2>
            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf @method('PATCH')

                <div>
                    <label for="name" class="mb-1 block text-sm font-medium">الاسم</label>
                    <input id="name" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full rounded border border-slate-300 px-3 py-2">
                    @error('name') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="mb-1 block text-sm font-medium">البريد الإلكتروني</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required dir="ltr"
                           class="w-full rounded border border-slate-300 px-3 py-2">
                    @error('email') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <span class="mb-1 block text-sm font-medium">الدور (للعرض فقط)</span>
                    <span class="inline-block rounded bg-slate-100 px-3 py-1 text-sm">{{ $user->role->display_name }}</span>
                </div>

                <button class="rounded bg-sky-600 px-4 py-2 text-white hover:bg-sky-500">حفظ التعديلات</button>
            </form>
        </section>

        <section class="rounded-lg bg-white p-6 shadow">
            <h2 class="mb-4 font-semibold">تغيير كلمة المرور</h2>
            <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                @csrf @method('PUT')

                <div>
                    <label for="current_password" class="mb-1 block text-sm font-medium">كلمة المرور الحالية</label>
                    <input id="current_password" name="current_password" type="password" required dir="ltr"
                           class="w-full rounded border border-slate-300 px-3 py-2">
                    @error('current_password') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="mb-1 block text-sm font-medium">كلمة المرور الجديدة</label>
                    <input id="password" name="password" type="password" required dir="ltr"
                           class="w-full rounded border border-slate-300 px-3 py-2">
                    @error('password') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1 block text-sm font-medium">تأكيد كلمة المرور الجديدة</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required dir="ltr"
                           class="w-full rounded border border-slate-300 px-3 py-2">
                </div>

                <button class="rounded bg-slate-800 px-4 py-2 text-white hover:bg-slate-700">تغيير كلمة المرور</button>
            </form>
        </section>
    </div>
@endsection
