@if ($works->isEmpty())
    <p class="py-16 text-center text-mist">{{ __('site.portfolio.empty') }}</p>
@else
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($works as $work)
            <x-work-card :work="$work"/>
        @endforeach
    </div>

    {{ $works->links('partials.pagination') }}
@endif
