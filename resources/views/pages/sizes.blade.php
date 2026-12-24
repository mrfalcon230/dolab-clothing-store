@extends('layouts.app')

@section('title', 'دليل المقاسات — '.config('store.name'))

@section('content')
    <div class="shell max-w-3xl pt-10">
        <h1 class="text-3xl font-extrabold sm:text-4xl">دليل المقاسات</h1>
        <p class="mt-3 text-sm leading-8 text-ink-soft">
            المقاسات بالسنتيمتر ومقاسة على الجسم مش على القطعة. لو بين مقاسين، اختار الأكبر.
        </p>

        <div class="card mt-8 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-surface-2 text-xs">
                    <tr>
                        <th class="p-3 text-start font-extrabold">المقاس</th>
                        <th class="p-3 text-start font-extrabold">الصدر</th>
                        <th class="p-3 text-start font-extrabold">الطول</th>
                        <th class="p-3 text-start font-extrabold">الكتف</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ([['S', '88–94', '66', '42'], ['M', '95–101', '68', '44'], ['L', '102–108', '70', '46'], ['XL', '109–115', '72', '48'], ['XXL', '116–122', '74', '50']] as $row)
                        <tr>
                            <td class="p-3 font-extrabold">{{ $row[0] }}</td>
                            <td class="p-3 tabular-nums text-ink-soft">{{ $row[1] }}</td>
                            <td class="p-3 tabular-nums text-ink-soft">{{ $row[2] }}</td>
                            <td class="p-3 tabular-nums text-ink-soft">{{ $row[3] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="prose-ar mt-8 text-sm">
            <p><strong class="text-ink">إزاي تقيس؟</strong> حِطّ المتر تحت الإبط ولفّه على أوسع نقطة في الصدر، وخُد الطول من أعلى الكتف لحد آخر القطعة.</p>
            <p>البناطيل مقاسة بالوسط والسول، ولو بتحب اللبس الواسع خُد مقاس أكبر.</p>
        </div>
    </div>
@endsection
