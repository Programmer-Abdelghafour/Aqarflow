<x-layouts.dashboard :title="__('Subscriptions')">
    <div class="space-y-5">
        <div>
            <h2 class="font-display text-2xl font-semibold tracking-tight text-ink-900">{{ __('Subscriptions') }}</h2>
            <p class="mt-1 text-sm text-ink-500">{{ __('All SaaS subscriptions and simulated payments.') }}</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-stat-card :label="__('Active')" :value="number_format($stats['active'])" icon="key" tone="green" />
            <x-stat-card :label="__('Expired')" :value="number_format($stats['expired'])" icon="clock" />
            <x-stat-card :label="__('Canceled')" :value="number_format($stats['canceled'])" icon="x" tone="navy" />
            <x-stat-card :label="__('Total revenue')" :value="money($stats['revenue'])" icon="wallet" tone="cream" />
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.subscriptions.index') }}" class="chip {{ ! query_string(request(), 'status') ? 'chip-active' : '' }}">{{ __('All') }}</a>
            @foreach (['active' => 'Active', 'expired' => 'Expired', 'canceled' => 'Canceled'] as $value => $label)
                <a href="{{ route('admin.subscriptions.index', ['status' => $value]) }}" class="chip {{ query_string(request(), 'status') === $value ? 'chip-active' : '' }}">{{ __($label) }}</a>
            @endforeach
        </div>

        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-cream-200 bg-cream-50">
                        <tr>
                            <th class="table-head px-5 py-3.5">{{ __('Subscriber') }}</th>
                            <th class="table-head px-5 py-3.5">{{ __('Plan') }}</th>
                            <th class="table-head px-5 py-3.5">{{ __('Cycle') }}</th>
                            <th class="table-head px-5 py-3.5">{{ __('Price') }}</th>
                            <th class="table-head px-5 py-3.5">{{ __('Period') }}</th>
                            <th class="table-head px-5 py-3.5">{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-cream-200">
                        @forelse ($subscriptions as $subscription)
                            <tr class="transition hover:bg-cream-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-2.5">
                                        <img src="{{ $subscription->user?->avatarUrl() }}" alt="" class="h-8 w-8 rounded-full object-cover">
                                        <div class="min-w-0">
                                            <p class="truncate text-xs font-semibold text-ink-900">{{ $subscription->user?->name ?? __('Deleted user') }}</p>
                                            <p class="truncate text-[10px] text-ink-400">{{ $subscription->user?->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-xs font-semibold text-ink-800">{{ $subscription->plan?->name }}</td>
                                <td class="px-5 py-3.5 text-xs capitalize text-ink-500">{{ $subscription->billing_cycle->label() }}</td>
                                <td class="px-5 py-3.5 text-xs font-semibold text-ink-900">{{ money($subscription->price) }}</td>
                                <td class="px-5 py-3.5 text-[11px] text-ink-500">
                                    {{ $subscription->starts_at?->translatedFormat('M j, Y') }} → {{ $subscription->ends_at?->translatedFormat('M j, Y') ?? '—' }}
                                </td>
                                <td class="px-5 py-3.5"><x-badge :class="$subscription->status->badgeClass()">{{ $subscription->status->label() }}</x-badge></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-sm text-ink-400">{{ __('No subscriptions in this view.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $subscriptions->links() }}</div>
    </div>
</x-layouts.dashboard>
