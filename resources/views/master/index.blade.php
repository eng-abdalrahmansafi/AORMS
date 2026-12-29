@extends('layouts.app')
@section('title', $title)

@section('content')
    <div class="mb-4 flex items-center justify-between gap-3">
        <h1 class="text-2xl font-bold">{{ $title }}</h1>
        @if (auth()->user()->isAdmin())
            <a href="{{ route("$type.create") }}" class="btn-primary">+ إضافة</a>
        @endif
    </div>

    <form method="GET" class="mb-4 flex flex-wrap gap-3 rounded-lg bg-white p-3 shadow">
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
        <button class="bg-slate-800 px-4 py-2 text-white">تصفية</button>
    </form>

    <div class="space-y-2">
        @forelse ($items as $item)
            @php $key = $item::UNIQUE; @endphp
            <article class="strip" data-status="{{ $item->status }}">
                <div class="strip-code"><bdi dir="ltr">{{ $item->$key }}</bdi></div>
                <div class="strip-body">
                    @foreach ($fields as $name => $field)
                        @continue($name === $key)
                        @if ($name === 'status')
                            <span class="badge">{{ $field['options'][$item->status] ?? $item->status }}</span>
                        @else
                            <span><span class="text-sm text-slate-500">{{ $field['label'] }}:</span>
                                <bdi>{{ $field['options'][$item->$name] ?? $item->$name }}</bdi></span>
                        @endif
                    @endforeach

                    <div class="actions">
                        <a href="{{ route("$type.show", $item->id) }}" class="act">تفاصيل</a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route("$type.edit", $item->id) }}" class="act">
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 20h4L19 9l-4-4L4 16zM13 7l4 4"/></svg>
                                تعديل
                            </a>
                            <span class="sep"></span>
                            <form method="POST" action="{{ route("$type.destroy", $item->id) }}" onsubmit="return confirm('تأكيد الحذف؟');">
                                @csrf @method('DELETE')
                                <button class="act act-danger">
                                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M9 7V4h6v3M7 7l1 13h8l1-13"/></svg>
                                    حذف
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <p class="rounded-lg bg-white px-4 py-6 text-center text-slate-500 shadow">لا توجد نتائج.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
@endsection
