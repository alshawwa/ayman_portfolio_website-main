@if ($media)
    @php
        [$width, $height] = $dimensions();
        $candidates = $srcset();
    @endphp
    <img
        src="{{ $media->getUrl('md') }}"
        @if ($candidates) srcset="{{ $candidates }}" sizes="{{ $sizes }}" @endif
        @if ($width) width="{{ $width }}" height="{{ $height }}" @endif
        alt="{{ $alt }}"
        @if ($eager) fetchpriority="high" @else loading="lazy" @endif
        decoding="async"
        {{ $attributes }}
    >
@endif
