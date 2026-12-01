<x-layouts.app :seo="$seo">
    <x-page-header :breadcrumbs="$breadcrumbs" :title="__('site.portfolio.title')" eyebrow="All work">
        <p>{{ __('site.portfolio.description') }}</p>
    </x-page-header>

    <div class="container-page py-10 md:py-14">
        <div class="mb-10 flex flex-wrap items-center justify-between gap-4">
            <nav class="-mx-4 flex gap-2 overflow-x-auto px-4 pb-1">
                @foreach ($categories as $category)
                    <a href="{{ $category->url() }}" class="chip px-5 py-1.5 font-display">{{ $category->name }}</a>
                @endforeach
            </nav>
            @include('partials.kind-filter', ['baseUrl' => localized_route('portfolio')])
        </div>

        @include('partials.work-grid')
    </div>
</x-layouts.app>
