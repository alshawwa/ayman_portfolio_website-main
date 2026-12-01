@if ($paginator->hasPages())
    <nav aria-label="{{ __('site.pagination.label') }}" class="mt-10 flex flex-wrap items-center justify-center gap-2">
        @if ($paginator->previousPageUrl())
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="chip">{{ __('site.pagination.previous') }}</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-2 text-mist">…</span>
            @else
                @foreach ($element as $page => $url)
                    <a href="{{ $url }}" class="chip" @if ($page === $paginator->currentPage()) aria-current="page" @endif>{{ $page }}</a>
                @endforeach
            @endif
        @endforeach

        @if ($paginator->nextPageUrl())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="chip">{{ __('site.pagination.next') }}</a>
        @endif
    </nav>
@endif
