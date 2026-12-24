@extends('admin.layouts.app')

@section('title', $product->exists ? 'تعديل منتج' : 'منتج جديد')
@section('heading', $product->exists ? 'تعديل: '.$product->name : 'منتج جديد')

@section('content')
    <form
        method="POST"
        action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
        enctype="multipart/form-data"
        class="grid gap-6 xl:grid-cols-[1fr_20rem]"
    >
        @csrf
        @if ($product->exists)
            @method('PUT')
        @endif

        <div class="space-y-6">
            <section class="card p-6">
                <h2 class="text-sm font-extrabold">البيانات الأساسية</h2>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="label" for="name">اسم المنتج</label>
                        <input id="name" name="name" value="{{ old('name', $product->name) }}" class="field" required>
                        <x-field-error name="name" />
                    </div>

                    <div>
                        <label class="label" for="category_id">القسم</label>
                        <select id="category_id" name="category_id" class="field" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <x-field-error name="category_id" />
                    </div>

                    <div>
                        <label class="label" for="slug">الرابط (اختياري)</label>
                        <input id="slug" name="slug" value="{{ old('slug', $product->slug) }}" class="field" dir="ltr" placeholder="يتولد تلقائيًا">
                        <x-field-error name="slug" />
                    </div>

                    <div class="sm:col-span-2">
                        <label class="label" for="tagline">سطر قصير تحت الاسم</label>
                        <input id="tagline" name="tagline" value="{{ old('tagline', $product->tagline) }}" class="field">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="label" for="description">الوصف</label>
                        <textarea id="description" name="description" rows="4" class="field">{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>
            </section>

            <section class="card p-6">
                <h2 class="text-sm font-extrabold">السعر</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="price">السعر (ج.م)</label>
                        <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price', $product->price_minor?->toEgp()) }}" class="field" required>
                        <x-field-error name="price" />
                    </div>
                    <div>
                        <label class="label" for="compare_at_price">سعر قبل الخصم (اختياري)</label>
                        <input id="compare_at_price" name="compare_at_price" type="number" step="0.01" min="0" value="{{ old('compare_at_price', $product->compare_at_price_minor?->toEgp()) }}" class="field">
                        <x-field-error name="compare_at_price" />
                    </div>
                </div>
            </section>

            <section class="card p-6">
                <h2 class="text-sm font-extrabold">الصور</h2>

                @if (! empty($product->images))
                    <div class="mt-3 flex flex-wrap gap-3">
                        @foreach ($product->images as $image)
                            <label class="relative block cursor-pointer">
                                <img src="{{ $image }}" alt="" class="size-20 rounded-xl object-cover">
                                <span class="absolute inset-x-1 bottom-1 rounded-lg bg-ink/70 px-1 py-0.5 text-center text-[9px] font-bold text-canvas">
                                    <input type="checkbox" name="existing_images[]" value="{{ $image }}" class="me-1 align-middle"> احذف
                                </span>
                            </label>
                        @endforeach
                    </div>
                @endif

                <div class="mt-4">
                    <label class="label" for="uploads">أضف صور (حتى ٦ صور، ٤ ميجا للصورة)</label>
                    <input id="uploads" name="uploads[]" type="file" accept="image/*" multiple class="field py-2 text-xs">
                    <x-field-error name="uploads" />
                </div>
            </section>

            <section class="card p-6">
                <h2 class="text-sm font-extrabold">تفاصيل إضافية</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="fabric">الخامة</label>
                        <input id="fabric" name="fabric" value="{{ old('fabric', $product->fabric) }}" class="field">
                    </div>
                    <div>
                        <label class="label" for="care">العناية</label>
                        <input id="care" name="care" value="{{ old('care', $product->care) }}" class="field">
                    </div>
                </div>
            </section>
        </div>

        <aside class="space-y-4 xl:sticky xl:top-24 xl:self-start">
            <div class="card p-6">
                <h2 class="text-sm font-extrabold">النشر</h2>

                <label class="mt-4 flex items-center gap-2 text-xs font-bold">
                    <input type="checkbox" name="is_active" value="1" class="size-4 rounded border-line" @checked(old('is_active', $product->is_active ?? true))>
                    ظاهر في المتجر
                </label>

                <label class="mt-2 flex items-center gap-2 text-xs font-bold">
                    <input type="checkbox" name="is_featured" value="1" class="size-4 rounded border-line" @checked(old('is_featured', $product->is_featured))>
                    في «الأكثر طلبًا»
                </label>

                <div class="mt-4">
                    <label class="label" for="sort_order">ترتيب العرض</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $product->sort_order ?? 0) }}" class="field py-2 text-xs">
                </div>

                <button type="submit" class="btn btn-primary mt-5 w-full text-xs">
                    {{ $product->exists ? 'حفظ التعديلات' : 'إنشاء المنتج' }}
                </button>

                @if ($product->exists)
                    <a href="{{ route('admin.products.stock', $product) }}" class="btn btn-ghost mt-2 w-full text-xs">مخزون المقاسات</a>
                @endif
            </div>
        </aside>
    </form>
@endsection
