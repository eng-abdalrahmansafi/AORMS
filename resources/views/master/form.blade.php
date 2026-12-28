@extends('layouts.app')
@section('title', $title)

@section('content')
    <h1 class="mb-4 text-2xl font-bold">{{ $item ? 'تعديل' : 'إضافة' }} — {{ $title }}</h1>

    <form method="POST" action="{{ $item ? route("$type.update", $item->id) : route("$type.store") }}" class="max-w-xl space-y-4 rounded-lg bg-white p-6 shadow">
        @csrf
        @if ($item) @method('PUT') @endif

        @foreach ($fields as $name => $field)
            <div>
                <label for="{{ $name }}" class="mb-1 block text-sm font-medium">{{ $field['label'] }}</label>
                @if ($field['type'] === 'select')
                    <select id="{{ $name }}" name="{{ $name }}" required class="w-full rounded border border-slate-300 px-3 py-2">
                        <option value="">— اختر —</option>
                        @foreach ($field['options'] as $value => $label)
                            <option value="{{ $value }}" @selected((string) old($name, $item?->$name) === (string) $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                @else
                    <input id="{{ $name }}" name="{{ $name }}" type="{{ $field['type'] }}" value="{{ old($name, $item?->$name) }}" required class="w-full rounded border border-slate-300 px-3 py-2">
                @endif
                @error($name) <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
        @endforeach

        <button class="rounded bg-slate-800 px-4 py-2 text-white">حفظ</button>
        <a href="{{ route("$type.index") }}" class="ms-3">إلغاء</a>
    </form>
@endsection
