{{-- "Alef as playhead": the Alef of أيمن is the edit playhead, framed by viewfinder corners. --}}
@props(['mark' => 'currentColor', 'accent' => '#F08A3C'])
<svg viewBox="0 0 120 120" fill="none" aria-hidden="true" {{ $attributes }}>
    <path d="M18 40V18h22M80 18h22v22M102 80v22H80M40 102H18V80" stroke="{{ $mark }}" stroke-width="7" stroke-linecap="square"/>
    <path d="M60 38v46" stroke="{{ $accent }}" stroke-width="9" stroke-linecap="round"/>
    <path d="M48 22h24L60 40z" fill="{{ $accent }}"/>
</svg>
