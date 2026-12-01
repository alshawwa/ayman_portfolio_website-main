@php
    // Section numbers follow what is actually rendered (the hero is 01), so hidden sections never leave gaps.
    $sections = array_keys(array_filter([
        'skills' => $skills->isNotEmpty(),
        'equipment' => $equipment->isNotEmpty(),
        'experience' => $experiences->isNotEmpty(),
        'portfolio' => true,
        'contact' => true,
    ]));
    $numberOf = fn (string $section): string => sprintf('%02d', array_search($section, $sections, true) + 2);
@endphp
<x-layouts.app :seo="$seo">

    {{-- ① Hero: the viewfinder --}}
    <section class="stage">
        <div class="container-page grid items-center gap-10 pt-6 pb-12 md:grid-cols-[1fr_minmax(0,400px)] md:gap-16 md:pt-8 md:pb-14">
            <div class="grid gap-6">
                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-sm">
                    <span class="timecode flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1 text-daylight">
                        <span class="size-2 animate-blink rounded-full bg-[#e5484d]"></span>REC
                    </span>
                    <span class="text-orange">{{ $profile->title }}</span>
                    <span class="text-mist">· {{ $profile->location ?: __('site.geo.full') }}</span>
                </div>

                {{-- Headline supports *emphasis* (shown in orange) and line breaks. --}}
                <h1 class="text-[2.6rem] leading-[1.15] font-bold sm:text-6xl lg:text-7xl rtl:leading-[1.75]">{!! str(e($profile->headline ?: $profile->name))->replaceMatches('/\*(.+?)\*/u', '<em class="text-orange not-italic">$1</em>')->replace("\n", '<br>') !!}</h1>

                @if ($profile->bio)
                    <p class="max-w-[54ch] text-lg leading-relaxed text-[#b9c3c8]">{{ $profile->bio }}</p>
                @endif

                <div class="flex flex-wrap gap-3">
                    <a href="#portfolio" class="btn-primary group px-6 py-3">
                        {{ __('site.hero.cta_work') }}
                        <x-glyph name="arrow" class="size-5 transition-transform group-hover:translate-x-1 rtl:-scale-x-100 rtl:group-hover:-translate-x-1"/>
                    </a>
                    <a href="#contact" class="btn-outline px-6 py-3">{{ __('site.hero.cta_contact') }}</a>
                </div>

                {{-- Stats sit on a timeline ruler. --}}
                <div class="mt-2 max-w-lg">
                    <div class="ruler text-daylight"></div>
                    <dl class="grid grid-cols-3 divide-x divide-white/10 rtl:divide-x-reverse">
                        @foreach (array_filter([
                            'years' => $profile->yearsOfExperience() ? '+'.$profile->yearsOfExperience() : null,
                            'clients' => $experiences->count() ?: null,
                            'specialties' => $tree->roots()->count() ?: null,
                        ]) as $label => $value)
                            <div class="flex flex-col-reverse gap-1 px-4 pt-4 first:ps-0">
                                <dt class="text-sm text-mist">{{ __("site.hero.{$label}") }}</dt>
                                <dd class="font-display text-4xl font-bold text-orange">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>

            <div class="relative mx-auto w-full max-w-[400px]">
                <div class="viewfinder is-framed grade relative aspect-[4/5] overflow-hidden rounded-2xl bg-slate shadow-2xl shadow-black/50 ring-1 ring-white/10">
                    <x-picture :media="$profile->getFirstMedia('hero')" :alt="$profile->name.' — '.$profile->title" sizes="(min-width: 768px) 400px, 100vw" eager class="size-full object-cover"/>
                    @unless ($profile->hasMedia('hero'))
                        <div class="grade-placeholder absolute inset-0"></div>
                        <x-logo class="absolute inset-0 m-auto size-28 text-daylight/20" mark="currentColor" accent="rgb(240 138 60 / .35)"/>
                    @endunless

                    {{-- Camera HUD --}}
                    <span class="hud start-6 top-6 flex items-center gap-2"><span class="size-2 animate-blink rounded-full bg-[#e5484d]"></span>REC</span>
                    <span class="hud end-6 top-6" x-data="timecode" x-text="value">00:00:00:00</span>
                    <span class="focus-point"></span>
                    <span class="hud inset-x-6 bottom-6 flex justify-between"><span>ISO 400</span><span>f/2.8</span><span>1/125</span><span>4K 25p</span></span>
                    {{-- Physical right-3: logical insets would follow the vertical writing mode. --}}
                    <span class="hud top-1/2 right-3 -translate-y-1/2 text-[0.55rem] text-white/50 [writing-mode:vertical-rl]">Capture it · Cut it · Tell it</span>
                </div>
            </div>
        </div>

        {{-- Specialties ticker --}}
        @if (($specialties = $tree->roots()->pluck('name'))->isNotEmpty())
            <div class="marquee border-y border-white/10 bg-slate/60 py-4 font-display text-xl font-semibold text-daylight/90 sm:text-2xl">
                @foreach ([false, true] as $copy)
                    <div class="marquee-track" @if ($copy) aria-hidden="true" @endif>
                        @foreach ($specialties as $specialty)
                            <span class="px-6">{{ $specialty }}</span>
                            <span class="size-2 rotate-45 bg-orange"></span>
                        @endforeach
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- ② Skills & tools --}}
    @if ($skills->isNotEmpty())
        <section id="skills" class="section-panel py-24">
            <div class="reveal container-page">
                <x-section-heading :number="$numberOf('skills')" eyebrow="Skills · Tools" :title="__('site.skills.title')" :lead="__('site.skills.lead')"/>

                <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($skills as $skill)
                        <li class="group relative grid content-start gap-3 overflow-hidden rounded-xl border border-white/10 bg-slate/40 p-6 transition-colors duration-300 hover:border-orange/40 hover:bg-slate/80">
                            <span class="timecode absolute end-5 top-5 text-[0.65rem] text-mist/40 group-hover:text-orange">{{ sprintf('%02d', $loop->iteration) }}</span>
                            @if ($skill->icon)
                                <span class="grid size-12 place-items-center rounded-lg bg-teal/15 text-teal-light transition-colors group-hover:bg-orange group-hover:text-ink">
                                    <x-glyph :name="$skill->icon->value" class="size-6"/>
                                </span>
                            @endif
                            <h3 class="text-lg font-semibold">{{ $skill->title }}</h3>
                            @if ($skill->description)
                                <p class="text-[0.95rem] text-mist">{{ $skill->description }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>

                <div class="mt-16 grid gap-10 lg:grid-cols-2">
                    @if ($tools->isNotEmpty())
                        <div class="grid content-start gap-4">
                            <h3 class="text-lg font-semibold">{{ __('site.skills.tools') }}</h3>
                            <ul class="flex flex-wrap gap-2">
                                @foreach ($tools as $tool)
                                    <li class="flex items-center gap-2.5 rounded-lg border border-white/10 bg-white/5 px-4 py-2.5">
                                        <x-picture :media="$tool->getFirstMedia('logo')" alt="" sizes="28px" class="size-7 object-contain"/>
                                        <span class="font-mono text-sm" dir="ltr">{{ $tool->name }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- "How I work" as clips on an edit track. --}}
                    @if ($profile->traits)
                        <div class="grid content-start gap-4">
                            <h3 class="text-lg font-semibold">{{ __('site.skills.traits') }}</h3>
                            <div class="flex items-stretch gap-2 rounded-xl border border-white/10 bg-ink p-2.5">
                                <span class="timecode grid place-items-center rounded-md bg-slate px-2 text-[0.6rem] text-mist" aria-hidden="true">V1</span>
                                <ul class="flex flex-1 flex-wrap gap-1.5">
                                    @foreach ($profile->traits as $trait)
                                        <li @class([
                                            'clip px-3.5 py-2 text-sm',
                                            'border-teal-ink bg-teal' => $loop->index % 3 === 0,
                                            'border-slate-line bg-slate' => $loop->index % 3 === 1,
                                            'border-[#c76d27] bg-orange text-ink' => $loop->index % 3 === 2,
                                        ])>{{ $trait }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- ③ Equipment --}}
    @if ($equipment->isNotEmpty())
        <section id="equipment" class="stage py-24" x-data="{ tab: '{{ $equipment->keys()->first() }}' }">
            <div class="reveal container-page">
                <x-section-heading :number="$numberOf('equipment')" eyebrow="Gear" :title="__('site.equipment.title')" :lead="__('site.equipment.lead')"/>

                <div class="mb-10 inline-flex gap-1 rounded-full border border-white/10 bg-white/5 p-1" role="tablist">
                    @foreach ($equipmentKinds as $kind)
                        @if ($equipment->has($kind->value))
                            <button type="button" role="tab" class="rounded-full px-5 py-2 text-sm transition-colors aria-selected:bg-daylight aria-selected:text-ink" :aria-selected="tab === '{{ $kind->value }}'" @click="tab = '{{ $kind->value }}'" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $kind->getLabel() }}</button>
                        @endif
                    @endforeach
                </div>

                @foreach ($equipment as $kind => $items)
                    <ul role="tabpanel" x-show="tab === '{{ $kind }}'" @if (! $loop->first) x-cloak @endif class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($items as $item)
                            <li class="group overflow-hidden rounded-xl border border-white/10 bg-slate/70">
                                <div class="viewfinder grade relative grid aspect-[4/3] place-items-center bg-ink/60">
                                    @if ($image = $item->getFirstMedia('image'))
                                        <x-picture :media="$image" :alt="$item->name" sizes="(min-width: 1024px) 270px, 50vw" class="absolute inset-0 size-full object-cover"/>
                                    @else
                                        <x-glyph :name="$kind === 'editing' ? 'film' : 'camera'" class="size-14 text-mist/30"/>
                                    @endif
                                    @if ($item->brand)
                                        <span class="timecode absolute start-3 top-3 z-20 rounded bg-ink/70 px-2 py-0.5 text-[0.6rem] text-orange">{{ $item->brand }}</span>
                                    @endif
                                </div>
                                <div class="grid gap-1.5 p-5">
                                    <h3 class="font-semibold" dir="auto">{{ $item->name }}</h3>
                                    @if ($item->specs)
                                        <p class="text-sm text-mist">{{ $item->specs }}</p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ④ Experience: collaborations as clips on an edit timeline --}}
    @if ($experiences->isNotEmpty())
        @php
            $from = $experiences->min(fn ($experience) => $experience->started_on->year);
            $to = now()->year + 1;
            $years = range($from, $to - 1);
        @endphp
        <section id="experience" class="section-panel py-24" x-data="{ all: false }">
            <div class="reveal container-page">
                <x-section-heading :number="$numberOf('experience')" eyebrow="Experience" :title="__('site.experience.title')" :lead="__('site.experience.lead')"/>

                <div class="overflow-hidden rounded-2xl border border-white/10 bg-ink p-4 sm:p-6">
                    {{-- Year ruler (aligned with the tracks column) --}}
                    <div class="grid gap-x-6 md:grid-cols-[16rem_1fr]">
                        <span class="timecode hidden self-end pb-2 text-[0.6rem] text-mist md:block"><span dir="ltr">{{ count($years) }} YEARS · {{ $experiences->count() }} TRACKS</span></span>
                        <div class="relative h-8 border-b border-white/15" aria-hidden="true">
                            @foreach ($years as $year)
                                <span class="timecode absolute bottom-1.5 text-[0.65rem] text-mist" style="inset-inline-start: {{ round(100 * ($year - $from) / count($years), 2) }}%">{{ $year }}</span>
                            @endforeach
                        </div>
                    </div>

                    <ol class="divide-y divide-white/5">
                        @foreach ($experiences as $experience)
                            @php($position = $experience->timelinePosition($from, $to))
                            <li @if ($loop->index >= 5) x-show="all" x-cloak @endif class="grid items-center gap-x-6 gap-y-2 py-3 md:grid-cols-[16rem_1fr]">
                                <div class="flex min-w-0 items-center gap-3">
                                    @if ($logo = $experience->getFirstMedia('logo'))
                                        <x-picture :media="$logo" alt="" sizes="36px" class="size-9 shrink-0 rounded bg-white object-contain p-0.5"/>
                                    @endif
                                    <div class="min-w-0">
                                        <h3 class="truncate text-[0.95rem] font-semibold">{{ $experience->organization }}</h3>
                                        <p class="text-xs text-mist">{{ $experience->role }} · <span class="font-mono">{{ $experience->period() }}</span></p>
                                    </div>
                                </div>
                                <div class="relative h-8 rounded bg-white/[0.03]">
                                    <span @class([
                                        'clip absolute inset-y-1',
                                        'border-[#c76d27] bg-orange' => $experience->isCurrent(),
                                        'border-teal-ink bg-teal' => ! $experience->isCurrent(),
                                    ]) style="inset-inline-start: {{ $position['start'] }}%; width: {{ $position['width'] }}%"></span>
                                    @if ($experience->isCurrent())
                                        <span class="absolute inset-y-0 end-0 w-0.5 bg-orange" style="animation: live-pulse 1.6s infinite"></span>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>

                    @if ($experiences->count() > 5)
                        <button type="button" class="btn mt-4 border-white/20 text-sm hover:bg-white/5" @click="all = !all" x-text="all ? @js(__('site.experience.show_less')) : @js(__('site.experience.show_all'))">{{ __('site.experience.show_all') }}</button>
                    @endif
                </div>

                @if ($profile->training)
                    <p class="mt-6 text-sm text-mist"><span class="timecode me-2 text-orange">Training</span>{{ $profile->training }}</p>
                @endif
            </div>
        </section>
    @endif

    {{-- ⑤ Portfolio --}}
    <section id="portfolio" class="py-24" x-data="{ tab: {{ $gallery->first()['category']->id ?? 'null' }} }">
        <div class="reveal container-page">
            <x-section-heading :number="$numberOf('portfolio')" eyebrow="Portfolio" :title="__('site.portfolio.title')" :lead="__('site.portfolio.lead')"/>

            @if ($gallery->isEmpty())
                <p class="text-mist">{{ __('site.portfolio.empty') }}</p>
            @else
                {{-- Tabs are real links (crawlable, shareable); JS switches them in place. --}}
                <div class="-mx-4 mb-5 flex gap-2 overflow-x-auto px-4 pb-1" role="tablist">
                    @foreach ($gallery as ['category' => $root])
                        <a href="{{ $root->url() }}" role="tab" class="chip px-5 py-2 font-display text-base" :aria-selected="tab === {{ $root->id }}" @click.prevent="tab = {{ $root->id }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $root->name }}</a>
                    @endforeach
                </div>

                @foreach ($gallery as ['category' => $root, 'works' => $works])
                    <div role="tabpanel" x-show="tab === {{ $root->id }}" @if (! $loop->first) x-cloak @endif>
                        @if (($children = $tree->children($root->id))->isNotEmpty())
                            <div class="-mx-4 mb-8 flex gap-2 overflow-x-auto px-4 pb-1 text-sm">
                                <a href="{{ $root->url() }}" class="chip chip-active py-0.5">{{ __('site.portfolio.all') }}</a>
                                @foreach ($children as $child)
                                    <a href="{{ $child->url() }}" class="chip py-0.5">{{ $child->name }}</a>
                                @endforeach
                            </div>
                        @endif

                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($works as $work)
                                <x-work-card :work="$work" :featured="$loop->first && $works->count() >= 3"/>
                            @endforeach
                        </div>

                        <div class="mt-10 flex justify-center">
                            <a href="{{ $root->url() }}" class="btn-outline group">
                                {{ __('site.portfolio.view_category') }}
                                <x-glyph name="arrow" class="size-5 transition-transform group-hover:translate-x-1 rtl:-scale-x-100 rtl:group-hover:-translate-x-1"/>
                            </a>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </section>

    @include('partials.contact', ['number' => $numberOf('contact')])

</x-layouts.app>
