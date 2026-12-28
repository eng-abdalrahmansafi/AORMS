@extends('layouts.app')
@section('title', $title)

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-2xl font-bold">{{ $title }}</h1>
        @if (auth()->user()->isAdmin())
            <a href="{{ route("$type.create") }}" class="rounded bg-sky-600 px-4 py-2 text-white">+ إضافة</a>
        @endif
    </div>

    <form method="GET" class="mb-4 flex flex-wrap gap-3 rounded-lg bg-white p-4 shadow">
        <input name="q" value="{{ request('q') }}" placeholder="بحث" class="rounded border border-slate-300 px-3 py-2">
        @foreach ($fields as $name => $field)
            @if ($field['type'] === 'select')
                <select name="{{ $name }}" class="rounded border border-slate-300 px-3 py-2">
                    <option value="">{{ $field['label'] }}: الكل</option>
                    @foreach ($field['options'] as $value => $label)
                        <option value="{{ $value }}" @selected((string) request($name) === (string) $value)>{{ $label }}</option>
                    @endforeach
                </select>
            @endif
        @endforeach
        <button class="rounded bg-slate-800 px-4 py-2 text-white">تصفية</button>
    </form>

    <div class="overflow-x-auto rounded-lg bg-white shadow">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-100">
            <tr>
                @foreach ($fields as $field)
                    <th class="px-4 py-3 text-start">{{ $field['label'] }}</th>
                @endforeach
                <th></th>
            </tr>
            </thead>
            <tbody class="divide-y">
            @forelse ($items as $item)
                <tr>
                    @foreach ($fields as $name => $field)
                        <td class="px-4 py-3">{{ $field['options'][$item->$name] ?? $item->$name }}</td>
                    @endforeach
                    <td class="flex justify-end gap-3 px-4 py-3">
                        <a href="{{ route("$type.show", $item->id) }}" class="text-slate-700">تفاصيل</a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route("$type.edit", $item->id) }}" class="text-sky-700">تعديل</a>
                            <form method="POST" action="{{ route("$type.destroy", $item->id) }}" onsubmit="return confirm('تأكيد الحذف؟');">
                                @csrf @method('DELETE')
                                <button class="text-rose-600">حذف</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ count($fields) + 1 }}" class="px-4 py-6 text-center text-slate-500">لا توجد نتائج.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
@endsection
