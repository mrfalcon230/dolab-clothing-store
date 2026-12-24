@extends('layouts.app')

@section('title', 'استنى شوية — '.config('store.name'))

@section('content')
    <div class="shell max-w-lg pt-20 text-center">
        <span class="mx-auto grid size-16 place-items-center rounded-2xl bg-surface-2 text-ink-soft">
            <x-heroicon-o-clock class="size-7" />
        </span>
        <h1 class="mt-6 text-2xl font-extrabold">محاولات كتير في وقت قصير</h1>
        <p class="mt-3 text-sm leading-8 text-ink-soft">
            استنى دقيقة وجرّب تاني. لو محتاج مساعدة فورًا كلّمنا على واتساب.
        </p>
        <div class="mt-6 flex justify-center gap-3">
            <a href="{{ url()->previous() }}" class="btn btn-primary text-xs">رجوع</a>
            <a href="{{ \App\Support\WhatsApp::supportLink() }}" target="_blank" rel="noopener" class="btn btn-ghost text-xs">واتساب</a>
        </div>
    </div>
@endsection
