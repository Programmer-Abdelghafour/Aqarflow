@php
    $maxViews = max(collect($viewTrend)->max('value'), 1);
    $totalViews = collect($viewTrend)->sum('value');
@endphp

<x-layouts.dashboard :title="__('Dashboard')">
    <div class="space-y-6">
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-stat-card :label="__('Total properties')" :value="$stats['properties']" icon="building" :hint="__(':count available for buyers', ['count' => $stats['available']])" />
            <x-stat-card :label="__('Listing views')" :value="short_number($stats['views'])" icon="eye" tone="navy" :hint="__(':count views in the last 6 months', ['count' => short_number($totalViews)])" />
            <x-stat-card :label="__('Total inquiries')" :value="$stats['inquiries']" icon="mail" tone="green" :hint="__(':count waiting for a reply', ['count' => $stats['new_inquiries']])" />
            <x-stat-card :label="__('Current plan')" :value="__($plan?->name ?? 'Free')" icon="wallet" tone="cream" :hint="$plan?->limitLabel() ?? __(':count active listings', ['count' => 3])" />
        </div>

        <div class="grid gap-5 xl:grid-cols-[1.6fr_1fr]">
            <div class="card-pad">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-ink-900">{{ __('Views over time') }}</p>
                        <p class="mt-0.5 text-xs text-ink-400">{{ __('Visitor interest in your listings, last 6 months') }}</p>
                    </div>
                    <a href="{{ route('dashboard.properties.index') }}" class="link-arrow text-xs">{{ __('Manage listings') }} <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a>
                </div>

                <div class="mt-8 flex h-44 items-end gap-2.5 sm:gap-4">
                    @foreach ($viewTrend as $point)
                        @php $height = max(6, (int) round($point['value'] / $maxViews * 100)); @endphp
                        <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2">
                            <span class="text-[10px] font-semibold text-ink-400 opacity-0 transition group-hover:opacity-100">{{ number_format($point['value']) }}</span>
                            <div class="w-full rounded-t-xl bg-ink-900/90 transition group-hover:bg-gold-500" style="height: {{ $height }}%"></div>
                            <span class="text-[10px] font-medium uppercase tracking-[0.1em] text-ink-400">{{ $point['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="space-y-5">
                <div class="relative overflow-hidden rounded-3xl bg-ink-950 p-6 text-white">
                    <div class="pointer-events-none absolute -right-10 -top-10 h-40 w-40 rounded-full bg-gold-400/20 blur-2xl"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold-300">{{ __('Subscription') }}</p>
                            <x-icon name="wallet" class="h-4.5 w-4.5 text-white/30" />
                        </div>
                        <p class="mt-3 font-display text-2xl font-semibold">{{ __(':plan plan', ['plan' => __($plan?->name ?? 'Free')]) }}</p>
                        <p class="mt-1 text-xs text-white/45">
                            @if ($subscription)
                                {{ __('Active until :date', ['date' => $subscription->ends_at?->translatedFormat('M j, Y')]) }}
                            @else
                                {{ __(':limit included', ['limit' => $plan?->limitLabel() ?? __(':count active listings', ['count' => 3])]) }}
                            @endif
                        </p>

                        @php
                            $limit = $plan?->max_properties;
                            $usage = $limit ? min(100, (int) round($stats['properties'] / max($limit, 1) * 100)) : 34;
                        @endphp
                        <div class="mt-5">
                            <div class="flex items-center justify-between text-[10px] text-white/40">
                                <span>{{ __('Listing usage') }}</span>
                                <span>{{ $stats['properties'] }} / {{ $limit ?? '∞' }}</span>
                            </div>
                            <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-white/10">
                                <div class="h-full rounded-full bg-gold-400" style="width: {{ $usage }}%"></div>
                            </div>
                        </div>

                        <a href="{{ route('dashboard.subscription.index') }}" class="btn-gold btn-sm mt-5 w-full">{{ __('Manage subscription') }}</a>
                    </div>
                </div>

                <div class="card-pad">
                    <p class="text-sm font-semibold text-ink-900">{{ __('Portfolio status') }}</p>
                    <div class="mt-4 space-y-3">
                        @forelse ($statusBreakdown as $row)
                            <div class="flex items-center justify-between gap-3">
                                <x-badge :class="$row['status']->badgeClass()">{{ $row['status']->label() }}</x-badge>
                                <div class="flex flex-1 items-center gap-3">
                                    <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-cream-200">
                                        <div class="h-full rounded-full bg-ink-800" style="width: {{ max(4, (int) round($row['count'] / max($stats['properties'], 1) * 100)) }}%"></div>
                                    </div>
                                    <span class="w-6 text-right text-xs font-semibold text-ink-700">{{ $row['count'] }}</span>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-ink-400">{{ __('Add your first property to see the breakdown.') }}</p>
                        @endforelse
                    </div>

                    @if ($agency)
                        <div class="mt-5 border-t border-cream-200 pt-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2.5">
                                    <img src="{{ $agency->logoUrl() }}" alt="{{ $agency->name }}" class="h-8 w-8 rounded-full object-cover">
                                    <div>
                                        <p class="text-xs font-semibold text-ink-900">{{ $agency->name }}</p>
                                        <p class="text-[10px] text-ink-400">{{ $agency->is_verified ? __('Verified agency') : __('Pending verification') }}</p>
                                    </div>
                                </div>
                                <a href="{{ route('dashboard.agency.edit') }}" class="icon-btn h-8 w-8"><x-icon name="edit" class="h-3.5 w-3.5" /></a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid gap-5 lg:grid-cols-2">
            <div class="card-pad">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-ink-900">{{ __('Top performing listings') }}</p>
                    <a href="{{ route('dashboard.properties.index') }}" class="text-xs font-semibold text-ink-400 transition hover:text-ink-900">{{ __('See all') }}</a>
                </div>

                <div class="mt-4 space-y-3">
                    @forelse ($topProperties as $property)
                        <div class="flex items-center gap-3">
                            <img src="{{ $property->coverUrl() }}" alt="{{ $property->title }}" class="h-12 w-16 shrink-0 rounded-xl object-cover">
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('properties.show', $property) }}" class="block truncate text-sm font-semibold text-ink-900 transition hover:text-gold-600">{{ $property->title }}</a>
                                <p class="mt-0.5 truncate text-[11px] text-ink-400">{{ $property->locationLabel() }}</p>
                            </div>
                            <div class="text-end">
                                <p class="text-sm font-semibold text-ink-900">{{ short_number($property->views_count) }}</p>
                                <p class="text-[10px] text-ink-400">{{ __('views') }}</p>
                            </div>
                            <x-badge :class="$property->status->badgeClass()">{{ $property->status->label() }}</x-badge>
                        </div>
                    @empty
                        <x-empty-state icon="building" title="{{ __('No listings yet') }}" message="{{ __('Publish your first property to start tracking performance.') }}" :action="route('dashboard.properties.create')" :action-label="__('Add property')" class="!py-8" />
                    @endforelse
                </div>
            </div>

            <div class="card-pad">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-ink-900">{{ __('Latest inquiries') }}</p>
                    <a href="{{ route('dashboard.inquiries.index') }}" class="text-xs font-semibold text-ink-400 transition hover:text-ink-900">{{ __('Inbox') }}</a>
                </div>

                <div class="mt-4 space-y-3">
                    @forelse ($recentInquiries as $inquiry)
                        <div class="rounded-2xl border border-cream-200 p-3.5">
                            <div class="flex items-center justify-between gap-2">
                                <p class="truncate text-sm font-semibold text-ink-900">{{ $inquiry->name }}</p>
                                <x-badge :class="$inquiry->status->badgeClass()">{{ $inquiry->status->label() }}</x-badge>
                            </div>
                            <p class="mt-1 line-clamp-1 text-xs text-ink-500">{{ $inquiry->message }}</p>
                            <p class="mt-1.5 truncate text-[10px] text-ink-400">{{ $inquiry->property?->title }} · {{ $inquiry->created_at->diffForHumans() }}</p>
                        </div>
                    @empty
                        <p class="py-6 text-center text-xs text-ink-400">{{ __('No inquiries yet. New messages will appear here.') }}</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-layouts.dashboard>
