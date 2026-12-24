@extends('layouts.app')

@section('title', 'الاستبدال والاسترجاع — '.config('store.name'))

@section('content')
    <div class="shell max-w-3xl pt-10">
        <h1 class="text-3xl font-extrabold sm:text-4xl">الاستبدال والاسترجاع</h1>

        <div class="prose-ar mt-6 text-sm">
            <p><strong class="text-ink">١٤ يوم استبدال.</strong> من تاريخ استلامك للأوردر، تقدر تستبدل المقاس أو اللون بشرط إن القطعة متلبستش ومتغسلتش والتابع بتاعها موجود.</p>
            <p><strong class="text-ink">الاسترجاع.</strong> لو القطعة فيها عيب صناعة، بنستبدلها أو بنرجّع فلوسك كاملة ومش بتدفع شحن الرجوع.</p>
            <p><strong class="text-ink">طريقة الطلب.</strong> كلّمنا على واتساب برقم الأوردر وصورة للقطعة، وبنرتّب معاك المندوب.</p>
            <p><strong class="text-ink">الاستثناءات.</strong> القطع اللي بتتخصّص بالمقاس (لو أضفنا الخدمة دي بعدين) مش بترجع، وكذلك القطع اللي اتشالت منها التيكت.</p>
            <p>الشحن الأصلي مش بيترجع إلا لو المشكلة من عندنا.</p>
        </div>

        <a href="{{ \App\Support\WhatsApp::supportLink() }}" target="_blank" rel="noopener" class="btn btn-primary mt-6 text-xs">
            <x-heroicon-o-chat-bubble-left-right class="size-4" />
            ابدأ استبدال على واتساب
        </a>
    </div>
@endsection
