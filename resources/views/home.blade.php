@php
    use App\Enums\ListingType;
@endphp

<x-layouts.public>
    {{-- Hero --}}
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute -right-40 -top-40 h-[420px] w-[420px] rounded-full bg-gold-200/40 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-32 top-64 h-[320px] w-[320px] rounded-full bg-ink-100/60 blur-3xl"></div>

        <div class="container-app relative grid items-center gap-14 pb-16 pt-12 lg:grid-cols-[1.05fr_0.95fr] lg:gap-10 lg:pb-24 lg:pt-16">
            <div class="fade-up">
                <div class="flex items-center gap-3">
                    <span class="h-px w-10 bg-gold-500"></span>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-gold-600">{{ __('Morocco real estate · all in one place') }}</p>
                </div>

                <h1 class="mt-5 max-w-xl font-display text-[42px] font-semibold leading-[1.05] tracking-tight text-ink-900 sm:text-6xl">
                    {!! str_replace(':chapter', '<span class="italic text-gold-600">'.__('chapter').'</span>', __('A home for every :chapter of life.')) !!}
                </h1>

                <p class="mt-5 max-w-md text-[15px] leading-7 text-ink-500">
                    {{ __('Discover apartments, villas, riads and offices across Casablanca, Rabat, Marrakech and beyond — curated by verified agencies and owners.') }}
                </p>

                <form method="GET" action="{{ route('properties.index') }}" class="mt-8 rounded-[26px] border border-cream-200 bg-white p-2 shadow-soft">
                    <div class="grid gap-2 sm:grid-cols-[1.2fr_1fr_0.9fr_auto]">
                        <label class="relative flex items-center">
                            <x-icon name="pin" class="pointer-events-none absolute start-4 h-4.5 w-4.5 text-ink-400" />
                            <select name="city" class="select h-full border-transparent bg-transparent ps-11 shadow-none focus:ring-0">
                                <option value="">{{ __('Any city') }}</option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city->slug }}">{{ $city->name }}</option>
                                @endforeach
                            </select>
                        </label>

                        <label class="flex items-center">
                            <select name="type" class="select h-full border-transparent bg-transparent shadow-none focus:ring-0">
                                <option value="">{{ __('Property type') }}</option>
                                @foreach ($types as $row)
                                    <option value="{{ $row['type']->value }}">{{ $row['type']->label() }}</option>
                                @endforeach
                            </select>
                        </label>

                        <label class="flex items-center">
                            <select name="listing" class="select h-full border-transparent bg-transparent shadow-none focus:ring-0">
                                <option value="">{{ __('Buy or rent') }}</option>
                                @foreach (ListingType::cases() as $listing)
                                    <option value="{{ $listing->value }}">{{ $listing->label() }}</option>
                                @endforeach
                            </select>
                        </label>

                        <button type="submit" class="btn-gold px-6">
                            <x-icon name="search" class="h-4.5 w-4.5" /> {{ __('Search') }}
                        </button>
                    </div>
                </form>

                <div class="mt-7 flex flex-wrap items-center gap-x-8 gap-y-3 text-sm text-ink-500">
                    <span class="flex items-center gap-2"><x-icon name="building" class="h-4 w-4 text-gold-500" /> {{ __(':count live listings', ['count' => $stats['properties']]) }}</span>
                    <span class="flex items-center gap-2"><x-icon name="pin" class="h-4 w-4 text-gold-500" /> {{ __(':count cities', ['count' => $stats['cities']]) }}</span>
                    <span class="flex items-center gap-2"><x-icon name="shield" class="h-4 w-4 text-gold-500" /> {{ __(':count agencies', ['count' => $stats['agencies']]) }}</span>
                </div>
            </div>

            <div class="relative fade-up delay-1">
                <div class="relative overflow-hidden rounded-[36px] border border-cream-300/60 shadow-soft">
                    <img src="{{ asset('images/properties/hero-villa.jpg') }}" alt="{{ __('Modern villa with a pool in Morocco') }}" class="aspect-[4/5] w-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-ink-950/60 via-transparent to-transparent"></div>

                    <div class="absolute inset-x-5 bottom-5 flex items-end justify-between gap-4 rounded-3xl bg-white/95 p-4 backdrop-blur">
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold-600">{{ __('Featured villa') }}</p>
                            <p class="mt-1 text-sm font-semibold text-ink-900">{{ __('Villa Anfa Park, Casablanca') }}</p>
                            <p class="mt-0.5 text-xs text-ink-400">{{ __('5 bedrooms · 420 m² · pool') }}</p>
                        </div>
                        <p class="rounded-full bg-ink-900 px-3.5 py-1.5 text-xs font-semibold text-white">3.4 M DH</p>
                    </div>
                </div>

                <div class="absolute -left-4 top-8 hidden rounded-2xl border border-cream-200 bg-white px-4 py-3 shadow-soft sm:block lg:-left-8">
                    <div class="flex items-center gap-2.5">
                        <span class="grid h-9 w-9 place-items-center rounded-full bg-success-100 text-success-700"><x-icon name="check" class="h-4 w-4" /></span>
                        <div>
                            <p class="text-xs font-semibold text-ink-900">{{ __('Verified agencies') }}</p>
                            <p class="text-[11px] text-ink-400">{{ __('Every listing checked') }}</p>
                        </div>
                    </div>
                </div>

                <div class="absolute -right-3 top-1/3 hidden rounded-2xl border border-cream-200 bg-white px-4 py-3 shadow-soft sm:block lg:-right-6">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-ink-400">{{ __('Avg. response') }}</p>
                    <p class="mt-1 font-display text-xl font-semibold text-ink-900">2h 14m</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Property types --}}
    <section class="container-app">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="section-kicker">{{ __('Browse by category') }}</p>
                <h2 class="mt-2 font-display text-3xl font-semibold tracking-tight text-ink-900">{{ __('What are you looking for?') }}</h2>
            </div>
            <a href="{{ route('properties.index') }}" class="link-arrow">{{ __('Explore all listings') }} <x-icon name="arrow-right" class="h-4 w-4" /></a>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-7">
            @foreach ($types as $row)
                <a href="{{ route('properties.index', ['type' => $row['type']->value]) }}" class="group rounded-3xl border border-cream-200 bg-white p-5 transition duration-300 hover:-translate-y-1 hover:border-gold-300 hover:shadow-card">
                    <span class="grid h-11 w-11 place-items-center rounded-2xl bg-cream-100 text-ink-700 transition group-hover:bg-ink-900 group-hover:text-gold-300">
                        <x-icon :name="$row['type']->icon()" class="h-5 w-5" />
                    </span>
                    <p class="mt-4 text-sm font-semibold text-ink-900">{{ $row['type']->pluralLabel() }}</p>
                    <p class="mt-0.5 text-xs text-ink-400">{{ __(':count listings', ['count' => $row['count']]) }}</p>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Featured --}}
    <section class="container-app mt-20">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="section-kicker">{{ __('Handpicked') }}</p>
                <h2 class="section-title mt-2">{{ __('Featured properties') }}</h2>
            </div>
            <a href="{{ route('properties.index', ['sort' => 'popular']) }}" class="link-arrow">{{ __('View all') }} <x-icon name="arrow-right" class="h-4 w-4" /></a>
        </div>

        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($featured as $property)
                <x-property-card :property="$property" />
            @empty
                <div class="sm:col-span-2 lg:col-span-3">
                    <x-empty-state icon="building" title="{{ __('Featured listings coming soon') }}" message="{{ __('Our team is curating the best properties across Morocco. Browse all listings in the meantime.') }}" :action="route('properties.index')" :action-label="__('Browse listings')" />
                </div>
            @endforelse
        </div>
    </section>

    {{-- Cities --}}
    <section class="container-app mt-20">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="section-kicker">{{ __('Across the kingdom') }}</p>
                <h2 class="section-title mt-2">{{ __('Explore by city') }}</h2>
            </div>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-6">
            @foreach ($cities as $city)
                <a href="{{ route('properties.index', ['city' => $city->slug]) }}" class="group relative overflow-hidden rounded-3xl">
                    <img src="{{ $city->imageUrl() }}" alt="{{ $city->name }}" loading="lazy" class="aspect-[3/4] w-full object-cover transition duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-ink-950/80 via-ink-950/20 to-transparent"></div>
                    <div class="absolute inset-x-4 bottom-4 text-white">
                        <p class="font-display text-lg font-semibold">{{ $city->name }}</p>
                        <p class="text-[11px] text-white/60">{{ __(':count properties', ['count' => $city->properties_count]) }}</p>
                    </div>
                    @if ($city->region)
                        <span class="absolute start-4 top-4 rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.12em] text-white backdrop-blur">{{ $city->region }}</span>
                    @endif
                </a>
            @endforeach
        </div>
    </section>

    {{-- Latest --}}
    <section class="container-app mt-20">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="section-kicker">{{ __('Fresh on the market') }}</p>
                <h2 class="section-title mt-2">{{ __('Newest listings') }}</h2>
            </div>
            <a href="{{ route('properties.index') }}" class="link-arrow">{{ __('See everything') }} <x-icon name="arrow-right" class="h-4 w-4" /></a>
        </div>

        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($latest as $property)
                <x-property-card :property="$property" />
            @endforeach
        </div>
    </section>

    {{-- Pro panel --}}
    <section class="container-app mt-20">
        <div class="relative overflow-hidden rounded-[40px] bg-ink-950 px-6 py-14 text-white sm:px-12 lg:px-16">
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-gold-400/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-32 left-1/3 h-72 w-72 rounded-full bg-ink-600/40 blur-3xl"></div>

            <div class="relative grid gap-12 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
                <div>
                    <p class="section-kicker !text-gold-300">{{ __('For owners & agencies') }}</p>
                    <h2 class="mt-4 max-w-lg font-display text-4xl font-semibold leading-tight sm:text-[44px]">
                        {{ __('A workspace as polished as the homes you sell.') }}
                    </h2>
                    <p class="mt-4 max-w-md text-sm leading-7 text-white/55">
                        {{ __('Publish listings in minutes, track views and inquiries, message buyers and grow your agency with a subscription built for the Moroccan market.') }}
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('register', ['role' => 'agency']) }}" class="btn-gold btn-lg">{{ __('Create an agency account') }}</a>
                        <a href="{{ route('pricing') }}" class="btn-outline btn-lg">{{ __('See plans') }}</a>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-x-7 gap-y-3 text-xs text-white/50">
                        <span class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4 text-gold-400" /> {{ __('Unlimited photos') }}</span>
                        <span class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4 text-gold-400" /> {{ __('Inquiry inbox') }}</span>
                        <span class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4 text-gold-400" /> {{ __('Team accounts') }}</span>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-5 backdrop-blur">
                        <div class="flex items-center justify-between">
                            <span class="grid h-9 w-9 place-items-center rounded-full bg-gold-400/20 text-gold-300"><x-icon name="eye" class="h-4 w-4" /></span>
                            <span class="rounded-full bg-success-500/20 px-2 py-0.5 text-[10px] font-semibold text-success-100">+18%</span>
                        </div>
                        <p class="mt-4 font-display text-3xl font-semibold">12 480</p>
                        <p class="text-xs text-white/45">{{ __('Listing views this month') }}</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-5 backdrop-blur sm:mt-8">
                        <div class="flex items-center justify-between">
                            <span class="grid h-9 w-9 place-items-center rounded-full bg-white/10 text-white"><x-icon name="mail" class="h-4 w-4" /></span>
                            <span class="rounded-full bg-gold-400/20 px-2 py-0.5 text-[10px] font-semibold text-gold-200">{{ __(':count new', ['count' => 7]) }}</span>
                        </div>
                        <p class="mt-4 font-display text-3xl font-semibold">86</p>
                        <p class="text-xs text-white/45">{{ __('Inquiries received') }}</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-5 backdrop-blur">
                        <div class="flex items-center justify-between">
                            <span class="grid h-9 w-9 place-items-center rounded-full bg-white/10 text-white"><x-icon name="building" class="h-4 w-4" /></span>
                            <span class="rounded-full bg-white/10 px-2 py-0.5 text-[10px] font-semibold text-white/70">{{ __(':count live', ['count' => 14]) }}</span>
                        </div>
                        <p class="mt-4 font-display text-3xl font-semibold">14</p>
                        <p class="text-xs text-white/45">{{ __('Active properties') }}</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-5 backdrop-blur sm:mt-8">
                        <div class="flex items-center justify-between">
                            <span class="grid h-9 w-9 place-items-center rounded-full bg-gold-400/20 text-gold-300"><x-icon name="message" class="h-4 w-4" /></span>
                        </div>
                        <p class="mt-4 font-display text-3xl font-semibold">98%</p>
                        <p class="text-xs text-white/45">{{ __('Response rate') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Agencies --}}
    <section class="container-app mt-20">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="section-kicker">{{ __('Trusted partners') }}</p>
                <h2 class="section-title mt-2">{{ __('Agencies you can rely on') }}</h2>
            </div>
            <a href="{{ route('agencies.index') }}" class="link-arrow">{{ __('All agencies') }} <x-icon name="arrow-right" class="h-4 w-4" /></a>
        </div>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($agencies as $agency)
                <a href="{{ route('agencies.show', $agency) }}" class="group card-pad transition duration-300 hover:-translate-y-1 hover:shadow-soft">
                    <div class="flex items-center gap-3">
                        <img src="{{ $agency->logoUrl() }}" alt="{{ $agency->name }}" class="h-12 w-12 rounded-2xl object-cover">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-ink-900">{{ $agency->name }}</p>
                            <p class="text-xs text-ink-400">{{ $agency->city?->name ?? __('Morocco') }}</p>
                        </div>
                    </div>
                    <div class="mt-5 flex items-center justify-between border-t border-cream-200 pt-4 text-xs">
                        <span class="text-ink-500">{{ __(':count listings', ['count' => $agency->properties_count]) }}</span>
                        @if ($agency->is_verified)
                            <span class="inline-flex items-center gap-1 font-semibold text-success-700"><x-icon name="verified" class="h-3.5 w-3.5" /> {{ __('Verified') }}</span>
                        @else
                            <span class="text-ink-400">{{ __('New partner') }}</span>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Plans --}}
    <section class="container-app mt-20">
        <div class="text-center">
            <p class="section-kicker">{{ __('Subscriptions') }}</p>
            <h2 class="section-title mt-2">{{ __('Simple plans for serious sellers') }}</h2>
            <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-ink-500">{{ __('Start free, then unlock more listings, featured placement and agency tools as you grow.') }}</p>
        </div>

        <div class="mt-10 grid gap-5 lg:grid-cols-3">
            @foreach ($plans as $plan)
                <div class="relative flex flex-col rounded-3xl border {{ $plan->is_featured ? 'border-ink-900 bg-ink-950 text-white shadow-soft' : 'border-cream-200 bg-white' }} p-7">
                    @if ($plan->is_featured)
                        <span class="absolute -top-3 start-7 rounded-full bg-gold-400 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.14em] text-ink-900">{{ __('Most popular') }}</span>
                    @endif

                    <p class="{{ $plan->is_featured ? 'text-gold-300' : 'text-ink-400' }} text-[11px] font-semibold uppercase tracking-[0.2em]">{{ __($plan->name) }}</p>
                    <p class="mt-4 font-display text-4xl font-semibold">{{ $plan->isFree() ? __('Free') : money($plan->price_monthly) }}</p>
                    <p class="mt-1 text-xs {{ $plan->is_featured ? 'text-white/45' : 'text-ink-400' }}">{{ $plan->isFree() ? __('forever') : __('per month') }} · {{ $plan->limitLabel() }}</p>

                    <ul class="mt-6 space-y-2.5 text-sm">
                        @foreach (array_slice($plan->features ?? [], 0, 5) as $feature)
                            <li class="flex items-start gap-2.5 {{ $plan->is_featured ? 'text-white/70' : 'text-ink-600' }}">
                                <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 {{ $plan->is_featured ? 'text-gold-400' : 'text-success-500' }}" />
                                {{ __($feature) }}
                            </li>
                        @endforeach
                    </ul>

                    <a href="{{ route('pricing') }}" class="mt-7 {{ $plan->is_featured ? 'btn-gold' : 'btn-light' }} w-full">{{ __('View details') }}</a>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Closing CTA --}}
    <section class="container-app mt-20">
        <div class="flex flex-col items-center justify-between gap-6 rounded-[36px] border border-gold-300/60 bg-gradient-to-r from-gold-100 via-cream-100 to-gold-100 dark:border-gold-400/30 dark:from-ink-800 dark:via-ink-900 dark:to-ink-800 px-8 py-12 text-center sm:flex-row sm:text-start">
            <div>
                <h2 class="font-display text-3xl font-semibold tracking-tight text-ink-900">{{ __('Ready to list your first property?') }}</h2>
                <p class="mt-2 text-sm text-ink-500">{{ __('Join owners and agencies already selling smarter with Aqarflow.') }}</p>
            </div>
            <div class="flex flex-wrap justify-center gap-3">
                <a href="{{ route('register', ['role' => 'owner']) }}" class="btn-primary btn-lg">{{ __('Get started free') }}</a>
                <a href="{{ route('pricing') }}" class="btn-light btn-lg">{{ __('Compare plans') }}</a>
            </div>
        </div>
    </section>
</x-layouts.public>
