@props(['title' => null])

@php
    $user = auth()->user();
    $isAdmin = $user->isAdmin();
    $canPublish = $user->canPublish();
    $locale = app()->getLocale();

    if ($isAdmin) {
        $primaryNav = [
            ['label' => __('Overview'), 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'grid'],
            ['label' => __('Users'), 'route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'icon' => 'users'],
            ['label' => __('Properties'), 'route' => 'admin.properties.index', 'pattern' => 'admin.properties.*', 'icon' => 'building'],
            ['label' => __('Agencies'), 'route' => 'admin.agencies.index', 'pattern' => 'admin.agencies.*', 'icon' => 'store'],
            ['label' => __('Plans'), 'route' => 'admin.plans.index', 'pattern' => 'admin.plans.*', 'icon' => 'wallet'],
            ['label' => __('Subscriptions'), 'route' => 'admin.subscriptions.index', 'pattern' => 'admin.subscriptions.*', 'icon' => 'key'],
        ];
    } elseif ($canPublish) {
        $primaryNav = [
            ['label' => __('Dashboard'), 'route' => 'dashboard.index', 'pattern' => 'dashboard.index', 'icon' => 'grid'],
            ['label' => __('My properties'), 'route' => 'dashboard.properties.index', 'pattern' => 'dashboard.properties.*', 'icon' => 'building'],
            ['label' => __('Inquiries'), 'route' => 'dashboard.inquiries.index', 'pattern' => 'dashboard.inquiries.*', 'icon' => 'mail'],
            ['label' => __('Messages'), 'route' => 'dashboard.conversations.index', 'pattern' => 'dashboard.conversations.*', 'icon' => 'message'],
            ['label' => __('Saved properties'), 'route' => 'dashboard.favorites.index', 'pattern' => 'dashboard.favorites.*', 'icon' => 'heart'],
            ['label' => __('Saved searches'), 'route' => 'dashboard.searches.index', 'pattern' => 'dashboard.searches.*', 'icon' => 'search'],
            ['label' => __('Subscription'), 'route' => 'dashboard.subscription.index', 'pattern' => 'dashboard.subscription.*', 'icon' => 'wallet'],
        ];

        if ($user->isAgency()) {
            $primaryNav[] = ['label' => __('Agency profile'), 'route' => 'dashboard.agency.edit', 'pattern' => 'dashboard.agency.edit', 'icon' => 'store'];
            $primaryNav[] = ['label' => __('Team'), 'route' => 'dashboard.agency.team', 'pattern' => 'dashboard.agency.team', 'icon' => 'users'];
        }
    } else {
        $primaryNav = [
            ['label' => __('Overview'), 'route' => 'dashboard.index', 'pattern' => 'dashboard.index', 'icon' => 'grid'],
            ['label' => __('Saved properties'), 'route' => 'dashboard.favorites.index', 'pattern' => 'dashboard.favorites.*', 'icon' => 'heart'],
            ['label' => __('Saved searches'), 'route' => 'dashboard.searches.index', 'pattern' => 'dashboard.searches.*', 'icon' => 'search'],
            ['label' => __('Messages'), 'route' => 'dashboard.conversations.index', 'pattern' => 'dashboard.conversations.*', 'icon' => 'message'],
        ];
    }

    $accountNav = [
        ['label' => __('Notifications'), 'route' => 'dashboard.notifications.index', 'pattern' => 'dashboard.notifications.*', 'icon' => 'bell'],
        ['label' => __('Profile'), 'route' => 'dashboard.profile.edit', 'pattern' => 'dashboard.profile.*', 'icon' => 'user'],
    ];

    if ($isAdmin) {
        array_splice($accountNav, 1, 0, [[
            'label' => __('View marketplace'), 'route' => 'home', 'pattern' => 'home', 'icon' => 'globe',
        ]]);
    }

    $unreadCount = $user->unreadNotifications()->count();
    $recentNotifications = $user->unreadNotifications()->latest()->take(4)->get();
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
    <title>{{ $title ? $title.' — Aqarflow' : __('Dashboard — Aqarflow') }}</title>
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
<body class="min-h-screen bg-cream-100">
    <div data-sidebar-overlay class="fixed inset-0 z-40 hidden bg-ink-950/50 backdrop-blur-sm lg:hidden"></div>

    <aside data-sidebar class="fixed inset-y-3 start-3 z-50 flex w-[252px] {{ $locale === 'ar' ? 'translate-x-full' : '-translate-x-full' }} flex-col rounded-[28px] border border-cream-200 bg-white px-3 py-4 shadow-soft transition-transform duration-300 lg:translate-x-0">
        <div class="flex items-center justify-between px-2">
            <x-brand />
            <button type="button" data-sidebar-close class="icon-btn h-8 w-8 lg:hidden" aria-label="{{ __('Close menu') }}">
                <x-icon name="x" class="h-4 w-4" />
            </button>
        </div>

        <p class="mt-7 px-4 text-[10px] font-semibold uppercase tracking-[0.22em] text-ink-300">{{ __('Menu') }}</p>
        <nav class="mt-2.5 flex-1 space-y-1 overflow-y-auto no-scrollbar pb-2">
            @foreach ($primaryNav as $item)
                <a href="{{ route($item['route']) }}" class="sidebar-link {{ request()->routeIs($item['pattern']) ? 'sidebar-link-active' : '' }}">
                    <x-icon :name="$item['icon']" class="h-4.5 w-4.5" />
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach

            <p class="px-4 pb-1.5 pt-5 text-[10px] font-semibold uppercase tracking-[0.22em] text-ink-300">{{ __('Account') }}</p>

            @foreach ($accountNav as $item)
                <a href="{{ route($item['route']) }}" class="sidebar-link {{ request()->routeIs($item['pattern']) ? 'sidebar-link-active' : '' }}">
                    <x-icon :name="$item['icon']" class="h-4.5 w-4.5" />
                    <span>{{ $item['label'] }}</span>
                    @if ($item['route'] === 'dashboard.notifications.index' && $unreadCount > 0)
                        <span class="ms-auto grid h-5 min-w-5 place-items-center rounded-full bg-gold-400 px-1 text-[10px] font-bold text-ink-900">{{ $unreadCount }}</span>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="border-t border-cream-200 pt-3">
            @if ($canPublish)
                <a href="{{ route('dashboard.properties.create') }}" class="btn-gold w-full">
                    <x-icon name="plus" class="h-4 w-4" /> {{ __('Add property') }}
                </a>
            @else
                <a href="{{ route('properties.index') }}" class="btn-primary w-full">
                    <x-icon name="search" class="h-4 w-4" /> {{ __('Browse homes') }}
                </a>
            @endif

            <div class="mt-3 flex items-center gap-2.5 rounded-2xl px-2 py-2">
                <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="h-9 w-9 rounded-full object-cover">
                <div class="min-w-0 flex-1">
                    <p class="truncate text-xs font-semibold text-ink-800">{{ $user->name }}</p>
                    <p class="truncate text-[11px] text-ink-400">{{ $user->role->label() }}</p>
                </div>
            </div>
        </div>
    </aside>

    <div class="lg:ps-[268px]">
        <header class="sticky top-0 z-30 border-b border-cream-200/70 bg-cream-100/85 backdrop-blur">
            <div class="flex items-center justify-between gap-3 px-4 py-4 sm:px-6 xl:pe-10">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" data-sidebar-open class="icon-btn lg:hidden" aria-label="{{ __('Open menu') }}">
                        <x-icon name="menu" class="h-5 w-5" />
                    </button>
                    <div class="min-w-0">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-ink-400">{{ __(':role workspace', ['role' => $user->role->label()]) }}</p>
                        <h1 class="truncate font-display text-2xl font-semibold tracking-tight text-ink-900 sm:text-[27px]">
                            {{ __('Hello,') }} <span class="italic">{{ strtok($user->name, ' ') }}</span>
                        </h1>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <x-language-switcher class="hidden sm:inline-flex" />
                    <x-theme-toggle />

                    <span class="hidden items-center gap-2 rounded-full border border-cream-300 bg-white px-3.5 py-2 text-xs font-medium text-ink-500 lg:flex">
                        <x-icon name="calendar" class="h-4 w-4 text-ink-400" />
                        {{ now()->translatedFormat('D, M j') }}
                    </span>

                    <div class="relative">
                        <button type="button" data-toggle="#notifications-menu" aria-expanded="false" class="icon-btn relative" aria-label="{{ __('Notifications') }}">
                            <x-icon name="bell" class="h-4.5 w-4.5" />
                            @if ($unreadCount > 0)
                                <span class="absolute end-2 top-2 h-2 w-2 rounded-full bg-danger-500 ring-2 ring-white"></span>
                            @endif
                        </button>

                        <div id="notifications-menu" class="dropdown-panel hidden w-80">
                            <div class="flex items-center justify-between border-b border-cream-200 px-3 pb-2.5 pt-1.5">
                                <p class="text-sm font-semibold text-ink-900">{{ __('Notifications') }}</p>
                                @if ($unreadCount > 0)
                                    <span class="badge-gold">{{ __(':count new', ['count' => $unreadCount]) }}</span>
                                @endif
                            </div>

                            <div class="py-1">
                                @forelse ($recentNotifications as $notification)
                                    <a href="{{ $notification->data['url'] ?? route('dashboard.notifications.index') }}" class="flex gap-3 rounded-xl px-3 py-2.5 transition hover:bg-cream-100">
                                        <span class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-full bg-gold-200/70 text-gold-700">
                                            <x-icon :name="$notification->data['icon'] ?? 'bell'" class="h-4 w-4" />
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block truncate text-xs font-semibold text-ink-800">{{ $notification->data['title'] ?? __('Notification') }}</span>
                                            <span class="mt-0.5 block truncate text-[11px] text-ink-400">{{ $notification->data['body'] ?? '' }}</span>
                                            <span class="mt-1 block text-[10px] text-ink-300">{{ $notification->created_at->diffForHumans() }}</span>
                                        </span>
                                    </a>
                                @empty
                                    <p class="px-3 py-6 text-center text-xs text-ink-400">{{ __("You're all caught up.") }}</p>
                                @endforelse
                            </div>

                            <a href="{{ route('dashboard.notifications.index') }}" class="block border-t border-cream-200 px-3 py-2.5 text-center text-xs font-semibold text-ink-700 transition hover:bg-cream-100">
                                {{ __('View all notifications') }}
                            </a>
                        </div>
                    </div>

                    <div class="relative">
                        <button type="button" data-toggle="#dashboard-user-menu" aria-expanded="false" class="flex items-center gap-2 rounded-full border border-cream-300 bg-white py-1 ps-1 pe-2 transition hover:border-ink-300">
                            <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="h-8 w-8 rounded-full object-cover">
                            <x-icon name="chevron-down" class="h-3.5 w-3.5 text-ink-400" />
                        </button>

                        <div id="dashboard-user-menu" class="dropdown-panel hidden w-56">
                            <div class="border-b border-cream-200 px-3 pb-2.5 pt-1.5">
                                <p class="truncate text-sm font-semibold text-ink-900">{{ $user->name }}</p>
                                <p class="truncate text-xs text-ink-400">{{ $user->email }}</p>
                            </div>
                            <div class="pt-1.5">
                                @if ($isAdmin)
                                    <a href="{{ route('admin.dashboard') }}" class="dropdown-item"><x-icon name="grid" class="h-4 w-4" /> {{ __('Admin overview') }}</a>
                                @else
                                    <a href="{{ route('dashboard.index') }}" class="dropdown-item"><x-icon name="grid" class="h-4 w-4" /> {{ __('Dashboard') }}</a>
                                @endif
                                <a href="{{ route('dashboard.profile.edit') }}" class="dropdown-item"><x-icon name="user" class="h-4 w-4" /> {{ __('Profile settings') }}</a>
                                <a href="{{ route('home') }}" class="dropdown-item"><x-icon name="globe" class="h-4 w-4" /> {{ __('Back to site') }}</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item w-full"><x-icon name="logout" class="h-4 w-4" /> {{ __('Log out') }}</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="mx-auto w-full max-w-[1440px] px-4 pb-16 pt-6 sm:px-6 xl:pe-10">
            {{ $slot }}
        </main>
    </div>

    <x-flash />
</body>
</html>
