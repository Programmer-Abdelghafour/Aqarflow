<x-layouts.dashboard :title="__('Conversation')">
    <div class="mx-auto max-w-3xl space-y-4">
        <a href="{{ route('dashboard.conversations.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-ink-400 transition hover:text-ink-900">
            <x-icon name="arrow-left" class="h-3.5 w-3.5 rtl:rotate-180" /> {{ __('All messages') }}
        </a>

        <div class="card">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-cream-200 px-5 py-4">
                <div class="flex items-center gap-3">
                    <img src="{{ $other->avatarUrl() }}" alt="{{ $other->name }}" class="h-11 w-11 rounded-full object-cover">
                    <div>
                        <p class="text-sm font-semibold text-ink-900">{{ $other->name }}</p>
                        <p class="text-[11px] text-ink-400">{{ __(':role · usually replies quickly', ['role' => $other->role->label()]) }}</p>
                    </div>
                </div>

                @if ($conversation->property)
                    <a href="{{ route('properties.show', $conversation->property) }}" class="flex items-center gap-2.5 rounded-2xl border border-cream-200 p-1.5 pe-3 transition hover:border-gold-300">
                        <img src="{{ $conversation->property->coverUrl() }}" alt="{{ $conversation->property->title }}" class="h-9 w-12 rounded-lg object-cover">
                        <div class="max-w-[180px]">
                            <p class="truncate text-xs font-semibold text-ink-900">{{ $conversation->property->title }}</p>
                            <p class="text-[10px] text-ink-400">{{ money($conversation->property->price) }}</p>
                        </div>
                    </a>
                @endif
            </div>

            <div class="h-[52vh] min-h-72 space-y-3 overflow-y-auto bg-cream-50/60 px-5 py-5">
                @foreach ($messages as $message)
                    @php $mine = $message->sender_id === auth()->id(); @endphp
                    <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[78%]">
                            <div class="rounded-2xl px-4 py-2.5 text-sm leading-6 {{ $mine ? 'rounded-ee-md bg-ink-900 text-white' : 'rounded-es-md border border-cream-200 bg-white text-ink-700' }}">
                                {{ $message->body }}
                            </div>
                            <p class="mt-1 text-[10px] text-ink-400 {{ $mine ? 'text-end' : '' }}">
                                {{ $message->sender->name ?? __('User') }} · {{ $message->created_at->format('M j, H:i') }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            <form method="POST" action="{{ route('dashboard.conversations.store', $conversation) }}" class="flex items-end gap-2.5 border-t border-cream-200 px-4 py-3.5">
                @csrf
                <textarea name="body" rows="1" required class="input min-h-11 flex-1 resize-none" placeholder="{{ __('Write a message…') }}"></textarea>
                <button type="submit" class="btn-gold h-11 w-11 shrink-0 !px-0" aria-label="{{ __('Send message') }}"><x-icon name="send" class="h-4.5 w-4.5" /></button>
            </form>
            @error('body') <p class="px-5 pb-3 text-xs text-danger-500">{{ $message }}</p> @enderror
        </div>
    </div>
</x-layouts.dashboard>
