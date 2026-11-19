<x-layouts.public :title="__('Real estate agencies in Morocco')">
    <section class="border-b border-cream-200 bg-cream-100/60">
        <div class="container-app py-12">
            <p class="section-kicker">{{ __('Professional partners') }}</p>
            <h1 class="mt-3 font-display text-4xl font-semibold tracking-tight text-ink-900 sm:text-5xl">{{ __('Real estate agencies') }}</h1>
            <p class="mt-3 max-w-xl text-sm leading-6 text-ink-500">
                {{ __('Work with verified Moroccan agencies that list on Aqarflow. Browse their portfolios, visit their profile pages and get in touch directly.') }}
            </p>
        </div>
    </section>

    <div class="container-app py-12">
        @if ($agencies->isEmpty())
            <x-empty-state icon="store" title="{{ __('No agencies yet') }}" message="{{ __('Agencies are joining Aqarflow every week. Check back soon.') }}" :action="route('properties.index')" :action-label="__('Browse properties')" />
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($agencies as $agency)
                    <article class="card-pad flex flex-col transition duration-300 hover:-translate-y-1 hover:shadow-soft">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <img src="{{ $agency->logoUrl() }}" alt="{{ $agency->name }}" class="h-14 w-14 rounded-2xl object-cover">
                                <div class="min-w-0">
                                    <a href="{{ route('agencies.show', $agency) }}" class="block truncate text-[15px] font-semibold text-ink-900 transition hover:text-gold-600">{{ $agency->name }}</a>
                                    <p class="mt-0.5 flex items-center gap-1 text-xs text-ink-400">
                                        <x-icon name="pin" class="h-3.5 w-3.5" /> {{ $agency->city?->name ?? __('Morocco') }}
                                    </p>
                                </div>
                            </div>
                            @if ($agency->is_verified)
                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-success-100 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.1em] text-success-700">
                                    <x-icon name="verified" class="h-3 w-3" /> {{ __('Verified') }}
                                </span>
                            @endif
                        </div>

                        <p class="mt-4 flex-1 text-sm leading-6 text-ink-500">{{ excerpt($agency->description, 120) ?: __('Professional real estate services across Morocco.') }}</p>

                        <div class="mt-5 flex items-center justify-between border-t border-cream-200 pt-4 text-xs">
                            <span class="font-semibold text-ink-700">{{ __(':count active listings', ['count' => $agency->properties_count]) }}</span>
                            <a href="{{ route('agencies.show', $agency) }}" class="inline-flex items-center gap-1 font-semibold text-ink-900 transition hover:gap-2 hover:text-gold-600">
                                {{ __('View profile') }} <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-10">{{ $agencies->links() }}</div>
        @endif
    </div>
</x-layouts.public>
