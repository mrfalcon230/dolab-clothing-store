@extends('admin.layouts.app')

@section('title', 'الأقسام والمقاسات')
@section('heading', 'الأقسام والمقاسات والألوان')

@section('content')
    <div class="grid gap-6 xl:grid-cols-3">
        <section class="card p-5">
            <h2 class="text-sm font-extrabold">الأقسام</h2>

            <form method="POST" action="{{ route('admin.taxonomy.categories.store') }}" class="mt-3 space-y-2">
                @csrf
                <input name="name" placeholder="اسم القسم" class="field py-2 text-xs" required>
                <div class="flex gap-2">
                    <input name="tagline" placeholder="سطر قصير (اختياري)" class="field py-2 text-xs">
                    <input name="sort_order" type="number" min="0" placeholder="ترتيب" class="field w-20 py-2 text-xs">
                </div>
                <button type="submit" class="btn btn-primary w-full text-xs">إضافة قسم</button>
            </form>

            <ul class="mt-4 divide-y divide-line text-xs">
                @foreach ($categories as $category)
                    <li class="flex items-center justify-between gap-2 py-2.5">
                        <div class="min-w-0">
                            <p class="truncate font-bold">{{ $category->name }}</p>
                            <p class="text-[10px] text-ink-soft">{{ $category->products_count }} منتج · ترتيب {{ $category->sort_order }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.taxonomy.categories.destroy', $category) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg px-2 py-1 text-[10px] font-bold text-rose-600 hover:bg-rose-50">حذف</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="card p-5">
            <h2 class="text-sm font-extrabold">المقاسات</h2>

            <form method="POST" action="{{ route('admin.taxonomy.sizes.store') }}" class="mt-3 flex gap-2">
                @csrf
                <input name="name" placeholder="XL" class="field py-2 text-xs" required>
                <input name="sort_order" type="number" min="0" placeholder="ترتيب" class="field w-20 py-2 text-xs">
                <button type="submit" class="btn btn-primary shrink-0 px-4 py-2 text-xs">إضافة</button>
            </form>

            <ul class="mt-4 divide-y divide-line text-xs">
                @foreach ($sizes as $size)
                    <li class="flex items-center justify-between gap-2 py-2.5">
                        <span class="font-extrabold">{{ $size->name }}</span>
                        <span class="text-[10px] text-ink-soft">{{ $size->variants_count }} تركيبة</span>
                        <form method="POST" action="{{ route('admin.taxonomy.sizes.destroy', $size) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg px-2 py-1 text-[10px] font-bold text-rose-600 hover:bg-rose-50">حذف</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="card p-5">
            <h2 class="text-sm font-extrabold">الألوان</h2>

            <form method="POST" action="{{ route('admin.taxonomy.colors.store') }}" class="mt-3 space-y-2">
                @csrf
                <input name="name" placeholder="اسم اللون" class="field py-2 text-xs" required>
                <div class="flex gap-2">
                    <input name="hex" placeholder="#B4502A" class="field py-2 text-xs" dir="ltr" required>
                    <input name="sort_order" type="number" min="0" placeholder="ترتيب" class="field w-20 py-2 text-xs">
                </div>
                <button type="submit" class="btn btn-primary w-full text-xs">إضافة لون</button>
            </form>

            <ul class="mt-4 divide-y divide-line text-xs">
                @foreach ($colors as $color)
                    <li class="flex items-center gap-2 py-2.5">
                        <span class="size-4 rounded-full ring-1 ring-line" style="background-color: {{ $color->hex }}"></span>
                        <span class="font-extrabold">{{ $color->name }}</span>
                        <span class="text-[10px] text-ink-soft" dir="ltr">{{ $color->hex }}</span>
                        <span class="ms-auto text-[10px] text-ink-soft">{{ $color->variants_count }}</span>
                        <form method="POST" action="{{ route('admin.taxonomy.colors.destroy', $color) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg px-2 py-1 text-[10px] font-bold text-rose-600 hover:bg-rose-50">حذف</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
@endsection
