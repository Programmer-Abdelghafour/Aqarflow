@props(['property', 'compact' => false])

@php
    $favorited = auth()->check() && $property->isFavoritedBy(auth()->user());
@endphp

<article {{ $attributes->merge(['class' => 'group flex flex-col overflow-hidden rounded-3xl border border-cream-200 bg-white shadow-[0_20px_45px_-32px_rgba(15,25,34,0.45)] transition duration-300 hover:-translate-y-1 hover:shadow-soft']) }}>
    <div class="relative aspect-[4/3] overflow-hidden bg-cream-200">
        <a href="{{ route('properties.show', $property) }}" class="block h-full w-full">
            <img
                src="{{ $property->coverUrl() }}"
                alt="{{ $property->title }}"
                loading="lazy"
                class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.04]"
            >
        </a>

        <div class="absolute start-4 top-4 flex flex-wrap gap-1.5">
            <x-badge :class="$property->listing_type->badgeClass()">{{ $property->listing_type->label() }}</x-badge>
            @if ($property->is_featured)
                <x-badge class="badge-gold">{{ __('Featured') }}</x-badge>
            @endif
            @if ($property->status->value !== 'available')
                <x-badge :class="$property->status->badgeClass()">{{ $property->status->label() }}</x-badge>
            @endif
        </div>

        @auth
            <form method="POST" action="{{ route('dashboard.favorites.toggle', $property) }}" class="absolute end-4 top-4">
                @csrf
                <button
                    type="submit"
                    class="grid h-9 w-9 place-items-center rounded-full bg-white/90 backdrop-blur transition hover:bg-white {{ $favorited ? 'text-danger-500' : 'text-ink-600 hover:text-danger-500' }}"
                    aria-label="{{ $favorited ? __('Remove from favorites') : __('Save property') }}"
                >
                    <x-icon name="heart" class="h-4.5 w-4.5 {{ $favorited ? 'fill-current' : '' }}" />
                </button>
            </form>
        @else
            <a
                href="{{ route('login') }}"
                class="absolute right-4 top-4 grid h-9 w-9 place-items-center rounded-full bg-white/90 text-ink-600 backdrop-blur transition hover:bg-white hover:text-danger-500"
                aria-label="{{ __('Log in to save') }}"
            >
                <x-icon name="heart" class="h-4.5 w-4.5" />
            </a>
        @endauth

        <span class="absolute bottom-3 start-4 rounded-full bg-ink-950/75 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.14em] text-white backdrop-blur">
            {{ $property->property_type->label() }}
        </span>
    </div>

    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-baseline justify-between gap-3">
            <p class="text-xl font-bold tracking-tight text-ink-900">
                {{ money($property->price) }}<span class="text-xs font-medium text-ink-400">{{ price_period($property->listing_type) }}</span>
            </p>
        </div>

        <a href="{{ route('properties.show', $property) }}" class="mt-2 line-clamp-1 text-[15px] font-semibold text-ink-800 transition hover:text-gold-600">
            {{ $property->title }}
        </a>

        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-ink-400">
            <x-icon name="pin" class="h-3.5 w-3.5" />
            {{ $property->locationLabel() }}
        </p>

        <div class="mt-4 flex items-center gap-4 border-t border-cream-200 pt-3.5 text-xs font-medium text-ink-500">
            <span class="flex items-center gap-1.5"><x-icon name="bed" class="h-4 w-4 text-ink-400" /> {{ __(':count bd', ['count' => $property->bedrooms]) }}</span>
            <span class="flex items-center gap-1.5"><x-icon name="bath" class="h-4 w-4 text-ink-400" /> {{ __(':count ba', ['count' => $property->bathrooms]) }}</span>
            <span class="flex items-center gap-1.5"><x-icon name="area" class="h-4 w-4 text-ink-400" /> {{ number_format($property->surface_area) }} m²</span>
        </div>
    </div>
</article>
