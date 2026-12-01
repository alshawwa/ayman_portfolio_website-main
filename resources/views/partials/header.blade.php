@php
    $home = localized_route('home');
    $links = [
        'skills' => $home.'#skills',
        'equipment' => $home.'#equipment',
        'experience' => $home.'#experience',
        'portfolio' => localized_route('portfolio'),
    ];
    $otherLocale = collect(config('site.locales'))->keys()->first(fn ($code) => $code !== app()->getLocale());
    $switchUrl = $seo->alternates[$otherLocale] ?? localized_route('home', [], $otherLocale);
@endphp
<header x-data="{ open: false }" x-effect="document.documentElement.style.overflow = open ? 'hidden' : ''" @keydown.escape.window="open = false" class="sticky top-0 z-40 border-b border-white/10 bg-ink/90 backdrop-blur-md">
    <div class="container-page flex h-16 items-center gap-6">
        <a href="{{ $home }}" class="flex items-center gap-3" aria-label="{{ $profile->name }}">
            <x-logo class="size-9 text-daylight"/>
            <span class="hidden leading-tight sm:block">
                <span class="block font-display text-base font-bold">{{ $profile->name }}</span>
                <span class="timecode block text-[0.6rem] text-mist">{{ $profile->translate('name', 'en') }}</span>
            </span>
        </a>

        <nav aria-label="{{ __('site.nav.menu') }}" class="hidden flex-1 justify-center gap-1 md:flex">
            @foreach ($links as $key => $url)
                <a href="{{ $url }}" class="rounded-full px-3 py-1 text-sm text-mist transition-colors hover:bg-white/5 hover:text-daylight">{{ __("site.nav.{$key}") }}</a>
            @endforeach
        </nav>

        <div class="ms-auto flex items-center gap-2 md:ms-0">
            <a href="{{ $switchUrl }}" hreflang="{{ $otherLocale }}" lang="{{ $otherLocale }}" class="chip px-3 text-xs">{{ __('site.nav.switch') }}</a>
            <a href="{{ $home }}#contact" class="btn-primary hidden px-4 py-1.5 text-sm sm:inline-flex">{{ __('site.nav.contact') }}</a>
            <button type="button" class="p-2 md:hidden" @click="open = true" :aria-expanded="open" aria-controls="mobile-menu">
                <x-glyph name="menu"/>
                <span class="sr-only">{{ __('site.nav.menu') }}</span>
            </button>
        </div>
    </div>

    <div class="playhead h-0.5 bg-orange" aria-hidden="true"></div>

    {{-- Teleported to <body>: the header's backdrop-filter would otherwise trap this fixed overlay inside the header box. --}}
    <template x-teleport="body">
        <div id="mobile-menu" x-cloak x-show="open" x-transition.opacity.duration.200ms class="stage fixed inset-0 z-50 flex flex-col px-4 pt-3 pb-8 md:hidden" role="dialog" aria-modal="true" aria-label="{{ __('site.nav.menu') }}" @keydown.escape="open = false">
            <div class="flex h-12 items-center justify-between border-b border-white/10 pb-3">
                <x-logo class="size-9 text-daylight"/>
                <button type="button" class="rounded-full p-2 hover:bg-white/5" @click="open = false">
                    <x-glyph name="close"/>
                    <span class="sr-only">{{ __('site.nav.close') }}</span>
                </button>
            </div>

            <nav class="mt-8 flex flex-col" @click="open = false">
                @foreach ([...$links, 'contact' => $home.'#contact'] as $key => $url)
                    <a href="{{ $url }}" class="flex items-baseline gap-4 border-b border-white/5 py-4 font-display text-3xl font-bold transition-colors hover:text-orange">
                        <span class="timecode text-xs text-orange">{{ sprintf('%02d', $loop->iteration) }}</span>
                        {{ __("site.nav.{$key}") }}
                    </a>
                @endforeach
            </nav>

            <div class="mt-auto grid gap-4">
                <a href="{{ $switchUrl }}" hreflang="{{ $otherLocale }}" lang="{{ $otherLocale }}" class="chip justify-self-start">{{ __('site.nav.switch') }}</a>
                @if ($whatsapp = $profile->whatsappUrl())
                    <a href="{{ $whatsapp }}" class="btn-primary w-full py-3.5" rel="noopener" target="_blank">
                        <x-glyph name="whatsapp" class="size-5"/> {{ __('site.contact.whatsapp_cta') }}
                    </a>
                @endif
            </div>
        </div>
    </template>
</header>
