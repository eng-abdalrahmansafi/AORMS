<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light">
    <title>@yield('title', 'AORMS') – نظام إدارة موارد المطار</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
<nav class="bg-slate-900 text-white">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3">
        <div class="flex flex-wrap items-center gap-4">
            <a href="{{ route('dashboard') }}" class="text-lg font-bold">AORMS</a>
            <a href="{{ route('dashboard') }}" class="text-sm hover:text-sky-300">لوحة التحكم</a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('users.index') }}" class="text-sm hover:text-sky-300">المستخدمون</a>
            @endif
            @if (auth()->user()->hasRole('admin', 'coordinator'))
                <a href="{{ route('airlines.index') }}" class="text-sm hover:text-sky-300">شركات الطيران</a>
                <a href="{{ route('aircraft.index') }}" class="text-sm hover:text-sky-300">الطائرات</a>
                <a href="{{ route('gates.index') }}" class="text-sm hover:text-sky-300">البوابات</a>
                <a href="{{ route('runways.index') }}" class="text-sm hover:text-sky-300">المدرجات</a>
            @endif
            @if (auth()->user()->isAdmin())
                <a href="{{ route('trash.index') }}" class="text-sm hover:text-sky-300">المحذوفات</a>
                <a href="{{ route('audit-logs.index') }}" class="text-sm hover:text-sky-300">سجل التدقيق</a>
            @endif
        </div>
        <div class="flex items-center gap-4 text-sm">
            <a href="{{ route('profile.edit') }}" class="hover:text-sky-300">
                {{ auth()->user()->name }}
                <span class="ms-1 rounded bg-slate-700 px-2 py-0.5 text-xs">{{ auth()->user()->role->display_name }}</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded bg-rose-600 px-3 py-1 hover:bg-rose-500">تسجيل الخروج</button>
            </form>
        </div>
    </div>
</nav>

<main class="mx-auto max-w-6xl px-4 py-6">
    @if (session('status'))
        <div class="mb-4 rounded border border-emerald-300 bg-emerald-50 px-4 py-3 text-emerald-800">{{ session('status') }}</div>
    @endif
    @if (session('error'))
        <div class="mb-4 rounded border border-rose-300 bg-rose-50 px-4 py-3 text-rose-800">{{ session('error') }}</div>
    @endif

    @yield('content')
</main>
</body>
</html>
