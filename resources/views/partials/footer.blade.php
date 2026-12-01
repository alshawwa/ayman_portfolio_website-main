<footer class="overflow-hidden border-t border-white/10 pt-14 pb-8 text-sm text-mist">
    <div class="container-page grid gap-10">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <div class="flex items-center gap-4">
                <x-logo class="size-14 text-daylight"/>
                <div>
                    <span class="block font-display text-3xl font-bold text-daylight">{{ $profile->name }}</span>
                    <span class="timecode text-[0.65rem] tracking-[0.3em]">{{ $profile->translate('name', 'en') }}</span>
                </div>
            </div>
            <p class="timecode text-orange" dir="ltr">Capture it. Cut it. Tell it.</p>
        </div>

        <div class="film-strip"></div>

        <div class="flex flex-wrap items-center justify-between gap-4">
            <span>© {{ now()->year }} {{ $profile->name }} · {{ __('site.geo.full') }}</span>
            <nav class="flex items-center gap-1" aria-label="Social">
                @if ($url = $profile->whatsappUrl())
                    <a href="{{ $url }}" class="rounded-full p-2.5 transition-colors hover:bg-white/5 hover:text-daylight" rel="noopener" target="_blank"><x-glyph name="whatsapp" class="size-5"/><span class="sr-only">{{ __('site.contact.whatsapp') }}</span></a>
                @endif
                @if ($url = $profile->instagramUrl())
                    <a href="{{ $url }}" class="rounded-full p-2.5 transition-colors hover:bg-white/5 hover:text-daylight" rel="noopener me" target="_blank"><x-glyph name="instagram" class="size-5"/><span class="sr-only">{{ __('site.contact.instagram') }}</span></a>
                @endif
                @if ($profile->email)
                    <a href="mailto:{{ $profile->email }}" class="rounded-full p-2.5 transition-colors hover:bg-white/5 hover:text-daylight"><x-glyph name="mail" class="size-5"/><span class="sr-only">{{ __('site.contact.email') }}</span></a>
                @endif
            </nav>
        </div>
    </div>
</footer>
