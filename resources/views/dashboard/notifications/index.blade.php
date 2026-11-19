<x-layouts.dashboard :title="__('Notifications')">
    <div class="mx-auto max-w-3xl space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-display text-2xl font-semibold tracking-tight text-ink-900">{{ __('Notifications') }}</h2>
                <p class="mt-1 text-sm text-ink-500">{{ __('New inquiries, messages and subscription updates.') }}</p>
            </div>

            @if ($notifications->contains(fn ($notification) => $notification->read_at === null))
                <form method="POST" action="{{ route('dashboard.notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="btn-light btn-sm"><x-icon name="check" class="h-3.5 w-3.5" /> {{ __('Mark all as read') }}</button>
                </form>
            @endif
        </div>

        @if ($notifications->isEmpty())
            <x-empty-state icon="bell" title="{{ __('No notifications yet') }}" message="{{ __('You will be notified here when a buyer sends an inquiry or a new message arrives.') }}" :action="route('dashboard.index')" :action-label="__('Back to dashboard')" />
        @else
            <div class="card divide-y divide-cream-200 overflow-hidden">
                @foreach ($notifications as $notification)
                    @php $unread = $notification->read_at === null; @endphp
                    <form method="POST" action="{{ route('dashboard.notifications.read', $notification->id) }}">
                        @csrf
                        <button type="submit" class="flex w-full items-start gap-3.5 px-5 py-4 text-start transition hover:bg-cream-50 {{ $unread ? 'bg-gold-100/30' : '' }}">
                            <span class="mt-0.5 grid h-10 w-10 shrink-0 place-items-center rounded-full {{ $unread ? 'bg-gold-200/80 text-gold-700' : 'bg-cream-100 text-ink-400' }}">
                                <x-icon :name="$notification->data['icon'] ?? 'bell'" class="h-4.5 w-4.5" />
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="flex items-center justify-between gap-3">
                                    <span class="truncate text-sm {{ $unread ? 'font-bold text-ink-900' : 'font-semibold text-ink-700' }}">{{ $notification->data['title'] ?? __('Notification') }}</span>
                                    <span class="shrink-0 text-[10px] text-ink-400">{{ $notification->created_at->diffForHumans() }}</span>
                                </span>
                                <span class="mt-0.5 block text-xs leading-5 text-ink-500">{{ $notification->data['body'] ?? '' }}</span>
                            </span>
                            @if ($unread)
                                <span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-gold-500"></span>
                            @endif
                        </button>
                    </form>
                @endforeach
            </div>

            <div>{{ $notifications->links() }}</div>
        @endif
    </div>
</x-layouts.dashboard>
