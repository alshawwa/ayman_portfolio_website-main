{{-- Filter by work type: plain links, so every view stays shareable. Expects $baseUrl and $kind. --}}
<nav aria-label="{{ __('site.portfolio.kinds') }}" class="flex gap-2 text-sm">
    <a href="{{ $baseUrl }}" class="chip py-0.5" @if (! $kind) aria-current="page" @endif>{{ __('site.portfolio.all') }}</a>
    @foreach (\App\Enums\WorkKind::cases() as $case)
        <a href="{{ $baseUrl }}?kind={{ $case->value }}" rel="nofollow" class="chip py-0.5" @if ($kind === $case) aria-current="page" @endif>{{ $case->getLabel() }}</a>
    @endforeach
</nav>
