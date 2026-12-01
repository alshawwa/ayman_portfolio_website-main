{{-- Lit header band for inner pages: breadcrumbs, timecode eyebrow, H1 and an optional intro (slot). --}}
@props(['breadcrumbs', 'title', 'eyebrow' => 'Portfolio'])
<header class="stage border-b border-white/10">
    <div class="container-page grid gap-6 pt-8 pb-12 md:pt-10 md:pb-16">
        <x-breadcrumbs :items="$breadcrumbs"/>
        <div class="grid gap-4">
            <span class="timecode text-orange"><span dir="ltr">{{ $eyebrow }}</span></span>
            <h1 class="text-4xl font-bold sm:text-6xl">{{ $title }}</h1>
            @if ($slot->isNotEmpty())
                <div class="prose-site max-w-[65ch] text-lg text-[#b9c3c8]">{{ $slot }}</div>
            @endif
        </div>
        <div class="ruler text-daylight" aria-hidden="true"></div>
    </div>
</header>
