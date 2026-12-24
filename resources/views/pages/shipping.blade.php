@extends('layouts.app')

@section('title', 'الشحن والتوصيل — '.config('store.name'))

@section('content')
    <div class="shell max-w-4xl pt-10">
        <h1 class="text-3xl font-extrabold sm:text-4xl">الشحن والتوصيل</h1>
        <p class="mt-3 text-sm leading-8 text-ink-soft">
            بنشحن لكل محافظات مصر. الشحن مجاني للأوردرات فوق
            {{ \App\Support\Money::fromMinor((int) config('store.free_shipping_threshold_minor'))->format() }}،
            وباقي الأوردرات بتتحسب حسب المحافظة. رسوم التحصيل بتتضاف بس على أوردرات الدفع عند الاستلام.
        </p>

        <div class="card mt-8 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-surface-2 text-xs">
                    <tr>
                        <th class="p-3 text-start font-extrabold">المحافظة</th>
                        <th class="p-3 text-start font-extrabold">سعر الشحن</th>
                        <th class="p-3 text-start font-extrabold">رسوم التحصيل</th>
                        <th class="p-3 text-start font-extrabold">مدة التوصيل</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($governorates as $governorate)
                        <tr>
                            <td class="p-3 font-bold">{{ $governorate->name }}</td>
                            <td class="p-3 tabular-nums text-ink-soft">{{ $governorate->shipping()->format() }}</td>
                            <td class="p-3 tabular-nums text-ink-soft">{{ $governorate->codFee()->isZero() ? 'مجانًا' : $governorate->codFee()->format() }}</td>
                            <td class="p-3 tabular-nums text-ink-soft">{{ $governorate->delivery_days }} أيام</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="prose-ar mt-8 text-sm">
            <p>أيام العمل من السبت للخميس، والعطلات الرسمية مش بتتحسب. الأوردرات اللي بتتأكد بعد ٤ العصر بتتحسب من اليوم اللي بعده.</p>
            <p>لو المندوب حاول يوصل ومحدش رد مرتين، الأوردر بيرجع لنا وبنكلّمك على واتساب نحدد موعد تاني.</p>
        </div>
    </div>
@endsection
