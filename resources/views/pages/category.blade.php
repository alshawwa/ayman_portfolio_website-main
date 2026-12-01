<x-layouts.app :seo="$seo">
    <x-page-header :breadcrumbs="$breadcrumbs" :title="$category->name" :eyebrow="'Portfolio · '.$works->total().' works'">
        @if ($category->intro)
            {!! nl2br(e($category->intro)) !!}
        @endif
    </x-page-header>

    <div class="container-page py-10 md:py-14">
        <div class="mb-10 flex flex-wrap items-center justify-between gap-4">
            {{-- Children when this category has them, otherwise sibling categories under the same parent. --}}
            @php($nav = $children->isNotEmpty() ? $children : ($category->parent_id ? $siblings : collect()))
            @if ($nav->isNotEmpty())
                <nav class="-mx-4 flex gap-2 overflow-x-auto px-4 pb-1">
                    @foreach ($nav as $item)
                        <a href="{{ $item->url() }}" class="chip" @if ($item->is($category)) aria-current="page" @endif>{{ $item->name }}</a>
                    @endforeach
                </nav>
            @endif
            @include('partials.kind-filter', ['baseUrl' => $category->url()])
        </div>

        @include('partials.work-grid')

        <div class="stage mt-20 grid gap-6 rounded-2xl border border-white/10 p-8 md:grid-cols-[1fr_auto] md:items-center">
            <div class="grid gap-4">
                <p class="font-display text-2xl font-bold">{{ __('site.portfolio.category_cta') }}</p>
                @if ($related->isNotEmpty())
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-sm text-mist">{{ __('site.portfolio.related_categories') }}:</span>
                        @foreach ($related as $item)
                            <a href="{{ $item->url() }}" class="chip py-0.5 text-sm">{{ $item->name }}</a>
                        @endforeach
                    </div>
                @endif
            </div>
            <a href="{{ localized_route('home') }}#contact" class="btn-primary px-8 py-3">{{ __('site.nav.contact') }}</a>
        </div>
    </div>
</x-layouts.app>
