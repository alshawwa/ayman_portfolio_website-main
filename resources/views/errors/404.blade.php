@php
    // Error pages render outside the localized route groups; infer the locale from the URL.
    app()->setLocale(request()->segment(1) === 'en' ? 'en' : 'ar');
    $seo = \App\Support\Seo::make(__('site.errors.404'))->noindex();
@endphp
<x-layouts.app :seo="$seo">
    <section class="container-page grid min-h-[60vh] place-content-center justify-items-center gap-5 py-20 text-center">
        <span class="timecode text-6xl text-orange">00:04:04</span>
        <h1 class="text-3xl font-bold">{{ __('site.errors.404') }}</h1>
        <p class="text-mist">{{ __('site.errors.404_lead') }}</p>
        <a href="{{ localized_route('home') }}" class="btn-primary">{{ __('site.errors.back_home') }}</a>
    </section>
</x-layouts.app>
