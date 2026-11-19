<x-layouts.dashboard :title="__('Saved searches')">
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-display text-2xl font-semibold tracking-tight text-ink-900">{{ __('Saved searches') }}</h2>
                <p class="mt-1 text-sm text-ink-500">{{ __('Get email and SMS alerts when new listings match your criteria.') }}</p>
            </div>
            <a href="{{ route('properties.index') }}" class="btn-light btn-sm"><x-icon name="search" class="h-4 w-4" /> {{ __('Search properties') }}</a>
        </div>

        @if ($searches->isEmpty())
            <x-empty-state
                icon="search"
                title="{{ __('No saved searches yet') }}"
                message="{{ __('Run a search on the listings page, then save it to get alerts for new matches.') }}"
                :action="route('properties.index')"
                :action-label="__('Browse properties')"
            />
        @else
            <div class="grid gap-5 lg:grid-cols-2">
                @foreach ($searches as $search)
                    <article class="card-pad flex flex-col gap-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <h3 class="truncate text-base font-semibold text-ink-900">{{ $search->name }}</h3>
                                <p class="mt-1 text-xs text-ink-400">
                                    {{ trans_choice(':count match|:count matches', $search->matches_count) }}
                                    · {{ $search->last_notified_at ? __('Last alert :time', ['time' => $search->last_notified_at->diffForHumans()]) : __('Alerts active') }}
                                </p>
                            </div>
                            <x-badge class="badge-green shrink-0">{{ __('Active') }}</x-badge>
                        </div>

                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($search->filterChips() as $chip)
                                <span class="chip !cursor-default !py-1 text-[11px]">{{ $chip }}</span>
                            @endforeach
                        </div>

                        <div class="mt-auto flex items-center justify-between gap-3 border-t border-cream-200 pt-4">
                            <a href="{{ route('properties.index', $search->filters) }}" class="btn-light btn-sm">
                                {{ __('View matches') }} <x-icon name="arrow-right" class="h-3.5 w-3.5 rtl:rotate-180" />
                            </a>

                            <form method="POST" action="{{ route('dashboard.searches.destroy', $search) }}" data-confirm="{{ __('Delete this saved search? You will stop receiving alerts for it.') }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-danger-500 transition hover:text-danger-700">{{ __('Delete') }}</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.dashboard>
