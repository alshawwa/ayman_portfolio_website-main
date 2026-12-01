@php
    $video = $work->video();
    $gallery = $work->getMedia('gallery');
    $cover = $work->cover();
    $images = $gallery->map(fn ($media, $i) => [
        'src' => $media->getUrl('lg'),
        'alt' => $work->altFor($i + 1),
    ])->values();
@endphp
<x-layouts.app :seo="$seo">
    <article class="container-page py-10 md:py-14">
        @unless ($work->isPublished())
            <p class="mb-6 rounded-lg border border-orange bg-orange/10 p-4 text-sm">{{ __('site.work.draft') }}</p>
        @endunless

        <x-breadcrumbs :items="$breadcrumbs"/>

        <div class="mt-8 grid gap-10 lg:grid-cols-[minmax(0,1fr)_300px]">
            <div class="grid content-start gap-3">
                @if ($video)
                    <div x-data="videoEmbed(@js($video->embedUrl()))" class="viewfinder is-framed relative aspect-video overflow-hidden rounded-lg bg-slate">
                        <template x-if="playing">
                            <iframe :src="src" class="absolute inset-0 size-full" title="{{ $work->title }}" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
                        </template>
                        <a href="{{ $video->watchUrl() }}" x-show="!playing" @click.prevent="playing = true" class="group absolute inset-0" rel="noopener" target="_blank">
                            @if ($cover)
                                <x-picture :media="$cover" :alt="$work->altFor()" sizes="(min-width: 1024px) 800px, 100vw" eager class="size-full object-cover"/>
                            @elseif ($video->posterUrl())
                                <img src="{{ $video->posterUrl() }}" alt="{{ $work->altFor() }}" width="480" height="360" fetchpriority="high" class="size-full object-cover">
                            @endif
                            <span class="play-badge size-20 group-hover:scale-110"><x-glyph name="play" class="size-7"/></span>
                            <span class="sr-only">{{ __('site.work.play') }}</span>
                        </a>
                    </div>
                @elseif ($gallery->isNotEmpty())
                    <div x-data="lightbox(@js($images))" class="grid gap-3">
                        <button type="button" class="viewfinder grade block overflow-hidden rounded-lg bg-slate" @click="open(0)">
                            <x-picture :media="$gallery->first()" :alt="$work->altFor(1)" sizes="(min-width: 1024px) 800px, 100vw" eager class="max-h-[75vh] w-full object-contain"/>
                            <span class="sr-only">{{ __('site.work.open_image', ['n' => 1]) }}</span>
                        </button>

                        @if ($gallery->count() > 1)
                            <ul class="grid grid-cols-3 gap-3 sm:grid-cols-5">
                                @foreach ($gallery->skip(1) as $media)
                                    <li>
                                        <button type="button" class="viewfinder block aspect-square w-full overflow-hidden rounded-md bg-slate" @click="open({{ $loop->index + 1 }})">
                                            <x-picture :media="$media" :alt="$work->altFor($loop->index + 2)" sizes="160px" class="size-full object-cover"/>
                                            <span class="sr-only">{{ __('site.work.open_image', ['n' => $loop->index + 2]) }}</span>
                                        </button>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <div x-cloak x-show="current" x-transition.opacity x-ref="dialog" tabindex="-1" role="dialog" aria-modal="true"
                             class="fixed inset-0 z-50 grid place-items-center bg-ink/95 p-4 outline-none"
                             @keydown.escape="close()" @keydown.arrow-right="step(document.dir === 'rtl' ? -1 : 1)" @keydown.arrow-left="step(document.dir === 'rtl' ? 1 : -1)" @click.self="close()">
                            <template x-if="current">
                                <img :src="current.src" :alt="current.alt" class="max-h-[88vh] max-w-full rounded object-contain">
                            </template>
                            <button type="button" class="absolute end-4 top-4 rounded-full bg-slate p-2" @click="close()"><x-glyph name="close"/><span class="sr-only">{{ __('site.lightbox.close') }}</span></button>
                            <template x-if="images.length > 1">
                                <div class="absolute inset-x-4 bottom-6 flex justify-between">
                                    <button type="button" class="rounded-full bg-slate p-3" @click="step(-1)"><x-glyph name="chevron" class="size-5 rotate-180 rtl:rotate-0"/><span class="sr-only">{{ __('site.lightbox.previous') }}</span></button>
                                    <span class="timecode self-center text-mist" x-text="`${index + 1} / ${images.length}`"></span>
                                    <button type="button" class="rounded-full bg-slate p-3" @click="step(1)"><x-glyph name="chevron" class="size-5 rtl:rotate-180"/><span class="sr-only">{{ __('site.lightbox.next') }}</span></button>
                                </div>
                            </template>
                        </div>
                    </div>
                @endif
            </div>

            <aside class="grid content-start gap-5">
                <h1 class="text-3xl font-bold">{{ $work->title }}</h1>

                <div class="flex flex-wrap gap-2 text-sm">
                    <a href="{{ $work->category->url() }}" class="chip py-0.5">{{ $work->category->name }}</a>
                    @if ($work->timecode())
                        <span class="chip timecode py-0.5">{{ $work->timecode() }}</span>
                    @endif
                </div>

                <dl class="grid gap-2 rounded-lg bg-slate p-4 text-sm">
                    @foreach (array_filter([
                        'client' => $work->client,
                        'date' => $work->produced_on?->translatedFormat('F Y'),
                        'duration' => $work->video_duration ? $work->timecode() : null,
                    ]) as $label => $value)
                        <div class="flex justify-between gap-4">
                            <dt class="text-mist">{{ __("site.work.{$label}") }}</dt>
                            <dd class="text-end">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>

                @if ($work->description)
                    <div class="prose-site text-[#b9c3c8]">{!! nl2br(e($work->description)) !!}</div>
                @endif

                <a href="{{ localized_route('home', ['work' => $work->id]) }}#contact" class="btn-primary">{{ __('site.work.cta') }}</a>
            </aside>
        </div>

        @if ($related->isNotEmpty())
            <section class="mt-20">
                <h2 class="mb-6 text-2xl font-bold">{{ __('site.work.similar') }}</h2>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($related as $item)
                        <x-work-card :work="$item" sizes="(min-width: 1024px) 270px, 50vw"/>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($previous || $next)
            <nav class="mt-10 flex justify-between gap-4 border-t border-white/10 pt-6 text-sm">
                @if ($previous)
                    <a href="{{ $previous->url() }}" rel="prev" class="chip">‹ {{ __('site.work.previous') }}</a>
                @endif
                @if ($next)
                    <a href="{{ $next->url() }}" rel="next" class="chip ms-auto">{{ __('site.work.next') }} ›</a>
                @endif
            </nav>
        @endif
    </article>
</x-layouts.app>
