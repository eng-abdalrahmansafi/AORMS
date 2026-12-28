@extends('layouts.app')
@section('title', 'سجل التدقيق')

@section('content')
    <h1 class="mb-4 text-2xl font-bold">سجل التدقيق</h1>
    <form method="GET" class="mb-4 flex flex-wrap gap-3 rounded-lg bg-white p-4 shadow">
        <select name="action" class="rounded border border-slate-300 px-3 py-2">
            <option value="">كل الأحداث</option>
            @foreach ($actions as $action)
                <option @selected(request('action') === $action)>{{ $action }}</option>
            @endforeach
        </select>
        <select name="user_id" class="rounded border border-slate-300 px-3 py-2">
            <option value="">كل المنفذين</option>
            @foreach ($users as $id => $name)
                <option value="{{ $id }}" @selected((string) request('user_id') === (string) $id)>{{ $name }}</option>
            @endforeach
        </select>
        <input type="date" name="from" value="{{ request('from') }}" class="rounded border border-slate-300 px-3 py-2">
        <input type="date" name="to" value="{{ request('to') }}" class="rounded border border-slate-300 px-3 py-2">
        <button class="rounded bg-slate-800 px-4 py-2 text-white">تصفية</button>
        @foreach ($errors->all() as $error)
            <p class="w-full text-sm text-rose-600">{{ $error }}</p>
        @endforeach
    </form>

    <div class="divide-y rounded-lg bg-white text-sm shadow">
        @forelse ($logs as $log)
            <details class="px-4 py-3">
                <summary class="cursor-pointer">
                    {{ $log->created_at->format('Y-m-d H:i') }} — {{ $log->user?->name ?? '—' }} — <strong>{{ $log->action }}</strong>
                    — {{ $log->auditable_type ? class_basename($log->auditable_type).' #'.$log->auditable_id : '—' }} — {{ $log->ip_address }}
                </summary>
                @if ($log->old_values || $log->new_values)
                    <div class="mt-2 grid gap-3 sm:grid-cols-2" dir="ltr">
                        <pre class="overflow-x-auto rounded bg-rose-50 p-2">{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                        <pre class="overflow-x-auto rounded bg-emerald-50 p-2">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    </div>
                @endif
            </details>
        @empty
            <p class="px-4 py-6 text-center text-slate-500">لا توجد نتائج مطابقة.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $logs->links() }}</div>
@endsection
