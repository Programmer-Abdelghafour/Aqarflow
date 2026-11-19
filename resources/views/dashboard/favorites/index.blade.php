<x-layouts.dashboard :title="__('Saved properties')">
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-display text-2xl font-semibold tracking-tight text-ink-900">{{ __('Saved properties') }}</h2>
                <p class="mt-1 text-sm text-ink-500">{{ __('Your shortlist of homes across Morocco.') }}</p>
            </div>
            <a href="{{ route('properties.index') }}" class="btn-light btn-sm"><x-icon name="search" class="h-4 w-4" /> {{ __('Find more') }}</a>
        </div>

        @if ($favorites->isEmpty())
            <x-empty-state icon="heart" title="{{ __('Your shortlist is empty') }}" message="{{ __('Tap the heart on any listing to save it here and compare later.') }}" :action="route('properties.index')" :action-label="__('Browse properties')" />
        @else
            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($favorites as $property)
                    <x-property-card :property="$property" />
                @endforeach
            </div>

            <div>{{ $favorites->links() }}</div>
        @endif
    </div>
</x-layouts.dashboard>
