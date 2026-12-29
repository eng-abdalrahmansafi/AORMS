<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light">
    <title>@yield('title', 'AORMS') – نظام إدارة موارد المطار</title>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased md:flex md:min-h-screen">
@php
    $user = auth()->user();
    $links = [['dashboard', 'dashboard', 'لوحة التحكم']];
    if ($user->isAdmin()) $links[] = ['users.index', 'users.*', 'المستخدمون'];
    if ($user->hasRole('admin', 'coordinator')) array_push($links,
        ['airlines.index', 'airlines.*', 'شركات الطيران'], ['aircraft.index', 'aircraft.*', 'الطائرات'],
        ['gates.index', 'gates.*', 'البوابات'], ['runways.index', 'runways.*', 'المدرجات']);
    if ($user->isAdmin()) array_push($links,
        ['trash.index', 'trash.*', 'المحذوفات'], ['audit-logs.index', 'audit-logs.*', 'سجل التدقيق']);
@endphp
<aside class="flex shrink-0 flex-col gap-4 border-e border-slate-200 bg-white p-4 md:w-56">
    <a href="{{ route('dashboard') }}" class="px-3 text-xl font-bold text-teal-800">AORMS</a>
    <nav class="flex flex-wrap gap-1 md:flex-col">
        @foreach ($links as [$route, $pattern, $label])
            <a href="{{ route($route) }}" class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
    </nav>
    <div class="border-t border-slate-200 pt-3 text-sm md:mt-auto">
        <a href="{{ route('profile.edit') }}" class="nav-link">
            {{ $user->name }}<span class="block text-xs text-slate-600">{{ $user->role->display_name }}</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="act act-danger">تسجيل الخروج</button>
        </form>
    </div>
</aside>

<main class="min-w-0 flex-1 px-5 py-6 md:px-9">
    <div class="mx-auto max-w-5xl">
        @if (session('status'))
            <div class="mb-4 rounded border border-emerald-400 bg-emerald-50 px-4 py-3 text-emerald-900">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded border border-rose-400 bg-rose-50 px-4 py-3 text-rose-900">{{ session('error') }}</div>
        @endif
        @yield('content')
    </div>
</main>
</body>
</html>
