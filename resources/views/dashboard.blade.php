@extends('layouts.app')
@section('title', 'لوحة التحكم')

@section('content')
    <h1 class="mb-2 text-2xl font-bold">مرحباً، {{ $user->name }}</h1>
    <p class="mb-6 text-slate-600">دورك في النظام: <strong>{{ $user->role->display_name }}</strong></p>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <a href="{{ route('profile.edit') }}" class="rounded-lg bg-white p-5 shadow hover:shadow-md">
            <h2 class="font-semibold">الملف الشخصي</h2>
            <p class="mt-1 text-sm text-slate-500">عرض بياناتك وتغيير كلمة المرور</p>
        </a>

        @if ($user->isAdmin())
            <a href="{{ route('users.index') }}" class="rounded-lg bg-white p-5 shadow hover:shadow-md">
                <h2 class="font-semibold">إدارة المستخدمين والأدوار</h2>
                <p class="mt-1 text-sm text-slate-500">إنشاء الحسابات وتعطيلها وتغيير الأدوار</p>
            </a>
        @endif
    </div>
@endsection
