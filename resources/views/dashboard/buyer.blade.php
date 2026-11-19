<x-layouts.dashboard :title="__('Overview')">
    <div class="space-y-6">
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-stat-card :label="__('Saved properties')" :value="$stats['favorites']" icon="heart" :hint="__('Homes you are keeping an eye on')" />
            <x-stat-card :label="__('Conversations')" :value="$stats['conversations']" icon="message" tone="navy" :hint="__('Ongoing chats with sellers')" />
            <x-stat-card :label="__('Unread messages')" :value="$stats['unread_messages']" icon="mail" tone="green" :hint="__('Replies waiting in your inbox')" />
            <x-stat-card :label="__('Inquiries sent')" :value="$stats['inquiries']" icon="send" tone="cream" :hint="__('Requests for viewings and details')" />
        </div>

        <div class="grid gap-5 lg:grid-cols-[1.5fr_1fr]">
            <div class="card-pad">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-ink-900">{{ __('Continue exploring') }}</p>
                        <p class="mt-0.5 text-xs text-ink-400">{{ __('Fresh picks based on what buyers love right now') }}</p>
                    </div>
                    <a href="{{ route('properties.index') }}" class="link-arrow text-xs">{{ __('Browse all') }} <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a>
                </div>

                <div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($recommended as $property)
                        <x-property-card :property="$property" class="!rounded-2xl" />
                    @endforeach
                </div>
            </div>

            <div class="space-y-5">
                <div class="relative overflow-hidden rounded-3xl bg-ink-950 p-6 text-white">
                    <div class="pointer-events-none absolute -right-12 -top-12 h-40 w-40 rounded-full bg-gold-400/20 blur-2xl"></div>
                    <div class="relative">
                        <span class="grid h-10 w-10 place-items-center rounded-2xl bg-white/10 text-gold-300"><x-icon name="key" class="h-5 w-5" /></span>
                        <p class="mt-4 font-display text-2xl font-semibold">{{ __('Selling or renting out?') }}</p>
                        <p class="mt-1.5 text-xs leading-5 text-white/50">{{ __('Upgrade to an owner account to publish your own listings with photos, inquiries and analytics.') }}</p>
                        <a href="{{ route('register', ['role' => 'owner']) }}" class="btn-gold btn-sm mt-5">{{ __('Become a seller') }}</a>
                    </div>
                </div>

                <div class="card-pad">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold text-ink-900">{{ __('Saved properties') }}</p>
                        <a href="{{ route('dashboard.favorites.index') }}" class="text-xs font-semibold text-ink-400 transition hover:text-ink-900">{{ __('View all') }}</a>
                    </div>

                    <div class="mt-4 space-y-3">
                        @forelse ($favorites as $property)
                            <a href="{{ route('properties.show', $property) }}" class="flex items-center gap-3 rounded-2xl border border-cream-200 p-2.5 transition hover:border-gold-300 hover:bg-cream-50">
                                <img src="{{ $property->coverUrl() }}" alt="{{ $property->title }}" class="h-11 w-14 shrink-0 rounded-lg object-cover">
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-semibold text-ink-900">{{ $property->title }}</p>
                                    <p class="mt-0.5 text-[10px] text-ink-400">{{ money($property->price) }}{{ price_period($property->listing_type) }}</p>
                                </div>
                            </a>
                        @empty
                            <x-empty-state icon="heart" title="{{ __('Nothing saved yet') }}" message="{{ __('Tap the heart on a listing to keep it here.') }}" :action="route('properties.index')" :action-label="__('Start browsing')" class="!py-8" />
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.dashboard>
