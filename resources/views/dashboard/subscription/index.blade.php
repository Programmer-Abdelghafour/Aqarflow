@php
    $freePlan = $plans->firstWhere('slug', 'free');
    $currentPlan = $subscription?->plan ?? $freePlan;
    $limit = $currentPlan?->max_properties;
    $used = auth()->user()->properties()->count();
    $percent = $limit ? min(100, (int) round($used / max($limit, 1) * 100)) : 100;
@endphp

<x-layouts.dashboard :title="__('Subscription')">
    <div class="space-y-6">
        <div>
            <h2 class="font-display text-2xl font-semibold tracking-tight text-ink-900">{{ __('Subscription & billing') }}</h2>
            <p class="mt-1 text-sm text-ink-500">{{ __('Your plan controls how many listings you can publish and which agency tools you can use.') }}</p>
        </div>

        <div class="grid gap-5 lg:grid-cols-2">
            <div class="relative overflow-hidden rounded-3xl bg-ink-950 p-6 text-white">
                <div class="pointer-events-none absolute -right-12 -top-12 h-44 w-44 rounded-full bg-gold-400/20 blur-2xl"></div>
                <div class="relative">
                    <div class="flex items-center justify-between">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold-300">{{ __('Current plan') }}</p>
                        @if ($subscription)
                            <x-badge :class="$subscription->status->badgeClass()">{{ $subscription->status->label() }}</x-badge>
                        @else
                            <x-badge class="badge-slate">{{ __('Free forever') }}</x-badge>
                        @endif
                    </div>

                    <p class="mt-3 font-display text-3xl font-semibold">{{ $currentPlan?->name ?? __('Free') }}</p>

                    @if ($subscription)
                        <p class="mt-1 text-sm text-white/50">{{ money($subscription->price) }} · {{ $subscription->billing_cycle->label() }}</p>
                        <div class="mt-5 grid grid-cols-2 gap-3 text-xs">
                            <div class="rounded-2xl bg-white/5 px-4 py-3">
                                <p class="text-white/40">{{ __('Started') }}</p>
                                <p class="mt-1 font-semibold">{{ $subscription->starts_at?->translatedFormat('M j, Y') }}</p>
                            </div>
                            <div class="rounded-2xl bg-white/5 px-4 py-3">
                                <p class="text-white/40">{{ __('Renews / ends') }}</p>
                                <p class="mt-1 font-semibold">{{ $subscription->ends_at?->translatedFormat('M j, Y') ?? '—' }}</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('dashboard.subscription.cancel') }}" data-confirm="{{ __('Cancel your subscription? You keep access until the end of the period.') }}" class="mt-5">
                            @csrf
                            <button type="submit" class="btn-outline btn-sm w-full">{{ __('Cancel subscription') }}</button>
                        </form>
                    @else
                        <p class="mt-1 text-sm text-white/50">{{ __('You are on the free plan — upgrade anytime to unlock more listings.') }}</p>
                        <p class="mt-5 text-xs leading-5 text-white/40">{{ __($freePlan->description ?? '') }}</p>
                    @endif
                </div>
            </div>

            <div class="card-pad">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-ink-900">{{ __('Listing usage') }}</p>
                        <p class="mt-0.5 text-xs text-ink-400">{{ $currentPlan?->limitLabel() ?? __('Unlimited listings') }}</p>
                    </div>
                    <span class="grid h-10 w-10 place-items-center rounded-2xl bg-gold-200/70 text-gold-700"><x-icon name="building" class="h-5 w-5" /></span>
                </div>

                <div class="mt-6 flex items-end justify-between">
                    <p class="font-display text-4xl font-semibold text-ink-900">{{ $used }}</p>
                    <p class="text-xs text-ink-400">{{ __('of :limit listings used', ['limit' => $limit ?? '∞']) }}</p>
                </div>
                <div class="mt-2 h-2 overflow-hidden rounded-full bg-cream-200">
                    <div class="h-full rounded-full {{ $percent >= 100 ? 'bg-danger-500' : 'bg-ink-900' }}" style="width: {{ $percent }}%"></div>
                </div>

                @if ($limit && $used >= $limit)
                    <p class="mt-3 rounded-xl bg-danger-100 px-3 py-2 text-xs font-medium text-danger-700">{{ __('You have reached your plan limit. Upgrade to publish more properties.') }}</p>
                @endif

                <div class="mt-6 space-y-2.5 border-t border-cream-200 pt-4 text-xs text-ink-500">
                    <p class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4 text-success-500" /> {{ __('Unlimited photos on every listing') }}</p>
                    <p class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4 text-success-500" /> {{ __('Inquiry inbox and internal messaging') }}</p>
                    <p class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4 text-success-500" /> {{ __('Listing analytics and view trends') }}</p>
                </div>
            </div>
        </div>

        <div>
            <h3 class="text-sm font-semibold text-ink-900">{{ __('Change plan') }}</h3>
            <div class="mt-4 grid gap-4 lg:grid-cols-3">
                @foreach ($plans as $plan)
                    @php $isCurrent = $subscription?->plan_id === $plan->id; @endphp

                    <div class="flex flex-col rounded-3xl border {{ $plan->is_featured ? 'border-ink-900' : 'border-cream-200' }} bg-white p-6 {{ $isCurrent ? 'ring-2 ring-gold-400' : '' }}">
                        <div class="flex items-center justify-between">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.18em] {{ $plan->is_featured ? 'text-gold-600' : 'text-ink-400' }}">{{ __($plan->name) }}</p>
                            @if ($isCurrent)
                                <span class="badge-gold">{{ __('Current') }}</span>
                            @endif
                        </div>

                        <p class="mt-3 font-display text-3xl font-semibold text-ink-900">{{ $plan->isFree() ? __('Free') : money($plan->price_monthly) }}</p>
                        <p class="mt-0.5 text-xs text-ink-400">{{ $plan->isFree() ? __('forever') : __('per month · :price per year', ['price' => money($plan->price_yearly)]) }}</p>
                        <p class="mt-3 text-xs leading-5 text-ink-500">{{ __($plan->description) }}</p>

                        <div class="mt-4 flex-1 space-y-2 text-xs text-ink-600">
                            @foreach (array_slice($plan->features ?? [], 0, 4) as $feature)
                                <p class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-success-500" /> {{ __($feature) }}</p>
                            @endforeach
                        </div>

                        @if ($plan->isFree())
                            <p class="mt-5 rounded-xl bg-cream-100 px-3 py-2 text-center text-[11px] font-medium text-ink-500">{{ __('Applied automatically without a paid plan') }}</p>
                        @else
                            <div class="mt-5 grid grid-cols-2 gap-2">
                                <form method="POST" action="{{ route('dashboard.subscription.subscribe') }}">
                                    @csrf
                                    <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                    <input type="hidden" name="billing_cycle" value="monthly">
                                    <button type="submit" class="btn-primary btn-sm w-full" @disabled($isCurrent)>{{ __('Monthly') }}</button>
                                </form>
                                <form method="POST" action="{{ route('dashboard.subscription.subscribe') }}">
                                    @csrf
                                    <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                    <input type="hidden" name="billing_cycle" value="yearly">
                                    <button type="submit" class="btn-gold btn-sm w-full" @disabled($isCurrent)>{{ __('Yearly') }}</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="flex items-center justify-between border-b border-cream-200 px-5 py-4">
                <div>
                    <p class="text-sm font-semibold text-ink-900">{{ __('Payment history') }}</p>
                    <p class="mt-0.5 text-xs text-ink-400">{{ __('Simulated card payments for this demo environment.') }}</p>
                </div>
                <span class="badge-slate">{{ __(':count payments', ['count' => $history->count()]) }}</span>
            </div>

            @if ($history->isEmpty())
                <p class="px-5 py-10 text-center text-sm text-ink-400">{{ __('No payments yet — upgrade to a paid plan to see invoices here.') }}</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-cream-50">
                            <tr>
                                <th class="table-head px-5 py-3">{{ __('Reference') }}</th>
                                <th class="table-head px-5 py-3">{{ __('Plan') }}</th>
                                <th class="table-head px-5 py-3">{{ __('Amount') }}</th>
                                <th class="table-head px-5 py-3">{{ __('Method') }}</th>
                                <th class="table-head px-5 py-3">{{ __('Date') }}</th>
                                <th class="table-head px-5 py-3">{{ __('Status') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-cream-200">
                            @foreach ($history as $payment)
                                <tr>
                                    <td class="px-5 py-3.5 font-mono text-xs text-ink-600">{{ $payment->reference }}</td>
                                    <td class="px-5 py-3.5 text-ink-800">{{ $payment->subscription?->plan?->name ?? '—' }}</td>
                                    <td class="px-5 py-3.5 font-semibold text-ink-900">{{ money($payment->amount) }}</td>
                                    <td class="px-5 py-3.5 text-xs uppercase tracking-[0.08em] text-ink-500">{{ $payment->method }}</td>
                                    <td class="px-5 py-3.5 text-xs text-ink-500">{{ $payment->paid_at?->translatedFormat('M j, Y') ?? $payment->created_at->translatedFormat('M j, Y') }}</td>
                                    <td class="px-5 py-3.5"><x-badge class="badge-green">{{ __('Paid') }}</x-badge></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-layouts.dashboard>
