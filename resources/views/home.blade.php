@extends('layouts.app')

@section('content')

    {{-- ───────────────────────────── Hero ───────────────────────────── --}}
    <section class="shell pt-8 lg:pt-14">
        <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-10">
            <div class="lg:col-span-6">
                <span class="chip bg-surface">
                    <span class="size-1.5 rounded-full bg-accent"></span>
                    كوليكشن شتاء ٢٠٢٦ وصل
                </span>

                <h1 class="mt-6 text-balance text-[2.6rem] font-extrabold leading-[1.12] sm:text-6xl lg:text-[4.1rem]">
                    هدوم تستاهل
                    <span class="relative inline-block text-accent">
                        تتعلّق في دولابك
                        <svg class="absolute -bottom-1 start-0 w-full text-accent/25" viewBox="0 0 200 12" fill="none" preserveAspectRatio="none">
                            <path d="M2 9C40 3 90 2 198 6" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                        </svg>
                    </span>.
                </h1>

                <p class="mt-6 max-w-lg text-base leading-8 text-ink-soft sm:text-lg sm:leading-9">
                    قطع بسيطة، قطن مصري، ومقاسات حقيقية. كل مقاس وكل لون له مخزون لوحده،
                    فمش هتطلب حاجة خلصت وتستنى مكالمة تعتذر.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ route('products.index') }}" class="btn btn-primary">
                        اتفرج على الكوليكشن
                        <x-heroicon-o-arrow-left class="size-4" />
                    </a>
                    <a href="{{ route('pages.sizes') }}" class="btn btn-ghost">
                        <x-heroicon-o-scale class="size-4" />
                        دليل المقاسات
                    </a>
                </div>

                <dl class="mt-12 grid max-w-lg grid-cols-3 gap-4 border-t border-line pt-7">
                    <div>
                        <dt class="text-xs font-bold text-ink-soft">شحن لكل</dt>
                        <dd class="mt-1 text-lg font-extrabold">٢٧ محافظة</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold text-ink-soft">التوصيل</dt>
                        <dd class="mt-1 text-lg font-extrabold">٢ : ٤ أيام</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold text-ink-soft">الاستبدال</dt>
                        <dd class="mt-1 text-lg font-extrabold">١٤ يوم</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-6">
                <div class="relative mx-auto max-w-xl">
                    <div class="absolute -inset-3 rounded-[2.6rem] bg-accent-soft lg:-inset-4"></div>
                    <img
                        src="/images/hero.jpg"
                        alt="من كوليكشن دولاب"
                        class="relative aspect-[4/5] w-full rounded-[2.2rem] object-cover shadow-[0_30px_60px_-30px_rgba(0,0,0,0.35)]"
                    >

                    <div class="absolute bottom-4 start-4 end-4 flex items-center gap-3 rounded-2xl border border-line bg-surface/95 p-3 backdrop-blur sm:start-auto sm:w-64">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-ink text-canvas">
                            <x-heroicon-o-squares-2x2 class="size-5" />
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-extrabold">مخزون لكل مقاس × لون</p>
                            <p class="truncate text-[11px] text-ink-soft">{{ $variantCount }} تركيبة متاحة دلوقتي</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ─────────────────────────── Trust strip ─────────────────────────── --}}
    <section class="shell mt-14">
        <ul class="grid gap-px overflow-hidden rounded-3xl border border-line bg-line sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['icon' => 'banknotes', 'title' => 'دفع عند الاستلام', 'text' => 'شوف الهدوم الأول وبعدين ادفع'],
                ['icon' => 'truck', 'title' => 'شحن سريع', 'text' => '٢ : ٤ أيام عمل لكل المحافظات'],
                ['icon' => 'arrow-path-rounded-square', 'title' => 'استبدال ١٤ يوم', 'text' => 'المقاس مش مظبوط؟ بنستبدله'],
                ['icon' => 'chat-bubble-left-right', 'title' => 'دعم على واتساب', 'text' => 'بنسأل ونساعد قبل وبعد الأوردر'],
            ] as $item)
                <li class="flex items-start gap-3 bg-surface p-5">
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-surface-2 text-ink">
                        <x-dynamic-component :component="'heroicon-o-'.$item['icon']" class="size-5" />
                    </span>
                    <div>
                        <p class="text-sm font-extrabold">{{ $item['title'] }}</p>
                        <p class="mt-1 text-xs leading-6 text-ink-soft">{{ $item['text'] }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </section>

    {{-- ──────────────────────────── Categories ──────────────────────────── --}}
    <section class="shell mt-20">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold tracking-[0.2em] text-ink-soft">تصفّح</p>
                <h2 class="mt-2 text-2xl font-extrabold sm:text-3xl">اختار من غير ما تدوّر كتير</h2>
            </div>
            <a href="{{ route('products.index') }}" class="hidden items-center gap-1.5 text-sm font-bold text-accent hover:underline sm:flex">
                كل الأقسام
                <x-heroicon-o-arrow-left class="size-4" />
            </a>
        </div>

        <div class="mt-7 grid grid-cols-2 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($categories as $category)
                <a
                    href="{{ route('products.index', ['category' => $category->slug]) }}"
                    class="group relative overflow-hidden rounded-[1.4rem] bg-surface-2"
                >
                    <img
                        src="{{ $category->image }}"
                        alt="{{ $category->name }}"
                        loading="lazy"
                        class="aspect-[3/4] w-full object-cover transition duration-500 group-hover:scale-105"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/10 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-4 text-white">
                        <p class="text-base font-extrabold">{{ $category->name }}</p>
                        <p class="mt-0.5 text-[11px] font-semibold text-white/70">{{ $category->products_count }} قطعة</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ───────────────────────────── Featured ───────────────────────────── --}}
    <section class="shell mt-20">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold tracking-[0.2em] text-ink-soft">مختارة بعناية</p>
                <h2 class="mt-2 text-2xl font-extrabold sm:text-3xl">الأكثر طلبًا</h2>
            </div>
            <a href="{{ route('products.index') }}" class="flex items-center gap-1.5 text-sm font-bold text-accent hover:underline">
                شوف الكل
                <x-heroicon-o-arrow-left class="size-4" />
            </a>
        </div>

        <div class="mt-7 grid grid-cols-2 gap-x-5 gap-y-9 lg:grid-cols-4">
            @foreach ($featured as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    {{-- ─────────────────────── Variant stock explainer ─────────────────────── --}}
    @if ($matrixProduct)
        <section class="shell mt-24">
            <div class="overflow-hidden rounded-[2rem] border border-line bg-surface">
                <div class="grid gap-10 p-7 lg:grid-cols-2 lg:gap-14 lg:p-12">
                    <div>
                        <p class="text-xs font-bold tracking-[0.2em] text-accent">الفرق الحقيقي</p>
                        <h2 class="mt-3 text-2xl font-extrabold leading-snug sm:text-[2rem]">
                            كل مقاس له مخزون لوحده.
                            <span class="text-ink-soft">مش رقم واحد للقطعة كلها.</span>
                        </h2>
                        <p class="mt-4 text-sm leading-8 text-ink-soft">
                            لو الـ M خلص والـ L موجود، بتشوف ده في صفحة المنتج قبل ما تضغط «ضيف للسلة».
                            ولو حد تاني اشترى آخر قطعة وإنت في الشيك أوت، بنوقف الأوردر ونقولك بدل ما نأخد فلوسك.
                        </p>

                        <ul class="mt-6 space-y-3 text-sm">
                            @foreach ([
                                'منع البيع الزيادة بقفل على صف المخزون داخل transaction',
                                'سجل حركة مخزون لكل قطعة: مبيعات، إلغاء، توريد',
                                'تنبيه في لوحة التحكم للمقاسات اللي خلاص هتخلص',
                            ] as $point)
                                <li class="flex items-start gap-2.5">
                                    <x-heroicon-o-check-circle class="mt-0.5 size-5 shrink-0 text-success" />
                                    <span class="leading-7 text-ink-soft">{{ $point }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="rounded-2xl border border-line bg-canvas p-5">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-sm font-extrabold">{{ $matrixProduct->name }}</p>
                            <span class="chip">{{ $matrixProduct->totalStock() }} قطعة</span>
                        </div>

                        <div class="mt-4 overflow-x-auto no-scrollbar">
                            <table class="w-full border-separate border-spacing-1.5 text-center text-xs">
                                <thead>
                                    <tr>
                                        <th class="w-10"></th>
                                        @foreach ($matrixProduct->colors() as $color)
                                            <th class="pb-1 font-bold text-ink-soft">
                                                <span class="inline-block size-3 rounded-full ring-1 ring-line" style="background-color: {{ $color->hex }}"></span>
                                                <span class="mt-1 block text-[10px]">{{ $color->name }}</span>
                                            </th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($matrixProduct->variants->pluck('size')->filter()->unique('id')->sortBy('sort_order') as $size)
                                        <tr>
                                            <th class="text-[11px] font-extrabold text-ink-soft">{{ $size->name }}</th>
                                            @foreach ($matrixProduct->colors() as $color)
                                                @php $variant = $matrixProduct->variantFor($size->id, $color->id); @endphp
                                                <td>
                                                    @if ($variant && $variant->stock > 0)
                                                        <span class="grid h-9 place-items-center rounded-lg font-bold tabular-nums {{ $variant->isLowStock() ? 'bg-amber-100 text-amber-900' : 'bg-surface-2 text-ink' }}">
                                                            {{ $variant->stock }}
                                                        </span>
                                                    @else
                                                        <span class="grid h-9 place-items-center rounded-lg border border-dashed border-line text-ink-soft/50">—</span>
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <p class="mt-3 text-[11px] leading-6 text-ink-soft">
                            الأرقام دي مخزون حقيقي من قاعدة البيانات، وبتنقص أول ما أوردر يتأكد.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ─────────────────────────── Payments band ─────────────────────────── --}}
    <section class="shell mt-20">
        <div class="grid gap-4 lg:grid-cols-3">
            @foreach (app(\App\Payments\PaymentManager::class)->available() as $gateway)
                <div class="card flex items-start gap-4 p-6">
                    <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-accent-soft text-accent">
                        <x-dynamic-component :component="'heroicon-o-'.$gateway->icon()" class="size-5" />
                    </span>
                    <div>
                        <p class="text-sm font-extrabold">{{ $gateway->label() }}</p>
                        <p class="mt-1.5 text-xs leading-6 text-ink-soft">{{ $gateway->description() }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ──────────────────────────── New arrivals ──────────────────────────── --}}
    <section class="shell mt-20">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold tracking-[0.2em] text-ink-soft">لسه نازل</p>
                <h2 class="mt-2 text-2xl font-extrabold sm:text-3xl">وصل حديثًا</h2>
            </div>
            <a href="{{ route('products.index', ['sort' => 'newest']) }}" class="flex items-center gap-1.5 text-sm font-bold text-accent hover:underline">
                الجديد كله
                <x-heroicon-o-arrow-left class="size-4" />
            </a>
        </div>

        <div class="mt-7 grid grid-cols-2 gap-x-5 gap-y-9 lg:grid-cols-4">
            @foreach ($newest as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    {{-- ────────────────────────────── WhatsApp CTA ────────────────────────────── --}}
    <section class="shell mt-20">
        <div class="relative overflow-hidden rounded-[2rem] bg-ink px-7 py-12 text-canvas lg:px-14">
            <div class="absolute -end-16 -top-16 size-64 rounded-full bg-accent/20 blur-2xl"></div>
            <div class="relative grid items-center gap-8 lg:grid-cols-2">
                <div>
                    <h2 class="text-2xl font-extrabold sm:text-3xl">مش عارف مقاسك؟ كلّمنا.</h2>
                    <p class="mt-3 max-w-md text-sm leading-7 text-canvas/70">
                        ابعتلنا طولك ووزنك على واتساب، ونساعدك تختار المقاس الصح قبل ما تطلب.
                        ولو عايز تطلب على واتساب مباشرة، بنجهزلك الأوردر ونبعتلك لينك الدفع.
                    </p>
                </div>
                <div class="flex flex-wrap gap-3 lg:justify-end">
                    <a href="{{ \App\Support\WhatsApp::supportLink() }}" target="_blank" rel="noopener" class="btn btn-accent">
                        <x-heroicon-o-chat-bubble-left-right class="size-4" />
                        افتح واتساب
                    </a>
                    <a href="{{ route('products.index') }}" class="btn border border-canvas/25 text-canvas hover:bg-canvas/10">
                        كمّل تسوّق
                    </a>
                </div>
            </div>
        </div>
    </section>

@endsection
