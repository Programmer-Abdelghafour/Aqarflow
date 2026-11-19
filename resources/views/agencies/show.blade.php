<x-layouts.public :title="$agency->name" :description="excerpt($agency->description, 150)">
    <div class="container-app pt-8">
        <nav class="flex items-center gap-2 text-xs text-ink-400">
            <a href="{{ route('home') }}" class="transition hover:text-ink-900">{{ __('Home') }}</a>
            <x-icon name="chevron-right" class="h-3 w-3 rtl:rotate-180" />
            <a href="{{ route('agencies.index') }}" class="transition hover:text-ink-900">{{ __('Agencies') }}</a>
            <x-icon name="chevron-right" class="h-3 w-3 rtl:rotate-180" />
            <span class="text-ink-600">{{ $agency->name }}</span>
        </nav>

        <section class="relative mt-5 overflow-hidden rounded-[36px] bg-ink-950 px-6 py-10 text-white sm:px-10">
            <div class="pointer-events-none absolute -right-20 -top-24 h-72 w-72 rounded-full bg-gold-400/20 blur-3xl"></div>
            <div class="relative flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-start gap-5">
                    <img src="{{ $agency->logoUrl() }}" alt="{{ $agency->name }}" class="h-20 w-20 rounded-3xl object-cover ring-4 ring-white/10">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="font-display text-3xl font-semibold tracking-tight sm:text-4xl">{{ $agency->name }}</h1>
                            @if ($agency->is_verified)
                                <span class="inline-flex items-center gap-1 rounded-full bg-white/10 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.1em] text-gold-300">
                                    <x-icon name="verified" class="h-3 w-3" /> {{ __('Verified') }}
                                </span>
                            @endif
                        </div>
                        <p class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-white/50">
                            <span class="flex items-center gap-1.5"><x-icon name="pin" class="h-4 w-4 text-gold-400" /> {{ $agency->city?->name ?? __('Morocco') }}</span>
                            @if ($agency->address)
                                <span class="flex items-center gap-1.5"><x-icon name="building" class="h-4 w-4 text-gold-400" /> {{ $agency->address }}</span>
                            @endif
                            <span class="flex items-center gap-1.5"><x-icon name="calendar" class="h-4 w-4 text-gold-400" /> {{ __('Since :year', ['year' => $stats['since']]) }}</span>
                        </p>
                        @if ($agency->description)
                            <p class="mt-4 max-w-2xl text-sm leading-6 text-white/60">{{ $agency->description }}</p>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3 sm:gap-5">
                    <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-center backdrop-blur">
                        <p class="font-display text-2xl font-semibold">{{ $stats['listings'] }}</p>
                        <p class="text-[10px] uppercase tracking-[0.14em] text-white/40">{{ __('Listings') }}</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-center backdrop-blur">
                        <p class="font-display text-2xl font-semibold">{{ $stats['members'] }}</p>
                        <p class="text-[10px] uppercase tracking-[0.14em] text-white/40">{{ __('Team') }}</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-center backdrop-blur">
                        <p class="font-display text-2xl font-semibold">{{ short_number($stats['views']) }}</p>
                        <p class="text-[10px] uppercase tracking-[0.14em] text-white/40">{{ __('Views') }}</p>
                    </div>
                </div>
            </div>
        </section>

        <div class="mt-10 grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_320px]">
            <div class="min-w-0">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="section-kicker">{{ __('Portfolio') }}</p>
                        <h2 class="mt-2 font-display text-2xl font-semibold text-ink-900">{{ __('Listings by :name', ['name' => $agency->name]) }}</h2>
                    </div>
                    <a href="{{ route('properties.index') }}" class="link-arrow">{{ __('All properties') }} <x-icon name="arrow-right" class="h-4 w-4" /></a>
                </div>

                @if ($properties->isEmpty())
                    <div class="mt-6">
                        <x-empty-state icon="building" title="{{ __('No active listings') }}" message="{{ __('This agency has no published properties right now.') }}" :action="route('properties.index')" :action-label="__('Browse all properties')" />
                    </div>
                @else
                    <div class="mt-6 grid gap-5 sm:grid-cols-2">
                        @foreach ($properties as $property)
                            <x-property-card :property="$property" />
                        @endforeach
                    </div>

                    <div class="mt-8">{{ $properties->links() }}</div>
                @endif
            </div>

            <aside class="space-y-4 lg:sticky lg:top-24">
                <div class="card-pad">
                    <h3 class="text-sm font-semibold text-ink-900">{{ __('Contact the agency') }}</h3>
                    <div class="mt-4 space-y-3 text-sm">
                        @if ($agency->phone)
                            <a href="tel:{{ $agency->phone }}" class="flex items-center gap-3 rounded-2xl bg-cream-100 px-4 py-3 text-ink-700 transition hover:bg-cream-200">
                                <x-icon name="phone" class="h-4 w-4 text-gold-600" /> {{ $agency->phone }}
                            </a>
                        @endif
                        @if ($agency->email)
                            <a href="mailto:{{ $agency->email }}" class="flex items-center gap-3 rounded-2xl bg-cream-100 px-4 py-3 text-ink-700 transition hover:bg-cream-200">
                                <x-icon name="mail" class="h-4 w-4 text-gold-600" /> {{ $agency->email }}
                            </a>
                        @endif
                        @if ($agency->website)
                            <a href="{{ $agency->website }}" target="_blank" rel="noopener" class="flex items-center gap-3 rounded-2xl bg-cream-100 px-4 py-3 text-ink-700 transition hover:bg-cream-200">
                                <x-icon name="globe" class="h-4 w-4 text-gold-600" /> {{ __('Visit website') }}
                            </a>
                        @endif
                    </div>

                    <a href="{{ route('properties.index') }}" class="btn-primary mt-4 w-full">{{ __('Browse their listings') }}</a>
                </div>

                <div class="card-pad">
                    <h3 class="text-sm font-semibold text-ink-900">{{ __('Team') }}</h3>
                    <ul class="mt-4 space-y-3">
                        <li class="flex items-center gap-3">
                            <img src="{{ $agency->owner->avatarUrl() }}" alt="{{ $agency->owner->name }}" class="h-9 w-9 rounded-full object-cover">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-ink-900">{{ $agency->owner->name }}</p>
                                <p class="text-[11px] text-ink-400">{{ __('Founder') }}</p>
                            </div>
                        </li>
                        @foreach ($agency->users as $member)
                            <li class="flex items-center gap-3">
                                <img src="{{ $member->avatarUrl() }}" alt="{{ $member->name }}" class="h-9 w-9 rounded-full object-cover">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-ink-900">{{ $member->name }}</p>
                                    <p class="text-[11px] text-ink-400">{{ $member->pivot->position ?? __('Agent') }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.public>
