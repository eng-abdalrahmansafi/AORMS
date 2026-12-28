@extends('layouts.app')
@section('title', $title)

@section('content')
    <h1 class="mb-4 text-2xl font-bold">تفاصيل — {{ $title }}</h1>
    <dl class="max-w-xl space-y-2 rounded-lg bg-white p-6 shadow">
        @foreach ($fields as $name => $field)
            <div class="flex justify-between">
                <dt class="text-slate-500">{{ $field['label'] }}</dt>
                <dd>{{ $field['options'][$item->$name] ?? $item->$name }}</dd>
            </div>
        @endforeach
    </dl>

    @if ($type === 'airlines')
        <h2 class="mt-6 mb-2 font-semibold">طائرات الشركة</h2>
        <ul class="max-w-xl rounded-lg bg-white p-6 shadow">
            @forelse ($item->aircraft as $plane)
                <li>{{ $plane->registration_number }} — {{ $plane->model }}</li>
            @empty
                <li class="text-slate-500">لا توجد طائرات.</li>
            @endforelse
        </ul>
    @endif

    <div class="mt-4 flex gap-4">
        <a href="{{ route("$type.index") }}" class="text-sky-700">← العودة للقائمة</a>
        @if (auth()->user()->isAdmin())
            <a href="{{ route("$type.edit", $item->id) }}" class="text-sky-700">تعديل</a>
            <form method="POST" action="{{ route("$type.destroy", $item->id) }}" onsubmit="return confirm('تأكيد الحذف؟');">
                @csrf @method('DELETE')
                <button class="text-rose-600">حذف</button>
            </form>
        @endif
    </div>
@endsection
