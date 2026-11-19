@props(['title' => null, 'subtitle' => null])

@php
    $locale = app()->getLocale();
    $title = $title ?? __('Welcome back');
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
    <title>{{ $title }} — Aqarflow</title>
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
<body class="min-h-screen bg-cream-50">
    <div class="grid min-h-screen lg:grid-cols-[1.05fr_1fr]">
        <aside class="relative hidden overflow-hidden bg-ink-950 lg:block">
            <img src="{{ asset('images/properties/hero-villa.jpg') }}" alt="{{ __('Modern villa in Morocco') }}" class="absolute inset-0 h-full w-full object-cover opacity-60">
            <div class="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-950/55 to-ink-950/25"></div>

            <div class="relative flex h-full flex-col justify-between p-12">
                <x-brand variant="light" :href="route('home')" />

                <div class="max-w-lg">
                    <p class="section-kicker !text-gold-300">{{ __('Morocco, one platform') }}</p>
                    <h2 class="mt-4 font-display text-4xl font-semibold leading-tight text-white">
                        {{ __('Real estate decisions,') }}<br><span class="italic">{{ __('made beautifully simple.') }}</span>
                    </h2>
                    <p class="mt-4 text-sm leading-6 text-white/55">
                        {{ __('Thousands of apartments, villas, riads and offices across the kingdom — with verified agencies, secure messaging and professional dashboards.') }}
                    </p>

                    <div class="mt-10 grid grid-cols-3 gap-4 border-t border-white/10 pt-6 text-white">
                        <div>
                            <p class="font-display text-2xl font-semibold">24+</p>
                            <p class="mt-1 text-[11px] uppercase tracking-[0.14em] text-white/40">{{ __('Live listings') }}</p>
                        </div>
                        <div>
                            <p class="font-display text-2xl font-semibold">6</p>
                            <p class="mt-1 text-[11px] uppercase tracking-[0.14em] text-white/40">{{ __('Cities covered') }}</p>
                        </div>
                        <div>
                            <p class="font-display text-2xl font-semibold">4</p>
                            <p class="mt-1 text-[11px] uppercase tracking-[0.14em] text-white/40">{{ __('Partner agencies') }}</p>
                        </div>
                    </div>
                </div>

                <p class="text-xs text-white/30">© {{ date('Y') }} Aqarflow · {{ __('Casablanca, Morocco') }}</p>
            </div>
        </aside>

        <main class="flex min-h-screen flex-col px-6 py-8 sm:px-10 lg:px-16">
            <div class="flex items-center justify-between gap-3">
                <div class="lg:hidden">
                    <x-brand />
                </div>
                <a href="{{ route('home') }}" class="ms-auto inline-flex items-center gap-1.5 text-xs font-semibold text-ink-500 transition hover:text-ink-900">
                    <x-icon name="arrow-left" class="h-3.5 w-3.5 rtl:rotate-180" /> {{ __('Back to marketplace') }}
                </a>
                <x-theme-toggle />
                <x-language-switcher />
            </div>

            <div class="mx-auto flex w-full max-w-[420px] flex-1 flex-col justify-center py-10">
                <h1 class="font-display text-3xl font-semibold tracking-tight text-ink-900">{{ $title }}</h1>
                @if ($subtitle)
                    <p class="mt-2 text-sm leading-6 text-ink-500">{{ $subtitle }}</p>
                @endif

                <div class="mt-8">
                    {{ $slot }}
                </div>
            </div>

            <p class="text-center text-[11px] text-ink-400">
                {{ __("By continuing you agree to Aqarflow's terms of service and privacy policy.") }}
            </p>
        </main>
    </div>

    <x-flash />
</body>
</html>
