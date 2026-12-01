{{-- Section opener: outlined slate number, timecode eyebrow, title, lead, over a timeline ruler. --}}
@props(['number' => null, 'eyebrow', 'title', 'lead' => null])
<header {{ $attributes->class('mb-12 grid gap-6') }}>
    <div class="ruler" aria-hidden="true"></div>
    <div class="flex flex-wrap items-end gap-x-8 gap-y-3">
        @if ($number)
            <span class="slate-number text-7xl opacity-40 sm:text-8xl" aria-hidden="true">{{ $number }}</span>
        @endif
        <div class="grid min-w-0 flex-1 gap-2">
            <span class="timecode text-orange"><span dir="ltr">{{ $eyebrow }}</span></span>
            <h2 class="text-3xl font-bold sm:text-5xl">{{ $title }}</h2>
            @if ($lead)
                <p class="max-w-[60ch] text-lg opacity-70">{{ $lead }}</p>
            @endif
        </div>
    </div>
</header>
