<x-layouts.dashboard :title="__('Messages')">
    <div class="space-y-5">
        <div>
            <h2 class="font-display text-2xl font-semibold tracking-tight text-ink-900">{{ __('Messages') }}</h2>
            <p class="mt-1 text-sm text-ink-500">{{ __('Private conversations between buyers, owners and agencies.') }}</p>
        </div>

        @if ($conversations->isEmpty())
            <x-empty-state icon="message" title="{{ __('No conversations yet') }}" message="{{ __('Start a conversation from any property page — messages appear here in real time.') }}" :action="route('properties.index')" :action-label="__('Find a property')" />
        @else
            <div class="card divide-y divide-cream-200 overflow-hidden">
                @foreach ($conversations as $conversation)
                    @php
                        $other = $conversation->otherParty(auth()->user());
                        $unread = $conversation->unreadCountFor(auth()->user());
                    @endphp

                    <a href="{{ route('dashboard.conversations.show', $conversation) }}" class="flex items-center gap-3.5 px-4 py-4 transition hover:bg-cream-50 sm:px-5">
                        <img src="{{ $other->avatarUrl() }}" alt="{{ $other->name }}" class="h-11 w-11 shrink-0 rounded-full object-cover">

                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-3">
                                <p class="truncate text-sm font-semibold text-ink-900">{{ $other->name }}</p>
                                <span class="shrink-0 text-[11px] text-ink-400">{{ $conversation->last_message_at?->diffForHumans() ?? $conversation->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="mt-0.5 truncate text-xs text-ink-400">{{ $conversation->property?->title ?? __('General conversation') }}</p>
                            <p class="mt-1 truncate text-xs {{ $unread > 0 ? 'font-semibold text-ink-800' : 'text-ink-500' }}">
                                {{ $conversation->latestMessage?->body ?? __('Conversation started — say hello.') }}
                            </p>
                        </div>

                        @if ($unread > 0)
                            <span class="grid h-6 min-w-6 shrink-0 place-items-center rounded-full bg-gold-400 px-1.5 text-[10px] font-bold text-ink-900">{{ $unread }}</span>
                        @else
                            <x-icon name="chevron-right" class="h-4 w-4 shrink-0 text-ink-300 rtl:rotate-180" />
                        @endif
                    </a>
                @endforeach
            </div>

            <div>{{ $conversations->links() }}</div>
        @endif
    </div>
</x-layouts.dashboard>
