@props(['seo'])
@php
    $locale = app()->getLocale();
    $locales = config('site.locales');
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locales[$locale]['dir'] }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $seo->title }}</title>
    @if ($seo->description)
        <meta name="description" content="{{ $seo->description }}">
    @endif
    <meta name="robots" content="{{ $seo->indexable ? 'index, follow, max-image-preview:large' : 'noindex, nofollow' }}">
    <link rel="canonical" href="{{ $seo->canonical }}">
    @foreach ($seo->alternates as $hreflang => $url)
        <link rel="alternate" hreflang="{{ $hreflang }}" href="{{ $url }}">
    @endforeach
    @isset($seo->alternates['ar'])
        <link rel="alternate" hreflang="x-default" href="{{ $seo->alternates['ar'] }}">
    @endisset

    <meta property="og:type" content="{{ $seo->type }}">
    <meta property="og:site_name" content="{{ $profile->name }}">
    <meta property="og:title" content="{{ $seo->title }}">
    <meta property="og:url" content="{{ $seo->canonical }}">
    <meta property="og:locale" content="{{ $locales[$locale]['og'] }}">
    @if ($seo->description)
        <meta property="og:description" content="{{ $seo->description }}">
    @endif
    @if ($seo->image)
        <meta property="og:image" content="{{ $seo->image }}">
        <meta name="twitter:card" content="summary_large_image">
    @endif

    <meta name="theme-color" content="#12171B">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if ($jsonLd = $seo->jsonLd())
        <script type="application/ld+json">{!! $jsonLd !!}</script>
    @endif
</head>
<body class="flex min-h-dvh flex-col">
    <a href="#main" class="sr-only z-50 rounded bg-orange px-4 py-2 text-ink focus:not-sr-only focus:fixed focus:start-4 focus:top-4">{{ __('site.skip') }}</a>

    @include('partials.header')

    <main id="main" class="flex-1">
        {{ $slot }}
    </main>

    @include('partials.footer')
</body>
</html>
