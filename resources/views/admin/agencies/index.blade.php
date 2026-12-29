<x-layouts.dashboard :title="__('Agencies')">
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-display text-2xl font-semibold tracking-tight text-ink-900">{{ __('Agencies') }}</h2>
                <p class="mt-1 text-sm text-ink-500">{{ __('Verify professional accounts to build buyer trust.') }}</p>
            </div>

            <form method="GET" action="{{ route('admin.agencies.index') }}" class="flex items-center gap-2">
                <label class="relative flex items-center">
                    <x-icon name="search" class="pointer-events-none absolute start-3.5 h-4 w-4 text-ink-400" />
                    <input type="search" name="q" value="{{ query_string(request(), 'q') }}" placeholder="{{ __('Search agencies') }}" class="input w-56 border-cream-200 py-2 ps-10 text-xs">
                </label>
                <button type="submit" class="btn-light btn-sm">{{ __('Search') }}</button>
            </form>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($agencies as $agency)
                <div class="card-pad">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex min-w-0 items-center gap-3">
                            <img src="{{ $agency->logoUrl() }}" alt="{{ $agency->name }}" class="h-12 w-12 rounded-2xl object-cover">
                            <div class="min-w-0">
                                <a href="{{ route('agencies.show', $agency) }}" class="block truncate text-sm font-semibold text-ink-900 transition hover:text-gold-600">{{ $agency->name }}</a>
                                <p class="text-[11px] text-ink-400">{{ $agency->city?->name ?? __('Morocco') }} · {{ __(':count listings', ['count' => $agency->properties_count]) }}</p>
                            </div>
                        </div>
                        @if ($agency->is_verified)
                            <span class="badge-green shrink-0"><x-icon name="verified" class="h-3 w-3" /> {{ __('Verified') }}</span>
                        @else
                            <span class="badge-slate shrink-0">{{ __('Pending') }}</span>
                        @endif
                    </div>

                    <div class="mt-4 flex items-center justify-between gap-3 border-t border-cream-200 pt-4 text-xs">
                        <div class="min-w-0">
                            <p class="truncate font-medium text-ink-700">{{ $agency->owner?->name ?? __('No owner') }}</p>
                            <p class="truncate text-[10px] text-ink-400">{{ $agency->owner?->email }}</p>
                        </div>

                        <form method="POST" action="{{ route('admin.agencies.verify', $agency) }}">
                            @csrf
                            <button type="submit" class="btn-sm {{ $agency->is_verified ? 'btn-light' : 'btn-gold' }}">
                                {{ $agency->is_verified ? __('Revoke') : __('Verify') }}
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div>{{ $agencies->links() }}</div>
    </div>
</x-layouts.dashboard>
