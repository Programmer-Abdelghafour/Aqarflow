@php
    $maxRevenue = max(collect($revenueTrend)->max('value'), 1);
    $maxSignups = max(collect($signupTrend)->max('value'), 1);
    $totalProperties = max($propertyStatuses->sum(), 1);
    $totalUsers = max($usersByRole->sum(), 1);
@endphp

<x-layouts.dashboard :title="__('Admin overview')">
    <div class="space-y-6">
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <x-stat-card :label="__('Total users')" :value="number_format($stats['users'])" icon="users" :hint="__(':agencies agencies · :owners owners', ['agencies' => $usersByRole['agency'] ?? 0, 'owners' => $usersByRole['owner'] ?? 0])" />
            <x-stat-card :label="__('Properties')" :value="number_format($stats['properties'])" icon="building" tone="navy" :hint="__(':count inquiries received', ['count' => number_format($stats['inquiries'])])" />
            <x-stat-card :label="__('Platform revenue')" :value="money($stats['revenue'])" icon="wallet" tone="green" :hint="__(':amount this month', ['amount' => money($revenueThisMonth)])" />
            <x-stat-card :label="__('Active subscriptions')" :value="number_format($stats['active_subscriptions'])" icon="key" tone="cream" :hint="__('Paid plans currently running')" />
            <x-stat-card :label="__('Agencies')" :value="number_format($stats['agencies'])" icon="store" :hint="__('Professional accounts on the platform')" />
            <x-stat-card :label="__('Inquiries')" :value="number_format($stats['inquiries'])" icon="mail" tone="navy" :hint="__('Buyer contact requests')" />
        </div>

        <div class="grid gap-5 lg:grid-cols-2">
            <div class="card-pad">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-semibold text-ink-900">{{ __('Revenue trend') }}</p>
                        <p class="mt-0.5 text-xs text-ink-400">{{ __('Subscription payments, last 6 months') }}</p>
                    </div>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-gold-200/70 text-gold-700"><x-icon name="trend-up" class="h-4 w-4" /></span>
                </div>

                <div class="mt-7 flex h-40 items-end gap-3">
                    @foreach ($revenueTrend as $point)
                        @php $height = max(5, (int) round($point['value'] / $maxRevenue * 100)); @endphp
                        <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2">
                            <span class="text-[9px] font-semibold text-ink-400 opacity-0 transition group-hover:opacity-100">{{ short_number($point['value']) }}</span>
                            <div class="w-full rounded-t-lg bg-gold-400 transition group-hover:bg-gold-500" style="height: {{ $height }}%"></div>
                            <span class="text-[10px] font-medium uppercase tracking-[0.1em] text-ink-400">{{ $point['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card-pad">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-semibold text-ink-900">{{ __('New signups') }}</p>
                        <p class="mt-0.5 text-xs text-ink-400">{{ __('Accounts created per month') }}</p>
                    </div>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-cream-200 text-ink-700"><x-icon name="users" class="h-4 w-4" /></span>
                </div>

                <div class="mt-7 flex h-40 items-end gap-3">
                    @foreach ($signupTrend as $point)
                        @php $height = max(5, (int) round($point['value'] / $maxSignups * 100)); @endphp
                        <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2">
                            <span class="text-[9px] font-semibold text-ink-400 opacity-0 transition group-hover:opacity-100">{{ $point['value'] }}</span>
                            <div class="w-full rounded-t-lg bg-ink-900 transition group-hover:bg-ink-700" style="height: {{ $height }}%"></div>
                            <span class="text-[10px] font-medium uppercase tracking-[0.1em] text-ink-400">{{ $point['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="grid gap-5 lg:grid-cols-3">
            <div class="card-pad">
                <p class="text-sm font-semibold text-ink-900">{{ __('Users by role') }}</p>
                <div class="mt-4 space-y-3">
                    @foreach ($usersByRole as $role => $count)
                        <div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-medium capitalize text-ink-700">{{ __(ucfirst(str_replace('_', ' ', $role))) }}</span>
                                <span class="font-semibold text-ink-900">{{ $count }}</span>
                            </div>
                            <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-cream-200">
                                <div class="h-full rounded-full bg-ink-800" style="width: {{ max(3, (int) round($count / $totalUsers * 100)) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card-pad">
                <p class="text-sm font-semibold text-ink-900">{{ __('Properties by status') }}</p>
                <div class="mt-4 space-y-3">
                    @foreach ($propertyStatuses as $status => $count)
                        <div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-medium capitalize text-ink-700">{{ __(ucfirst($status)) }}</span>
                                <span class="font-semibold text-ink-900">{{ $count }}</span>
                            </div>
                            <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-cream-200">
                                <div class="h-full rounded-full bg-gold-500" style="width: {{ max(3, (int) round($count / $totalProperties * 100)) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card-pad">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-ink-900">{{ __('Top agencies') }}</p>
                    <a href="{{ route('admin.agencies.index') }}" class="text-xs font-semibold text-ink-400 transition hover:text-ink-900">{{ __('Manage') }}</a>
                </div>
                <div class="mt-4 space-y-3">
                    @foreach ($topAgencies as $agency)
                        <div class="flex items-center gap-2.5">
                            <img src="{{ $agency->logoUrl() }}" alt="{{ $agency->name }}" class="h-8 w-8 rounded-full object-cover">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-semibold text-ink-900">{{ $agency->name }}</p>
                                <p class="text-[10px] text-ink-400">{{ __(':count listings', ['count' => $agency->properties_count]) }}</p>
                            </div>
                            @if ($agency->is_verified)
                                <x-icon name="verified" class="h-4 w-4 text-success-500" />
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="grid gap-5 lg:grid-cols-2">
            <div class="card overflow-hidden">
                <div class="flex items-center justify-between border-b border-cream-200 px-5 py-4">
                    <p class="text-sm font-semibold text-ink-900">{{ __('Newest users') }}</p>
                    <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-ink-400 transition hover:text-ink-900">{{ __('All users') }}</a>
                </div>
                <div class="divide-y divide-cream-200">
                    @foreach ($recentUsers as $user)
                        <div class="flex items-center gap-3 px-5 py-3">
                            <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="h-8 w-8 rounded-full object-cover">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-semibold text-ink-900">{{ $user->name }}</p>
                                <p class="truncate text-[10px] text-ink-400">{{ $user->email }}</p>
                            </div>
                            <x-badge :class="$user->role->badgeClass()">{{ $user->role->label() }}</x-badge>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card overflow-hidden">
                <div class="flex items-center justify-between border-b border-cream-200 px-5 py-4">
                    <p class="text-sm font-semibold text-ink-900">{{ __('Latest listings') }}</p>
                    <a href="{{ route('admin.properties.index') }}" class="text-xs font-semibold text-ink-400 transition hover:text-ink-900">{{ __('Moderate') }}</a>
                </div>
                <div class="divide-y divide-cream-200">
                    @foreach ($recentProperties as $property)
                        <div class="flex items-center gap-3 px-5 py-3">
                            <img src="{{ $property->coverUrl() }}" alt="{{ $property->title }}" class="h-9 w-12 shrink-0 rounded-lg object-cover">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-semibold text-ink-900">{{ $property->title }}</p>
                                <p class="truncate text-[10px] text-ink-400">{{ $property->city?->name }} · {{ $property->user?->name }}</p>
                            </div>
                            <x-badge :class="$property->status->badgeClass()">{{ $property->status->label() }}</x-badge>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-layouts.dashboard>
