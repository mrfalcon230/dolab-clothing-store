@extends('admin.layouts.app')

@section('title', $coupon->exists ? 'تعديل كوبون' : 'كوبون جديد')
@section('heading', $coupon->exists ? 'تعديل: '.$coupon->code : 'كوبون جديد')

@section('content')
    <form
        method="POST"
        action="{{ $coupon->exists ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}"
        class="max-w-2xl"
    >
        @csrf
        @if ($coupon->exists)
            @method('PUT')
        @endif

        <div class="card p-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="code">الكود</label>
                    <input id="code" name="code" value="{{ old('code', $coupon->code) }}" class="field font-extrabold uppercase" dir="ltr" required>
                    <x-field-error name="code" />
                </div>

                <div>
                    <label class="label" for="type">نوع الخصم</label>
                    <select id="type" name="type" class="field">
                        <option value="percent" @selected(old('type', $coupon->type?->value) === 'percent')>نسبة مئوية %</option>
                        <option value="fixed" @selected(old('type', $coupon->type?->value) === 'fixed')>مبلغ ثابت (ج.م)</option>
                    </select>
                </div>

                <div>
                    <label class="label" for="value">القيمة</label>
                    <input id="value" name="value" type="number" min="1" value="{{ old('value', $coupon->type?->value === 'fixed' ? $coupon->value / 100 : $coupon->value) }}" class="field" required>
                    <x-field-error name="value" />
                </div>

                <div>
                    <label class="label" for="min_subtotal">أقل قيمة للأوردر (اختياري)</label>
                    <input id="min_subtotal" name="min_subtotal" type="number" min="0" step="0.01" value="{{ old('min_subtotal', $coupon->min_subtotal_minor?->toEgp()) }}" class="field">
                </div>

                <div>
                    <label class="label" for="max_uses">أقصى عدد استخدامات</label>
                    <input id="max_uses" name="max_uses" type="number" min="1" value="{{ old('max_uses', $coupon->max_uses) }}" class="field">
                </div>

                <div>
                    <label class="label" for="expires_at">تاريخ الانتهاء</label>
                    <input id="expires_at" name="expires_at" type="date" value="{{ old('expires_at', $coupon->expires_at?->format('Y-m-d')) }}" class="field">
                    <x-field-error name="expires_at" />
                </div>
            </div>

            <label class="mt-4 flex items-center gap-2 text-xs font-bold">
                <input type="checkbox" name="is_active" value="1" class="size-4 rounded border-line" @checked(old('is_active', $coupon->is_active ?? true))>
                مفعّل
            </label>

            <div class="mt-5 flex gap-2">
                <button type="submit" class="btn btn-primary text-xs">حفظ</button>
                <a href="{{ route('admin.coupons.index') }}" class="btn btn-ghost text-xs">رجوع</a>
            </div>
        </div>
    </form>
@endsection
