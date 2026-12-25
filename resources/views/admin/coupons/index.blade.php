@extends('admin.layouts.app')

@section('title', 'الكوبونات')
@section('heading', 'الكوبونات')

@section('content')
    <div class="flex items-center justify-between">
        <p class="text-xs text-ink-soft">كودات الخصم بتتطبّق في السلة، والتحقق منها على السيرفر.</p>
        <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary text-xs">
            <x-heroicon-o-plus class="size-4" />
            كوبون جديد
        </a>
    </div>

    <div class="card mt-5 overflow-x-auto">
        <table class="w-full text-xs">
            <thead class="bg-surface-2 text-[11px]">
                <tr>
                    <th class="p-3 text-start font-extrabold">الكود</th>
                    <th class="p-3 text-start font-extrabold">الخصم</th>
                    <th class="p-3 text-start font-extrabold">الحد الأدنى</th>
                    <th class="p-3 text-start font-extrabold">الاستخدام</th>
                    <th class="p-3 text-start font-extrabold">ينتهي</th>
                    <th class="p-3 text-start font-extrabold">الحالة</th>
                    <th class="p-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($coupons as $coupon)
                    <tr>
                        <td class="p-3 font-extrabold" dir="ltr">{{ $coupon->code }}</td>
                        <td class="p-3">{{ $coupon->label() }}</td>
                        <td class="p-3 tabular-nums text-ink-soft">{{ $coupon->min_subtotal_minor?->format() ?? '—' }}</td>
                        <td class="p-3 tabular-nums text-ink-soft">{{ $coupon->used_count }}{{ $coupon->max_uses ? ' / '.$coupon->max_uses : '' }}</td>
                        <td class="p-3 text-ink-soft">@if ($coupon->expires_at)<x-admin.date :at="$coupon->expires_at" :time="false" />@else — @endif</td>
                        <td class="p-3">
                            <span class="text-[10px] font-extrabold {{ $coupon->is_active ? 'text-emerald-700' : 'text-ink-soft' }}">{{ $coupon->is_active ? 'مفعّل' : 'موقوف' }}</span>
                        </td>
                        <td class="p-3 text-end">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="{{ route('admin.coupons.edit', $coupon) }}" class="rounded-lg bg-surface-2 px-2 py-1.5 font-bold hover:bg-line">تعديل</a>
                                <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}" onsubmit="return confirm('تحذف الكوبون؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg px-2 py-1.5 font-bold text-rose-600 hover:bg-rose-50">حذف</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-8 text-center text-ink-soft">مفيش كوبونات.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $coupons->links('partials.pagination') }}</div>
@endsection
