@props(['title' => null, 'description' => null])

@php
    $locale = app()->getLocale();
    $description = $description ?? __('Buy, rent and list real estate across Morocco. Apartments, villas, riads, land and offices — all on Aqarflow.');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $locale) }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" href="{{ asset('images/brand/aqarflow-icon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <meta property="og:image" content="{{ asset('images/brand/aqarflow-logo.png') }}">
    <title>{{ $title ? $title.' — Aqarflow' : __('Aqarflow — Morocco real estate marketplace') }}</title>
    <meta name="description" content="{{ $description }}">
    <script>
        (function () {
            try {
                if (localStorage.getItem('aqarflow-theme') === 'dark') {
                    document.documentElement.classList.add('dark');
                }
            } catch (error) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream-50 text-ink-900">
    <header class="sticky top-0 z-40 border-b border-cream-200/80 bg-cream-50/90 backdrop-blur">
        <div class="container-app flex h-[72px] items-center justify-between gap-4">
            <x-brand />

            <nav class="hidden items-center gap-8 md:flex">
                <a href="{{ route('properties.index', ['listing' => 'sale']) }}" class="nav-link {{ query_string(request(), 'listing') === 'sale' || (request()->routeIs('properties.index') && ! query_string(request(), 'listing')) ? 'nav-link-active' : '' }}">{{ __('Buy') }}</a>
                <a href="{{ route('properties.index', ['listing' => 'rent']) }}" class="nav-link {{ query_string(request(), 'listing') === 'rent' ? 'nav-link-active' : '' }}">{{ __('Rent') }}</a>
                <a href="{{ route('agencies.index') }}" class="nav-link {{ request()->routeIs('agencies.*') ? 'nav-link-active' : '' }}">{{ __('Agencies') }}</a>
                <a href="{{ route('pricing') }}" class="nav-link {{ request()->routeIs('pricing') ? 'nav-link-active' : '' }}">{{ __('Pricing') }}</a>
            </nav>

            <div class="hidden items-center gap-2.5 md:flex">
                <x-language-switcher />
                <x-theme-toggle />

                @auth
                    <a href="{{ route('dashboard.favorites.index') }}" class="icon-btn" aria-label="{{ __('Saved properties') }}">
                        <x-icon name="heart" class="h-4.5 w-4.5" />
                    </a>

                    <div class="relative">
                        <button type="button" data-toggle="#public-user-menu" aria-expanded="false" class="flex items-center gap-2 rounded-full border border-cream-300 bg-white py-1 ps-1 pe-2.5 transition hover:border-ink-300">
                            <img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}" class="h-8 w-8 rounded-full object-cover">
                            <span class="max-w-24 truncate text-xs font-semibold text-ink-700">{{ strtok(auth()->user()->name, ' ') }}</span>
                            <x-icon name="chevron-down" class="h-3.5 w-3.5 text-ink-400" />
                        </button>

                        <div id="public-user-menu" class="dropdown-panel hidden w-56">
                            <div class="border-b border-cream-200 px-3 pb-2.5 pt-1.5">
                                <p class="truncate text-sm font-semibold text-ink-900">{{ auth()->user()->name }}</p>
                                <p class="truncate text-xs text-ink-400">{{ auth()->user()->email }}</p>
                            </div>
                            <div class="pt-1.5">
                                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard.index') }}" class="dropdown-item">
                                    <x-icon name="grid" class="h-4 w-4" /> {{ __('Dashboard') }}
                                </a>
                                <a href="{{ route('dashboard.favorites.index') }}" class="dropdown-item">
                                    <x-icon name="heart" class="h-4 w-4" /> {{ __('Saved properties') }}
                                </a>
                                <a href="{{ route('dashboard.conversations.index') }}" class="dropdown-item">
                                    <x-icon name="message" class="h-4 w-4" /> {{ __('Messages') }}
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item w-full">
                                        <x-icon name="logout" class="h-4 w-4" /> {{ __('Log out') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-ink-700 transition hover:text-ink-900">{{ __('Log in') }}</a>
                    <a href="{{ route('register', ['role' => 'owner']) }}" class="btn-gold btn-sm">{{ __('List your property') }}</a>
                @endauth
            </div>

            <div class="flex items-center gap-2 md:hidden">
                <x-theme-toggle />
                @guest
                    <a href="{{ route('login') }}" class="btn-light btn-sm">{{ __('Log in') }}</a>
                @endguest
                <button type="button" data-toggle="#mobile-nav" aria-expanded="false" class="icon-btn" aria-label="{{ __('Open menu') }}">
                    <x-icon name="menu" class="h-5 w-5" />
                </button>
            </div>
        </div>

        <div id="mobile-nav" class="hidden border-t border-cream-200 bg-cream-50 px-4 pb-5 pt-3 md:hidden">
            <nav class="flex flex-col gap-1">
                <a href="{{ route('properties.index', ['listing' => 'sale']) }}" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-ink-700 hover:bg-cream-100">{{ __('Buy') }}</a>
                <a href="{{ route('properties.index', ['listing' => 'rent']) }}" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-ink-700 hover:bg-cream-100">{{ __('Rent') }}</a>
                <a href="{{ route('agencies.index') }}" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-ink-700 hover:bg-cream-100">{{ __('Agencies') }}</a>
                <a href="{{ route('pricing') }}" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-ink-700 hover:bg-cream-100">{{ __('Pricing') }}</a>
                <div class="my-2 h-px bg-cream-200"></div>
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard.index') }}" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-ink-700 hover:bg-cream-100">{{ __('Dashboard') }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-xl px-3 py-2.5 text-start text-sm font-semibold text-ink-700 hover:bg-cream-100">{{ __('Log out') }}</button>
                    </form>
                @else
                    <a href="{{ route('register', ['role' => 'owner']) }}" class="btn-gold mt-1">{{ __('List your property') }}</a>
                @endauth
                <div class="mt-3 flex items-center gap-2">
                    <x-language-switcher />
                </div>
            </nav>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer class="mt-20 bg-ink-950 text-white">
        <div class="container-app grid gap-12 py-16 lg:grid-cols-[1.4fr_1fr_1fr_1.2fr]">
            <div>
                <x-brand variant="light" />
                <p class="mt-5 max-w-xs text-sm leading-6 text-white/50">
                    {{ __('The modern real estate platform for the Moroccan market. Discover, compare and manage properties from Casablanca to Marrakech.') }}
                </p>
                <div class="mt-6 flex items-center gap-2 text-xs text-white/40">
                    <x-icon name="shield" class="h-4 w-4 text-gold-400" />
                    {{ __('Verified agencies & secure messaging') }}
                </div>
            </div>

            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-white/35">{{ __('Explore') }}</p>
                <ul class="mt-4 space-y-3 text-sm text-white/60">
                    <li><a href="{{ route('properties.index', ['listing' => 'sale']) }}" class="transition hover:text-white">{{ __('Properties for sale') }}</a></li>
                    <li><a href="{{ route('properties.index', ['listing' => 'rent']) }}" class="transition hover:text-white">{{ __('Properties for rent') }}</a></li>
                    <li><a href="{{ route('agencies.index') }}" class="transition hover:text-white">{{ __('Real estate agencies') }}</a></li>
                    <li><a href="{{ route('pricing') }}" class="transition hover:text-white">{{ __('Plans & pricing') }}</a></li>
                </ul>
            </div>

            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-white/35">{{ __('Professionals') }}</p>
                <ul class="mt-4 space-y-3 text-sm text-white/60">
                    <li><a href="{{ route('register', ['role' => 'owner']) }}" class="transition hover:text-white">{{ __('List a property') }}</a></li>
                    <li><a href="{{ route('register', ['role' => 'agency']) }}" class="transition hover:text-white">{{ __('Create an agency account') }}</a></li>
                    <li><a href="{{ route('pricing') }}" class="transition hover:text-white">{{ __('Agency subscriptions') }}</a></li>
                    <li><a href="{{ auth()->check() ? route('dashboard.index') : route('login') }}" class="transition hover:text-white">{{ __('Owner dashboard') }}</a></li>
                </ul>
            </div>

            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-white/35">{{ __('Contact') }}</p>
                <ul class="mt-4 space-y-3 text-sm text-white/60">
                    <li class="flex items-center gap-2.5"><x-icon name="mail" class="h-4 w-4 text-gold-400" /> hello@aqarflow.ma</li>
                    <li class="flex items-center gap-2.5"><x-icon name="phone" class="h-4 w-4 text-gold-400" /> +212 522 00 00 00</li>
                    <li class="flex items-center gap-2.5"><x-icon name="pin" class="h-4 w-4 text-gold-400" /> {{ __('Casablanca, Morocco') }}</li>
                </ul>
                <div class="mt-5">
                    <x-language-switcher variant="inverted" />
                </div>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div class="container-app flex flex-col items-center justify-between gap-3 py-6 text-xs text-white/35 sm:flex-row">
                <p>{{ __('© :year Aqarflow. All rights reserved.', ['year' => date('Y')]) }}</p>
                <p>{{ __('Built for the Moroccan real estate market.') }}</p>
            </div>
        </div>
    </footer>

    <x-flash />
</body>
</html>
