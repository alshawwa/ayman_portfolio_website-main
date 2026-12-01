{{-- Work tile: graded cover, title over the image, timecode badge. `featured` fills a 2×2 bento cell. --}}
@props(['work', 'featured' => false, 'sizes' => '(min-width: 1024px) 360px, (min-width: 640px) 50vw, 100vw'])
@php($cover = $work->cover())
<a href="{{ $work->url() }}" {{ $attributes->class(['group relative block overflow-hidden rounded-xl bg-slate', 'lg:col-span-2 lg:row-span-2' => $featured]) }}>
    <div @class(['viewfinder grade aspect-[4/3] overflow-hidden', 'lg:aspect-auto lg:h-full' => $featured])>
        @if ($cover)
            <x-picture :media="$cover" :alt="$work->altFor()" :sizes="$featured ? '(min-width: 1024px) 720px, 100vw' : $sizes" class="size-full object-cover transition-transform duration-700 group-hover:scale-[1.04]"/>
        @elseif ($poster = $work->video()?->posterUrl())
            <img src="{{ $poster }}" alt="{{ $work->altFor() }}" width="480" height="360" loading="lazy" decoding="async" class="size-full object-cover transition-transform duration-700 group-hover:scale-[1.04]">
        @else
            <div class="grade-placeholder size-full transition-transform duration-700 group-hover:scale-[1.04]"></div>
        @endif
    </div>

    <span class="tile-shade"></span>

    @if ($work->video())
        <span class="play-badge z-[2] group-hover:scale-110 group-hover:bg-orange group-hover:text-ink"><x-glyph name="play" class="size-5"/></span>
    @endif

    @if ($timecode = $work->timecode())
        <span class="timecode absolute end-3 top-3 z-[2] rounded bg-ink/70 px-2 py-0.5 text-[0.65rem] text-daylight backdrop-blur-sm">{{ $timecode }}</span>
    @endif

    <div class="absolute inset-x-0 bottom-0 z-[2] grid gap-1 p-4 {{ $featured ? 'lg:p-7' : '' }}">
        <span class="text-xs text-orange">{{ $work->category->name }}</span>
        <h3 @class(['font-semibold text-daylight', 'text-base', 'lg:text-2xl' => $featured])>{{ $work->title }}</h3>
    </div>
</a>
