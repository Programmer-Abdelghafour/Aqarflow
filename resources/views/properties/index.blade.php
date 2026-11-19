@php
    use App\Enums\ListingType;

    $selectedCity = collect($cities)->firstWhere('slug', $filters['city'] ?? null);
    $activeListing = $filters['listing'] ?? null;

    $heading = match ($activeListing) {
        'sale' => __('Properties for sale'),
        'rent' => __('Properties for rent'),
        default => __('All properties'),
    };
@endphp

<x-layouts.public :title="$heading">
    <div class="container-app pt-8">
        <nav class="flex items-center gap-2 text-xs text-ink-400">
            <a href="{{ route('home') }}" class="transition hover:text-ink-900">{{ __('Home') }}</a>
            <x-icon name="chevron-right" class="h-3 w-3 rtl:rotate-180" />
            <span class="text-ink-600">{{ $heading }}</span>
        </nav>

        <div class="mt-4 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="font-display text-4xl font-semibold tracking-tight text-ink-900">{{ $heading }}</h1>
                <p class="mt-2 text-sm text-ink-500">
                    {{ __(':count properties', ['count' => number_format($properties->total())]) }}
                    @if ($selectedCity)
                        {{ __('in') }} <span class="font-semibold text-ink-700">{{ $selectedCity->name }}</span>
                    @endif
                    · {{ __(':count for sale', ['count' => $saleCount]) }} · {{ __(':count for rent', ['count' => $rentCount]) }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('properties.index', array_merge(request()->except('listing', 'page'), [])) }}" class="chip {{ $activeListing === null ? 'chip-active' : '' }}">{{ __('All') }}</a>
                <a href="{{ route('properties.index', array_merge(request()->except('page'), ['listing' => 'sale'])) }}" class="chip {{ $activeListing === 'sale' ? 'chip-active' : '' }}">{{ __('For sale') }}</a>
                <a href="{{ route('properties.index', array_merge(request()->except('page'), ['listing' => 'rent'])) }}" class="chip {{ $activeListing === 'rent' ? 'chip-active' : '' }}">{{ __('For rent') }}</a>
            </div>
        </div>
    </div>

    <div class="container-app mt-6 pb-16">
        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_430px] xl:grid-cols-[minmax(0,1fr)_470px]">
            <div class="min-w-0">
                {{-- Filters --}}
                <form method="GET" action="{{ route('properties.index') }}" class="rounded-3xl border border-cream-200 bg-white p-4 shadow-[0_18px_40px_-34px_rgba(15,25,34,0.4)]">
                    <div class="grid gap-2.5 sm:grid-cols-[1.4fr_1fr_1fr_auto]">
                        <label class="relative flex items-center">
                            <x-icon name="search" class="pointer-events-none absolute start-4 h-4 w-4 text-ink-400" />
                            <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('Search by title, address or area') }}" class="input border-cream-200 ps-11">
                        </label>

                        <select name="city" class="select border-cream-200">
                            <option value="">{{ __('All cities') }}</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city->slug }}" @selected(($filters['city'] ?? null) === $city->slug)>{{ $city->name }}</option>
                            @endforeach
                        </select>

                        <select name="type" class="select border-cream-200">
                            <option value="">{{ __('All types') }}</option>
                            @foreach ($types as $type)
                                <option value="{{ $type->value }}" @selected(($filters['type'] ?? null) === $type->value)>{{ $type->label() }}</option>
                            @endforeach
                        </select>

                        <button type="submit" class="btn-primary">{{ __('Search') }}</button>
                    </div>

                    @if ($activeListing)
                        <input type="hidden" name="listing" value="{{ $activeListing }}">
                    @endif

                    <details class="group mt-3">
                        <summary class="flex cursor-pointer list-none items-center gap-1.5 text-xs font-semibold text-ink-500 transition hover:text-ink-900">
                            <x-icon name="sliders" class="h-4 w-4" />
                            {{ __('More filters') }}
                            <x-icon name="chevron-down" class="h-3.5 w-3.5 transition group-open:rotate-180" />
                        </summary>

                        <div class="mt-3 grid gap-2.5 border-t border-cream-200 pt-3 sm:grid-cols-2 lg:grid-cols-4">
                            <div>
                                <label class="label" for="min_price">{{ __('Min price (DH)') }}</label>
                                <input type="number" id="min_price" name="min_price" min="0" value="{{ $filters['min_price'] ?? '' }}" placeholder="0" class="input border-cream-200">
                            </div>
                            <div>
                                <label class="label" for="max_price">{{ __('Max price (DH)') }}</label>
                                <input type="number" id="max_price" name="max_price" min="0" value="{{ $filters['max_price'] ?? '' }}" placeholder="{{ __('No limit') }}" class="input border-cream-200">
                            </div>
                            <div>
                                <label class="label" for="rooms">{{ __('Min rooms') }}</label>
                                <input type="number" id="rooms" name="rooms" min="0" max="20" value="{{ $filters['rooms'] ?? '' }}" placeholder="{{ __('Any') }}" class="input border-cream-200">
                            </div>
                            <div>
                                <label class="label" for="min_area">{{ __('Min surface (m²)') }}</label>
                                <input type="number" id="min_area" name="min_area" min="0" value="{{ $filters['min_area'] ?? '' }}" placeholder="{{ __('Any') }}" class="input border-cream-200">
                            </div>
                        </div>

                        <div class="mt-3 flex items-center justify-between">
                            <a href="{{ route('properties.index') }}" class="text-xs font-semibold text-ink-400 transition hover:text-ink-900">{{ __('Reset all filters') }}</a>
                            <button type="submit" class="btn-gold btn-sm">{{ __('Apply filters') }}</button>
                        </div>
                    </details>
                </form>

                {{-- Type chips --}}
                <div class="mt-4 flex gap-2 overflow-x-auto pb-1 no-scrollbar">
                    <a href="{{ route('properties.index', array_merge(request()->except('type', 'page'), [])) }}" class="chip shrink-0 {{ empty($filters['type']) ? 'chip-active' : '' }}">{{ __('All types') }}</a>
                    @foreach ($types as $type)
                        <a href="{{ route('properties.index', array_merge(request()->except('page'), ['type' => $type->value])) }}" class="chip shrink-0 {{ ($filters['type'] ?? null) === $type->value ? 'chip-active' : '' }}">
                            <x-icon :name="$type->icon()" class="h-3.5 w-3.5" /> {{ $type->pluralLabel() }}
                        </a>
                    @endforeach
                </div>

                {{-- Toolbar --}}
                <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
                    <p class="text-xs font-medium text-ink-500">
                        {{ __('Showing :from–:to of :total', ['from' => $properties->firstItem() ?? 0, 'to' => $properties->lastItem() ?? 0, 'total' => number_format($properties->total())]) }}
                    </p>

                    <div class="flex items-center gap-2">
                        <form method="GET" action="{{ route('properties.index') }}" class="flex items-center gap-2">
                            @foreach (array_merge($filters, ['listing' => $activeListing]) as $key => $value)
                                @if ($value !== null && $value !== '')
                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endif
                            @endforeach
                            <label for="sort" class="text-xs font-medium text-ink-400">{{ __('Sort by') }}</label>
                            <select id="sort" name="sort" data-auto-submit class="select w-auto border-cream-200 py-2 ps-3 pe-9 text-xs">
                                <option value="newest" @selected($sort === 'newest')>{{ __('Newest first') }}</option>
                                <option value="price_asc" @selected($sort === 'price_asc')>{{ __('Price: low to high') }}</option>
                                <option value="price_desc" @selected($sort === 'price_desc')>{{ __('Price: high to low') }}</option>
                                <option value="area_desc" @selected($sort === 'area_desc')>{{ __('Largest surface') }}</option>
                                <option value="popular" @selected($sort === 'popular')>{{ __('Most viewed') }}</option>
                            </select>
                            <noscript><button type="submit" class="btn-light btn-sm">{{ __('Sort') }}</button></noscript>
                        </form>

                        @auth
                            <div class="relative">
                                <button type="button" data-toggle="#save-search-panel" aria-expanded="false" class="btn-light btn-sm">
                                    <x-icon name="bell" class="h-3.5 w-3.5" /> {{ __('Save search') }}
                                </button>

                                <div id="save-search-panel" class="dropdown-panel hidden w-72 p-4">
                                    <form method="POST" action="{{ route('dashboard.searches.store') }}">
                                        @csrf
                                        @foreach (array_merge($filters, ['listing' => $activeListing]) as $key => $value)
                                            @if ($value !== null && $value !== '')
                                                <input type="hidden" name="filters[{{ $key }}]" value="{{ $value }}">
                                            @endif
                                        @endforeach

                                        <p class="text-sm font-semibold text-ink-900">{{ __('Save this search') }}</p>
                                        <p class="mt-1 text-[11px] leading-relaxed text-ink-400">{{ __('We will email you whenever a new listing matches these filters.') }}</p>

                                        <label class="label mt-3" for="saved-search-name">{{ __('Alert name (optional)') }}</label>
                                        <input
                                            type="text"
                                            id="saved-search-name"
                                            name="name"
                                            maxlength="80"
                                            placeholder="{{ __('e.g. Villas in Marrakech') }}"
                                            class="input"
                                        >

                                        <button type="submit" class="btn-gold btn-sm mt-3 w-full">{{ __('Create alert') }}</button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="btn-light btn-sm">
                                <x-icon name="bell" class="h-3.5 w-3.5" /> {{ __('Save search') }}
                            </a>
                        @endauth
                    </div>
                </div>

                {{-- Results --}}
                @if ($properties->isEmpty())
                    <div class="mt-5">
                        <x-empty-state
                            icon="search"
                            title="{{ __('No properties match your filters') }}"
                            message="{{ __('Try widening your price range, removing a filter, or exploring another city.') }}"
                            :action="route('properties.index')"
                            :action-label="__('Clear filters')"
                        />
                    </div>
                @else
                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        @foreach ($properties as $property)
                            <x-property-card :property="$property" />
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $properties->links() }}
                    </div>
                @endif
            </div>

            {{-- Map panel --}}
            <aside class="hidden lg:block">
                <div class="sticky top-24">
                    <div data-map-shell class="relative h-[calc(100vh-7.5rem)] min-h-[560px] overflow-hidden rounded-[32px] border border-cream-300 shadow-soft">
                        <div
                            data-map
                            class="absolute inset-0 z-0"
                            data-markers="{{ json_encode($mapMarkers, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) }}"
                            data-center="{{ json_encode($mapCenter, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) }}"
                            data-zoom="{{ $mapZoom }}"
                        ></div>

                        <div class="absolute inset-x-4 top-4 z-[500] rounded-2xl border border-white/80 bg-white/95 p-3 shadow-card backdrop-blur dark:border-white/10 dark:bg-ink-950/90">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex min-w-0 items-center gap-2">
                                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-ink-900 text-white"><x-icon name="map" class="h-4 w-4" /></span>
                                    <div class="min-w-0">
                                        <p class="truncate text-xs font-semibold text-ink-900">{{ __(':city map', ['city' => $selectedCity?->name ?? __('Morocco')]) }}</p>
                                        <p class="truncate text-[10px] text-ink-400">{{ __(':count results in view · drag to explore', ['count' => count($mapMarkers)]) }}</p>
                                    </div>
                                </div>
                                <div class="flex shrink-0 items-center gap-1">
                                    <span class="rounded-full bg-ink-900 px-2.5 py-1 text-[10px] font-semibold text-white">{{ __('Map') }}</span>
                                    <span class="rounded-full px-2.5 py-1 text-[10px] font-semibold text-ink-400">{{ __('List') }}</span>
                                </div>
                            </div>

                            <div class="mt-2.5 flex gap-1.5 overflow-x-auto pb-0.5 no-scrollbar">
                                <span class="shrink-0 rounded-full border border-cream-300 px-2.5 py-1 text-[10px] font-semibold text-ink-500">{{ __('Price') }}</span>
                                <span class="shrink-0 rounded-full border border-cream-300 px-2.5 py-1 text-[10px] font-semibold text-ink-500">{{ __('Type') }}</span>
                                <span class="shrink-0 rounded-full border border-cream-300 px-2.5 py-1 text-[10px] font-semibold text-ink-500">{{ __('Beds') }}</span>
                                <span class="shrink-0 rounded-full border border-cream-300 px-2.5 py-1 text-[10px] font-semibold text-ink-500">{{ __('Surface') }}</span>
                            </div>
                        </div>

                        <div class="absolute inset-x-4 bottom-4 z-[500] flex items-end justify-between">
                            <div class="flex flex-col overflow-hidden rounded-xl border border-cream-300 bg-white shadow">
                                <button type="button" data-map-zoom="in" class="grid h-8 w-8 place-items-center border-b border-cream-200 text-ink-600 transition hover:bg-cream-100" aria-label="{{ __('Zoom in') }}"><x-icon name="plus" class="h-3.5 w-3.5" /></button>
                                <button type="button" data-map-zoom="out" class="grid h-8 w-8 place-items-center text-ink-600 transition hover:bg-cream-100" aria-label="{{ __('Zoom out') }}"><x-icon name="minus" class="h-3.5 w-3.5" /></button>
                            </div>

                            <div class="mb-4 rounded-full border border-cream-300 bg-white/95 px-3.5 py-2 text-[10px] font-semibold text-ink-500 shadow backdrop-blur">
                                {{ $selectedCity?->region ?? __('Morocco') }} · {{ __(':count pinned', ['count' => count($mapMarkers)]) }}
                            </div>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.public>
