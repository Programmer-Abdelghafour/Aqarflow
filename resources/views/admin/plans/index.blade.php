<x-layouts.dashboard :title="__('Subscription plans')">
    <div class="space-y-5">
        <div>
            <h2 class="font-display text-2xl font-semibold tracking-tight text-ink-900">{{ __('Plans') }}</h2>
            <p class="mt-1 text-sm text-ink-500">{{ __('Edit pricing, listing limits and features sold to owners and agencies.') }}</p>
        </div>

        <div class="grid gap-5 lg:grid-cols-3">
            @foreach ($plans as $plan)
                <form method="POST" action="{{ route('admin.plans.update', $plan) }}" class="card-pad space-y-4">
                    @csrf
                    @method('PATCH')

                    <div class="flex items-center justify-between">
                        <span class="badge-slate">{{ __(':count subscriptions', ['count' => $plan->subscriptions_count]) }}</span>
                        @if ($plan->is_featured)
                            <span class="badge-gold">{{ __('Featured') }}</span>
                        @endif
                    </div>

                    <div>
                        <label for="name-{{ $plan->id }}" class="label">{{ __('Plan name') }}</label>
                        <input id="name-{{ $plan->id }}" name="name" type="text" value="{{ old('name', $plan->name) }}" required class="input">
                    </div>

                    <div>
                        <label for="description-{{ $plan->id }}" class="label">{{ __('Description') }}</label>
                        <textarea id="description-{{ $plan->id }}" name="description" rows="2" class="textarea text-xs">{{ old('description', $plan->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="monthly-{{ $plan->id }}" class="label">{{ __('Monthly (DH)') }}</label>
                            <input id="monthly-{{ $plan->id }}" name="price_monthly" type="number" min="0" step="1" value="{{ (int) $plan->price_monthly }}" required class="input">
                        </div>
                        <div>
                            <label for="yearly-{{ $plan->id }}" class="label">{{ __('Yearly (DH)') }}</label>
                            <input id="yearly-{{ $plan->id }}" name="price_yearly" type="number" min="0" step="1" value="{{ (int) $plan->price_yearly }}" required class="input">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="max-{{ $plan->id }}" class="label">{{ __('Max listings') }}</label>
                            <input id="max-{{ $plan->id }}" name="max_properties" type="number" min="0" value="{{ $plan->max_properties }}" placeholder="{{ __('Unlimited') }}" class="input">
                        </div>
                        <div>
                            <label for="sort-{{ $plan->id }}" class="label">{{ __('Sort order') }}</label>
                            <input id="sort-{{ $plan->id }}" name="sort_order" type="number" min="0" value="{{ $plan->sort_order }}" class="input">
                        </div>
                    </div>

                    <div>
                        <label for="features-{{ $plan->id }}" class="label">{{ __('Features (one per line)') }}</label>
                        <textarea id="features-{{ $plan->id }}" name="features" rows="5" class="textarea text-xs">{{ implode("\n", $plan->features ?? []) }}</textarea>
                    </div>

                    <label class="flex items-center gap-2.5 text-xs font-medium text-ink-600">
                        <input type="checkbox" name="is_featured" value="1" class="h-4 w-4 rounded border-cream-300 text-gold-500 focus:ring-gold-400" @checked($plan->is_featured)>
                        {{ __('Highlight as most popular') }}
                    </label>

                    <button type="submit" class="btn-gold w-full">{{ __('Save plan') }}</button>
                </form>
            @endforeach
        </div>
    </div>
</x-layouts.dashboard>
