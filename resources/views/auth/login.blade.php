@extends('layouts.guest')

@section('content')
    <h1 class="mb-1 text-center text-2xl font-bold text-slate-900">AORMS</h1>
    <p class="mb-6 text-center text-sm text-slate-500">نظام إدارة الموارد والعمليات التشغيلية للمطار</p>

    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="mb-1 block text-sm font-medium">البريد الإلكتروني</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                   class="w-full rounded border border-slate-300 px-3 py-2 focus:border-sky-500 focus:outline-none" dir="ltr">
            @error('email') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="mb-1 block text-sm font-medium">كلمة المرور</label>
            <input id="password" name="password" type="password" required
                   class="w-full rounded border border-slate-300 px-3 py-2 focus:border-sky-500 focus:outline-none" dir="ltr">
            @error('password') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="remember" class="rounded border-slate-300"> تذكرني
        </label>

        <button type="submit" class="w-full rounded bg-sky-600 py-2 font-semibold text-white hover:bg-sky-500">دخول</button>
    </form>

    <p class="mt-6 text-center text-xs text-slate-400">الحسابات تُنشأ من قِبل مدير النظام فقط</p>
@endsection
