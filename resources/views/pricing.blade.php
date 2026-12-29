@php
    $user = auth()->user();
    $currentPlanId = $currentSubscription?->plan_id;
@endphp

<x-layouts.public :title="__('Plans & pricing')" :description="__('Simple subscription plans for owners and agencies listing properties on Aqarflow.')">
    <section class="border-b border-cream-200 bg-cream-100/60">
        <div class="container-app py-14 text-center">
            <p class="section-kicker">{{ __('Subscriptions') }}</p>
            <h1 class="mx-auto mt-3 max-w-2xl font-display text-4xl font-semibold tracking-tight text-ink-900 sm:text-5xl">{{ __('Plans that grow with your portfolio') }}</h1>
            <p class="mx-auto mt-4 max-w-xl text-sm leading-6 text-ink-500">
                {{ __('Whether you list a single family home or run a full agency, choose a plan that matches your ambitions. Change or cancel anytime.') }}
            </p>
        </div>
    </section>

    <div class="container-app py-14">
        <div class="grid gap-5 lg:grid-cols-3">
            @foreach ($plans as $plan)
                @php
                    $isCurrent = $currentPlanId === $plan->id && $currentSubscription?->plan_id === $plan->id;
                    $ctaHref = $isCurrent || ($user && $user->canPublish())
                        ? route('dashboard.subscription.index')
                        : route('register', ['role' => 'owner']);
                @endphp

                <div class="relative flex flex-col rounded-[32px] border {{ $plan->is_featured ? 'border-ink-900 bg-ink-950 text-white shadow-soft lg:-mt-4 lg:mb-4' : 'border-cream-200 bg-white' }} p-7 sm:p-8">
                    @if ($plan->is_featured)
                        <span class="absolute -top-3.5 start-8 rounded-full bg-gold-400 px-3.5 py-1 text-[10px] font-bold uppercase tracking-[0.14em] text-ink-900">{{ __('Most popular') }}</span>
                    @endif

                    <div class="flex items-center justify-between">
                        <p class="{{ $plan->is_featured ? 'text-gold-300' : 'text-gold-600' }} text-[11px] font-semibold uppercase tracking-[0.2em]">{{ __($plan->name) }}</p>
                        @if ($isCurrent)
                            <span class="rounded-full bg-success-100 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.1em] text-success-700">{{ __('Current plan') }}</span>
                        @endif
                    </div>

                    <p class="mt-4 font-display text-5xl font-semibold tracking-tight">{{ $plan->isFree() ? __('Free') : money($plan->price_monthly) }}</p>
                    <p class="mt-1.5 text-xs {{ $plan->is_featured ? 'text-white/45' : 'text-ink-400' }}">
                        @if ($plan->isFree())
                            {{ __('forever') }}
                        @else
                            {{ __('per month · or :price per year', ['price' => money($plan->price_yearly)]) }}
                        @endif
                    </p>

                    <p class="mt-4 text-sm {{ $plan->is_featured ? 'text-white/60' : 'text-ink-500' }}">{{ __($plan->description) }}</p>

                    <div class="mt-5 inline-flex w-fit items-center gap-2 rounded-full {{ $plan->is_featured ? 'bg-white/10 text-white' : 'bg-cream-100 text-ink-700' }} px-3.5 py-1.5 text-xs font-semibold">
                        <x-icon name="building" class="h-3.5 w-3.5 {{ $plan->is_featured ? 'text-gold-300' : 'text-gold-600' }}" />
                        {{ $plan->limitLabel() }}
                    </div>

                    <ul class="mt-6 flex-1 space-y-3 text-sm">
                        @foreach ($plan->features ?? [] as $feature)
                            <li class="flex items-start gap-2.5 {{ $plan->is_featured ? 'text-white/70' : 'text-ink-600' }}">
                                <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 {{ $plan->is_featured ? 'text-gold-400' : 'text-success-500' }}" />
                                {{ __($feature) }}
                            </li>
                        @endforeach
                    </ul>

                    <a href="{{ $ctaHref }}" class="mt-8 {{ $plan->is_featured ? 'btn-gold' : 'btn-primary' }} w-full">
                        {{ $isCurrent ? __('Manage subscription') : ($user && $user->canPublish() ? __('Switch to :plan', ['plan' => __($plan->name)]) : __('Start with :plan', ['plan' => __($plan->name)])) }}
                    </a>
                </div>
            @endforeach
        </div>

        <div class="mt-16 grid gap-4 sm:grid-cols-3">
            @foreach ([
                ['icon' => 'shield', 'title' => __('No hidden fees'), 'text' => __('Prices are in Moroccan dirhams. VAT handled at checkout.')],
                ['icon' => 'clock', 'title' => __('Cancel anytime'), 'text' => __('Keep access until the end of your billing period when you cancel.')],
                ['icon' => 'trend-up', 'title' => __('Grow without friction'), 'text' => __('Upgrade in one click as your portfolio expands across Morocco.')],
            ] as $item)
                <div class="rounded-3xl border border-cream-200 bg-white p-5">
                    <span class="grid h-10 w-10 place-items-center rounded-2xl bg-gold-200/70 text-gold-700"><x-icon :name="$item['icon']" class="h-5 w-5" /></span>
                    <p class="mt-4 text-sm font-semibold text-ink-900">{{ $item['title'] }}</p>
                    <p class="mt-1.5 text-xs leading-5 text-ink-500">{{ $item['text'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-14 rounded-[32px] border border-gold-300/60 bg-gradient-to-r from-gold-100 via-cream-100 to-gold-100 dark:border-gold-400/30 dark:from-ink-800 dark:via-ink-900 dark:to-ink-800 px-8 py-10 text-center">
            <h2 class="font-display text-2xl font-semibold text-ink-900 sm:text-3xl">{{ __('Not sure which plan fits?') }}</h2>
            <p class="mx-auto mt-2 max-w-lg text-sm text-ink-500">{{ __('Start on the Free plan — you can upgrade the moment your portfolio needs more room.') }}</p>
            <a href="{{ $user ? route('dashboard.subscription.index') : route('register', ['role' => 'owner']) }}" class="btn-primary mt-5">{{ __('Create your seller account') }}</a>
        </div>
    </div>
</x-layouts.public>
