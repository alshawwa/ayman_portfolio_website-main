@props(['items'])
<nav aria-label="{{ __('site.breadcrumbs') }}" {{ $attributes->class('text-sm text-mist') }}>
    <ol class="flex flex-wrap items-center gap-1.5">
        @foreach ($items as [$name, $url])
            <li class="flex items-center gap-1.5">
                @if ($loop->last)
                    <span aria-current="page" class="text-daylight">{{ $name }}</span>
                @else
                    <a href="{{ $url }}" class="hover:text-daylight">{{ $name }}</a>
                    <x-glyph name="chevron" class="size-3.5 rtl:-scale-x-100"/>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
