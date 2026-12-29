@php
    $images = $property->galleryImages();
    $cover = $images->first()?->url() ?? $property->coverUrl();
    $hasVideo = $property->hasVideo();
    $mediaCount = $images->count() + ($hasVideo ? 1 : 0);
    $favorited = auth()->check() && $property->isFavoritedBy(auth()->user());
    $isMine = auth()->check() && $property->isMine(auth()->user());
@endphp

<x-layouts.public :title="$property->title" :description="excerpt($property->description, 150)">
    <div class="container-app pt-8">
        <nav class="flex flex-wrap items-center gap-2 text-xs text-ink-400">
            <a href="{{ route('home') }}" class="transition hover:text-ink-900">{{ __('Home') }}</a>
            <x-icon name="chevron-right" class="h-3 w-3 rtl:rotate-180" />
            <a href="{{ route('properties.index') }}" class="transition hover:text-ink-900">{{ __('Properties') }}</a>
            <x-icon name="chevron-right" class="h-3 w-3 rtl:rotate-180" />
            <a href="{{ route('properties.index', ['city' => $property->city?->slug]) }}" class="transition hover:text-ink-900">{{ $property->city?->name }}</a>
            <x-icon name="chevron-right" class="h-3 w-3 rtl:rotate-180" />
            <span class="max-w-[220px] truncate text-ink-600">{{ $property->title }}</span>
        </nav>

        {{-- Gallery: every photo + optional video, thumbnails + lightbox --}}
        <div class="mt-5" data-gallery>
            <div class="grid gap-3 lg:grid-cols-[1.7fr_1fr]">
                <div class="relative overflow-hidden rounded-[32px] bg-cream-200">
                    <img
                        src="{{ $cover }}"
                        alt="{{ $property->title }}"
                        class="aspect-[16/11] w-full object-cover lg:aspect-auto lg:h-full lg:min-h-[420px]"
                        data-gallery-main
                    >
                    @if ($hasVideo)
                        <div class="absolute inset-0 hidden bg-ink-950" data-gallery-video-wrap>
                            @if ($property->videoFileUrl())
                                <video class="h-full w-full" controls preload="metadata" poster="{{ $cover }}" data-gallery-video-file>
                                    <source src="{{ $property->videoFileUrl() }}">
                                </video>
                            @else
                                <iframe class="h-full w-full" title="{{ __('Property video') }}" loading="lazy" allowfullscreen
                                    allow="accelerometer; autoplay; encrypted-media; picture-in-picture"
                                    data-gallery-video-embed data-src="{{ $property->videoEmbedUrl() }}"></iframe>
                            @endif
                        </div>
                    @endif
                    <div class="absolute start-5 top-5 z-10 flex flex-wrap gap-2">
                        <x-badge :class="$property->listing_type->badgeClass()">{{ $property->listing_type->label() }}</x-badge>
                        <x-badge class="badge-gold">{{ $property->property_type->label() }}</x-badge>
                        @if ($property->status->value !== 'available')
                            <x-badge :class="$property->status->badgeClass()">{{ $property->status->label() }}</x-badge>
                        @endif
                    </div>

                    @if ($mediaCount > 1)
                        <button type="button" data-gallery-prev aria-label="{{ __('Previous photo') }}"
                            class="absolute start-4 top-1/2 z-10 grid h-10 w-10 -translate-y-1/2 place-items-center rounded-full bg-ink-950/60 text-white backdrop-blur transition hover:bg-ink-950/80">
                            <x-icon name="arrow-left" class="h-4 w-4 rtl:rotate-180" />
                        </button>
                        <button type="button" data-gallery-next aria-label="{{ __('Next photo') }}"
                            class="absolute end-4 top-1/2 z-10 grid h-10 w-10 -translate-y-1/2 place-items-center rounded-full bg-ink-950/60 text-white backdrop-blur transition hover:bg-ink-950/80">
                            <x-icon name="arrow-right" class="h-4 w-4 rtl:rotate-180" />
                        </button>
                        <span class="absolute bottom-5 end-5 z-10 inline-flex items-center gap-1.5 rounded-full bg-ink-950/70 px-3 py-1.5 text-[11px] font-semibold text-white backdrop-blur">
                            <x-icon name="image" class="h-3.5 w-3.5" />
                            <span data-gallery-counter>1 / {{ $mediaCount }}</span>
                            · {{ __(':count photos', ['count' => $images->count()]) }}@if ($hasVideo) + {{ __('Video') }}@endif
                        </span>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-3 lg:grid-cols-1">
                    @foreach ($images->skip(1)->take(2) as $image)
                        <button type="button" data-gallery-thumb data-gallery-type="image" data-gallery-src="{{ $image->url() }}" data-gallery-index="{{ $loop->index + 1 }}"
                            class="group relative overflow-hidden rounded-3xl bg-cream-200">
                            <img src="{{ $image->url() }}" alt="{{ __(':title photo', ['title' => $property->title]) }}" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-300 group-hover:scale-105 lg:aspect-auto lg:h-full">
                        </button>
                    @endforeach

                    @if ($images->count() < 3)
                        <div class="relative hidden overflow-hidden rounded-3xl bg-ink-950 lg:block">
                            <div class="absolute inset-0 map-surface opacity-20"></div>
                            <div class="relative flex h-full flex-col justify-between p-6 text-white">
                                <x-brand variant="light" />
                                <div>
                                    <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold-300">{{ __('Reference') }}</p>
                                    <p class="mt-1 font-display text-2xl font-semibold">{{ $property->reference }}</p>
                                    <p class="mt-3 text-xs font-semibold text-white/60">{{ __('Listed :time', ['time' => $property->created_at->diffForHumans()]) }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- All media thumbnails --}}
            @if ($mediaCount > 1)
                <div class="mt-3 flex gap-3 overflow-x-auto pb-2" data-gallery-thumbs>
                    @foreach ($images as $image)
                        <button type="button" data-gallery-thumb data-gallery-type="image" data-gallery-src="{{ $image->url() }}" data-gallery-index="{{ $loop->index }}"
                            aria-label="{{ __('Photo :number', ['number' => $loop->iteration]) }}"
                            class="relative h-20 w-28 shrink-0 overflow-hidden rounded-2xl bg-cream-200 {{ $loop->first ? 'ring-2 ring-gold-400' : '' }}">
                            <img src="{{ $image->url() }}" alt="{{ __(':title photo', ['title' => $property->title]) }}" loading="lazy" class="h-full w-full object-cover">
                        </button>
                    @endforeach
                    @if ($hasVideo)
                        <button type="button" data-gallery-thumb data-gallery-type="video" data-gallery-index="{{ $images->count() }}"
                            aria-label="{{ __('Play video') }}"
                            class="relative h-20 w-28 shrink-0 overflow-hidden rounded-2xl bg-ink-950">
                            <img src="{{ $cover }}" alt="{{ __('Property video') }}" loading="lazy" class="h-full w-full object-cover opacity-70">
                            <span class="absolute inset-0 grid place-items-center">
                                <span class="grid h-10 w-10 place-items-center rounded-full bg-white/90 text-ink-900">
                                    <svg class="ms-0.5 h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                                </span>
                            </span>
                            <span class="absolute bottom-1.5 start-2 rounded-full bg-ink-950/70 px-2 py-0.5 text-[9px] font-bold uppercase tracking-wide text-white">{{ __('Video') }}</span>
                        </button>
                    @endif
                </div>
            @endif
        </div>

        <div class="mt-10 grid items-start gap-10 lg:grid-cols-[minmax(0,1fr)_390px]">
            {{-- Main --}}
            <div class="min-w-0">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="section-kicker">{{ $property->listing_type->label() }} · {{ $property->locationLabel() }}</p>
                        <h1 class="mt-2 max-w-2xl font-display text-[32px] font-semibold leading-tight tracking-tight text-ink-900 sm:text-4xl">{{ $property->title }}</h1>
                        <p class="mt-3 flex items-center gap-2 text-sm text-ink-500">
                            <x-icon name="pin" class="h-4 w-4 text-gold-500" /> {{ $property->address }}
                        </p>
                    </div>

                    <div class="text-start sm:text-end">
                        <p class="font-display text-3xl font-semibold text-ink-900">{{ money($property->price) }}<span class="text-sm font-medium text-ink-400">{{ price_period($property->listing_type) }}</span></p>
                        <p class="mt-1 text-xs text-ink-400">{{ __('Ref. :ref', ['ref' => $property->reference]) }} · {{ __(':count views', ['count' => short_number($property->views_count)]) }}</p>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap gap-2.5">
                    <span class="chip !cursor-default"><x-icon name="bed" class="h-4 w-4 text-ink-400" /> {{ __(':count bedrooms', ['count' => $property->bedrooms]) }}</span>
                    <span class="chip !cursor-default"><x-icon name="bath" class="h-4 w-4 text-ink-400" /> {{ __(':count bathrooms', ['count' => $property->bathrooms]) }}</span>
                    <span class="chip !cursor-default"><x-icon name="area" class="h-4 w-4 text-ink-400" /> {{ number_format($property->surface_area) }} m²</span>
                    <span class="chip !cursor-default"><x-icon name="grid" class="h-4 w-4 text-ink-400" /> {{ __(':count rooms', ['count' => $property->rooms]) }}</span>
                    @if ($property->floor)
                        <span class="chip !cursor-default"><x-icon name="building" class="h-4 w-4 text-ink-400" /> {{ __('Floor :floor', ['floor' => $property->floor]) }}</span>
                    @endif
                    @if ($property->year_built)
                        <span class="chip !cursor-default"><x-icon name="calendar" class="h-4 w-4 text-ink-400" /> {{ __('Built :year', ['year' => $property->year_built]) }}</span>
                    @endif
                </div>

                <section class="mt-10 border-t border-cream-200 pt-8">
                    <h2 class="font-display text-2xl font-semibold text-ink-900">{{ __('About this property') }}</h2>
                    <p class="prose-description mt-4 whitespace-pre-line">{{ $property->description }}</p>
                </section>

                @if (! empty($property->amenities))
                    <section class="mt-10 border-t border-cream-200 pt-8">
                        <h2 class="font-display text-2xl font-semibold text-ink-900">{{ __('Amenities') }}</h2>
                        <div class="mt-4 grid grid-cols-2 gap-2.5 sm:grid-cols-3">
                            @foreach ($property->amenities as $amenity)
                                <span class="flex items-center gap-2.5 rounded-2xl border border-cream-200 bg-white px-4 py-3 text-sm font-medium text-ink-700">
                                    <x-icon name="check" class="h-4 w-4 text-success-500" /> {{ $amenity }}
                                </span>
                            @endforeach
                        </div>
                    </section>
                @endif

                <section class="mt-10 border-t border-cream-200 pt-8">
                    <h2 class="font-display text-2xl font-semibold text-ink-900">{{ __('Property details') }}</h2>
                    <div class="mt-4 grid gap-x-8 gap-y-3 sm:grid-cols-2">
                        @foreach ([
                            __('Reference') => $property->reference,
                            __('Listing type') => $property->listing_type->label(),
                            __('Property type') => $property->property_type->label(),
                            __('Status') => $property->status->label(),
                            __('City') => $property->city?->name,
                            __('Neighborhood') => $property->neighborhood?->name,
                            __('Surface') => number_format($property->surface_area).' m²',
                            __('Rooms / bedrooms') => $property->rooms.' / '.$property->bedrooms,
                            __('Bathrooms') => $property->bathrooms,
                            __('Floor') => $property->floor ?? '—',
                            __('Year built') => $property->year_built ?? '—',
                            __('Price') => money($property->price),
                        ] as $label => $value)
                            <div class="flex items-center justify-between gap-4 border-b border-cream-200 pb-2.5 text-sm">
                                <span class="text-ink-400">{{ $label }}</span>
                                <span class="font-semibold text-ink-800">{{ $value }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="mt-10 border-t border-cream-200 pt-8">
                    <h2 class="font-display text-2xl font-semibold text-ink-900">{{ __('Location') }}</h2>
                    <div data-map-shell class="relative mt-4 h-64 overflow-hidden rounded-3xl border border-cream-300">
                        <div
                            data-map
                            class="absolute inset-0 z-0"
                            data-markers="{{ json_encode($mapMarkers, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) }}"
                            data-center="{{ json_encode($mapCenter, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) }}"
                            data-zoom="{{ $mapZoom }}"
                        ></div>
                        <span class="pointer-events-none absolute bottom-4 start-4 z-[500] rounded-full bg-white/95 px-3.5 py-2 text-xs font-semibold text-ink-700 shadow">{{ $property->locationLabel() }}</span>
                    </div>
                </section>

                @if ($similar->isNotEmpty())
                    <section class="mt-12 border-t border-cream-200 pt-8">
                        <div class="flex items-end justify-between gap-4">
                            <h2 class="font-display text-2xl font-semibold text-ink-900">{{ __('Similar properties in :city', ['city' => $property->city?->name]) }}</h2>
                            <a href="{{ route('properties.index', ['city' => $property->city?->slug]) }}" class="link-arrow shrink-0">{{ __('See all') }} <x-icon name="arrow-right" class="h-4 w-4" /></a>
                        </div>
                        <div class="mt-5 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                            @foreach ($similar as $item)
                                <x-property-card :property="$item" />
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>

            {{-- Sidebar --}}
            <aside class="lg:sticky lg:top-24">
                <div class="card-pad">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-display text-3xl font-semibold text-ink-900">{{ money($property->price) }}</p>
                            <p class="text-xs text-ink-400">{{ __(':type price', ['type' => $property->listing_type->label()]) }}{{ $property->listing_type->value === 'rent' ? ' '.__( '/month') : '' }}</p>
                        </div>
                        @auth
                            <form method="POST" action="{{ route('dashboard.favorites.toggle', $property) }}">
                                @csrf
                                <button type="submit" class="icon-btn {{ $favorited ? '!border-danger-100 !bg-danger-100 !text-danger-500' : '' }}" aria-label="{{ __('Save property') }}">
                                    <x-icon name="heart" class="h-4.5 w-4.5 {{ $favorited ? 'fill-current' : '' }}" />
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="icon-btn" aria-label="{{ __('Log in to save') }}"><x-icon name="heart" class="h-4.5 w-4.5" /></a>
                        @endauth
                    </div>

                    <div class="mt-5 flex items-center gap-3 rounded-2xl bg-cream-100 p-3.5">
                        @if ($property->agency)
                            <img src="{{ $property->agency->logoUrl() }}" alt="{{ $property->agency->name }}" class="h-11 w-11 rounded-full object-cover">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-ink-900">{{ $property->agency->name }}</p>
                                <p class="flex items-center gap-1 text-[11px] text-ink-400">
                                    @if ($property->agency->is_verified)
                                        <x-icon name="verified" class="h-3.5 w-3.5 text-success-500" /> {{ __('Verified agency') }}
                                    @else
                                        {{ __('Agency') }}
                                    @endif
                                </p>
                            </div>
                        @else
                            <img src="{{ $property->user->avatarUrl() }}" alt="{{ $property->user->name }}" class="h-11 w-11 rounded-full object-cover">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-ink-900">{{ $property->user->name }}</p>
                                <p class="text-[11px] text-ink-400">{{ __('Property owner') }}</p>
                            </div>
                        @endif
                    </div>

                    @if ($isMine)
                        <div class="mt-5 rounded-2xl border border-dashed border-gold-400 bg-gold-100/60 p-4 text-center">
                            <p class="text-sm font-semibold text-ink-900">{{ __('This is your listing') }}</p>
                            <p class="mt-1 text-xs text-ink-500">{{ __('Manage photos, price and status from your dashboard.') }}</p>
                            <a href="{{ route('dashboard.properties.edit', $property) }}" class="btn-primary btn-sm mt-3 w-full">{{ __('Edit property') }}</a>
                        </div>
                    @elseif (auth()->check())
                        <form method="POST" action="{{ route('dashboard.conversations.start', $property) }}" class="mt-5 space-y-3">
                            @csrf
                            <div>
                                <label for="message-body" class="label">{{ $property->agency ? __('Message the agency') : __('Message the owner') }}</label>
                                <textarea id="message-body" name="body" rows="3" class="textarea" placeholder="{{ __('Hello, I would like to arrange a visit…') }}" required></textarea>
                            </div>
                            <button type="submit" class="btn-primary w-full"><x-icon name="message" class="h-4 w-4" /> {{ __('Send message') }}</button>
                        </form>
                    @else
                        <div class="mt-5 rounded-2xl bg-ink-900 p-4 text-center text-white">
                            <p class="text-sm font-semibold">{{ __('Interested in this property?') }}</p>
                            <p class="mt-1 text-xs text-white/50">{{ __('Log in to message the seller directly.') }}</p>
                            <a href="{{ route('login') }}" class="btn-gold btn-sm mt-3 w-full">{{ __('Log in to contact') }}</a>
                        </div>
                    @endif

                    @if ($property->agency)
                        <div class="mt-3 grid grid-cols-2 gap-2 text-center text-xs">
                            <a href="tel:{{ $property->agency->phone }}" class="btn-light btn-sm"><x-icon name="phone" class="h-3.5 w-3.5" /> {{ __('Call') }}</a>
                            <a href="{{ route('agencies.show', $property->agency) }}" class="btn-light btn-sm"><x-icon name="store" class="h-3.5 w-3.5" /> {{ __('Agency') }}</a>
                        </div>
                    @endif
                </div>

                <div class="card-pad mt-4">
                    <h3 class="text-sm font-semibold text-ink-900">{{ __('Request a viewing') }}</h3>
                    <p class="mt-1 text-xs text-ink-400">{{ __('Send an inquiry — it lands directly in the owner\'s inbox.') }}</p>

                    <form method="POST" action="{{ route('properties.inquiries.store', $property) }}" class="mt-4 space-y-3">
                        @csrf
                        <div>
                            <label for="name" class="label">{{ __('Full name') }}</label>
                            <input id="name" name="name" type="text" value="{{ old('name', auth()->user()?->name) }}" required class="input">
                            @error('name') <p class="mt-1 text-xs text-danger-500">{{ $message }}</p> @enderror
                        </div>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label for="email" class="label">{{ __('Email') }}</label>
                                <input id="email" name="email" type="email" value="{{ old('email', auth()->user()?->email) }}" required class="input">
                                @error('email') <p class="mt-1 text-xs text-danger-500">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="phone" class="label">{{ __('Phone') }}</label>
                                <input id="phone" name="phone" type="tel" value="{{ old('phone', auth()->user()?->phone) }}" class="input">
                            </div>
                        </div>
                        <div>
                            <label for="message" class="label">{{ __('Message') }}</label>
                            <textarea id="message" name="message" rows="4" required class="textarea" placeholder="{{ __('I\'m interested in this property and would like more information.') }}">{{ old('message') }}</textarea>
                            @error('message') <p class="mt-1 text-xs text-danger-500">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="btn-gold w-full"><x-icon name="send" class="h-4 w-4" /> {{ __('Send inquiry') }}</button>
                    </form>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.public>
