@extends('layouts.app')
@section('title', 'المحذوفات')

@section('content')
    <h1 class="mb-4 text-2xl font-bold">السجلات المحذوفة</h1>
    <form method="GET" class="mb-4 flex flex-wrap gap-3 rounded-lg bg-white p-4 shadow">
        <select name="type" class="rounded border border-slate-300 px-3 py-2">
            <option value="">كل الأنواع</option>
            @foreach ($types as $key => $config)
                <option value="{{ $key }}" @selected(request('type') === $key)>{{ $config[1] }}</option>
            @endforeach
        </select>
        <input name="q" value="{{ request('q') }}" placeholder="بحث" class="rounded border border-slate-300 px-3 py-2">
        <button class="rounded bg-slate-800 px-4 py-2 text-white">تصفية</button>
    </form>

    <div class="divide-y rounded-lg bg-white shadow">
        @forelse ($items as $row)
            <div class="flex items-center justify-between px-4 py-3">
                <span>{{ $row['label'] }}: <strong>{{ $row['title'] }}</strong> — {{ $row['deleted_at']->format('Y-m-d H:i') }}</span>
                <form method="POST" action="{{ route('trash.restore', [$row['type'], $row['id']]) }}" onsubmit="return confirm('تأكيد الاسترجاع؟');">
                    @csrf
                    <button class="text-emerald-700">استرجاع</button>
                </form>
            </div>
        @empty
            <p class="px-4 py-6 text-center text-slate-500">لا توجد سجلات محذوفة.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
@endsection
