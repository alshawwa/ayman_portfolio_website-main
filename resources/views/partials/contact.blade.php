@php
    $requestedWork ??= null;
    $number ??= null;
@endphp
<section id="contact" class="stage py-24">
    <div class="reveal container-page">
        <x-section-heading :number="$number" eyebrow="Contact" :title="__('site.contact.title')" :lead="__('site.contact.lead')"/>

        <div class="grid gap-8 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)]">
            <div class="grid content-start gap-3">
                {{-- WhatsApp first: the fastest channel for local clients. Details are plain, copyable text. --}}
                @if ($url = $profile->whatsappUrl())
                    <a href="{{ $url }}" rel="noopener" target="_blank" class="group grid gap-4 rounded-2xl bg-orange p-6 text-ink transition-transform hover:-translate-y-0.5">
                        <div class="flex items-center justify-between">
                            <x-glyph name="whatsapp" class="size-9"/>
                            <x-glyph name="arrow" class="size-6 transition-transform group-hover:translate-x-1 rtl:-scale-x-100 rtl:group-hover:-translate-x-1"/>
                        </div>
                        <div>
                            <span class="block font-display text-2xl font-bold">{{ __('site.contact.whatsapp_cta') }}</span>
                            <span class="font-mono text-sm" dir="ltr">{{ $profile->whatsapp }}</span>
                        </div>
                    </a>
                @endif

                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1">
                    @if ($url = $profile->instagramUrl())
                        <a href="{{ $url }}" rel="noopener me" target="_blank" class="flex items-center gap-4 rounded-2xl border border-white/10 bg-white/5 p-5 transition-colors hover:border-white/30">
                            <x-glyph name="instagram" class="size-7 text-orange"/>
                            <span class="grid">
                                <span class="text-sm text-mist">{{ __('site.contact.instagram') }}</span>
                                <span class="font-mono" dir="ltr">{{ $profile->instagram }}</span>
                            </span>
                        </a>
                    @endif
                    @if ($profile->email)
                        <a href="mailto:{{ $profile->email }}" class="flex items-center gap-4 rounded-2xl border border-white/10 bg-white/5 p-5 transition-colors hover:border-white/30">
                            <x-glyph name="mail" class="size-7 text-orange"/>
                            <span class="grid min-w-0">
                                <span class="text-sm text-mist">{{ __('site.contact.email') }}</span>
                                <span class="truncate font-mono" dir="ltr">{{ $profile->email }}</span>
                            </span>
                        </a>
                    @endif
                </div>
            </div>

            <div class="rounded-2xl border border-white/10 bg-slate/60 p-6 backdrop-blur-sm sm:p-8">
                @if (session('contact_sent'))
                    <div role="status" class="grid justify-items-start gap-3 py-6">
                        <span class="timecode text-orange">● Delivered</span>
                        <p class="font-display text-2xl font-bold">{{ __('site.contact.sent') }}</p>
                    </div>
                @else
                    <form method="POST" action="{{ localized_route('contact') }}" class="grid gap-5" novalidate>
                        @csrf
                        <h3 class="font-display text-xl font-bold">{{ __('site.contact.form_title') }}</h3>

                        @if ($requestedWork)
                            <input type="hidden" name="work_id" value="{{ $requestedWork->id }}">
                            <p class="rounded-lg border border-orange/40 bg-orange/10 px-4 py-2 text-sm text-orange">{{ __('site.contact.about', ['title' => $requestedWork->title]) }}</p>
                        @endif

                        {{-- Honeypot: invisible to people, tempting to bots. --}}
                        <div class="hidden" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>

                        @php($fields = __('site.contact.fields'))

                        <label class="grid gap-1.5">
                            <span class="text-sm font-semibold">{{ $fields['name'] }}</span>
                            <input name="name" value="{{ old('name') }}" required maxlength="100" autocomplete="name" class="field" @error('name', 'contact') aria-invalid="true" @enderror>
                            @error('name', 'contact') <span class="text-sm text-orange">{{ $message }}</span> @enderror
                        </label>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <label class="grid gap-1.5">
                                <span class="text-sm font-semibold">{{ $fields['phone'] }}</span>
                                <input name="phone" type="tel" value="{{ old('phone') }}" maxlength="40" autocomplete="tel" dir="ltr" class="field" @error('phone', 'contact') aria-invalid="true" @enderror>
                                @error('phone', 'contact') <span class="text-sm text-orange">{{ $message }}</span> @enderror
                            </label>
                            <label class="grid gap-1.5">
                                <span class="text-sm font-semibold">{{ $fields['email'] }}</span>
                                <input name="email" type="email" value="{{ old('email') }}" maxlength="150" autocomplete="email" dir="ltr" class="field" @error('email', 'contact') aria-invalid="true" @enderror>
                                @error('email', 'contact') <span class="text-sm text-orange">{{ $message }}</span> @enderror
                            </label>
                        </div>

                        {{-- Request type as selectable chips (radio inputs, no JS). --}}
                        <fieldset class="grid gap-2">
                            <legend class="mb-1.5 text-sm font-semibold">{{ $fields['request_type'] }}</legend>
                            <div class="flex flex-wrap gap-2">
                                @foreach (\App\Enums\RequestType::cases() as $type)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="request_type" value="{{ $type->value }}" class="peer sr-only" @checked(old('request_type', 'photography') === $type->value)>
                                        <span class="chip peer-checked:border-orange peer-checked:bg-orange peer-checked:text-ink peer-focus-visible:outline-2 peer-focus-visible:outline-orange">{{ $type->getLabel() }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>

                        <label class="grid gap-1.5">
                            <span class="text-sm font-semibold">{{ $fields['body'] }}</span>
                            <textarea name="body" rows="5" required maxlength="3000" class="field" @error('body', 'contact') aria-invalid="true" @enderror>{{ old('body', $requestedWork ? __('site.work.request_about', ['title' => $requestedWork->title]) : '') }}</textarea>
                            @error('body', 'contact') <span class="text-sm text-orange">{{ $message }}</span> @enderror
                        </label>

                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <span class="text-xs text-mist">{{ __('site.contact.reach') }}</span>
                            <button type="submit" class="btn-primary px-8 py-3">{{ __('site.contact.send') }}</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</section>
