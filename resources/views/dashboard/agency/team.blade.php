@php
    $canManage = $agency->user_id === auth()->id();
@endphp

<x-layouts.dashboard :title="__('Agency team')">
    <div class="mx-auto max-w-3xl space-y-5">
        <div>
            <h2 class="font-display text-2xl font-semibold tracking-tight text-ink-900">{{ __('Team') }}</h2>
            <p class="mt-1 text-sm text-ink-500">{{ __('Agents added here can publish listings and manage inquiries under your agency.') }}</p>
        </div>

        <div class="card overflow-hidden">
            <div class="border-b border-cream-200 px-5 py-4">
                <p class="text-sm font-semibold text-ink-900">{{ __('Members · :count', ['count' => $members->count() + 1]) }}</p>
            </div>

            <div class="flex items-center gap-3 px-5 py-4">
                <img src="{{ $agency->owner->avatarUrl() }}" alt="{{ $agency->owner->name }}" class="h-11 w-11 rounded-full object-cover">
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-ink-900">{{ $agency->owner->name }}</p>
                    <p class="text-[11px] text-ink-400">{{ $agency->owner->email }}</p>
                </div>
                <span class="badge-navy">{{ __('Owner') }}</span>
            </div>

            @foreach ($members as $member)
                <div class="flex items-center gap-3 border-t border-cream-200 px-5 py-4">
                    <img src="{{ $member->avatarUrl() }}" alt="{{ $member->name }}" class="h-11 w-11 rounded-full object-cover">
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-ink-900">{{ $member->name }}</p>
                        <p class="text-[11px] text-ink-400">{{ $member->email }}</p>
                    </div>
                    <span class="badge-slate">{{ $member->pivot->position ?? __('Agent') }}</span>

                    @if ($canManage)
                        <form method="POST" action="{{ route('dashboard.agency.team.destroy', $member) }}" data-confirm="{{ __('Remove :name from the team?', ['name' => $member->name]) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="icon-btn h-8 w-8 hover:!border-danger-100 hover:!bg-danger-100 hover:!text-danger-700" aria-label="{{ __('Remove member') }}">
                                <x-icon name="trash" class="h-3.5 w-3.5" />
                            </button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>

        @if ($canManage)
            <form method="POST" action="{{ route('dashboard.agency.team.store') }}" class="card-pad space-y-4">
                @csrf
                <div>
                    <h3 class="text-sm font-semibold text-ink-900">{{ __('Invite an agent') }}</h3>
                    <p class="mt-0.5 text-xs text-ink-400">{{ __('Enter the email of an existing Aqarflow account to add them to your team.') }}</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-[1.4fr_1fr_auto]">
                    <div>
                        <label for="email" class="label">{{ __('Agent email') }}</label>
                        <input id="email" name="email" type="email" required class="input" placeholder="agent@example.com">
                        @error('email') <p class="mt-1.5 text-xs text-danger-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="position" class="label">{{ __('Position') }}</label>
                        <input id="position" name="position" type="text" class="input" placeholder="{{ __('Senior agent') }}">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="btn-primary w-full sm:w-auto"><x-icon name="plus" class="h-4 w-4" /> {{ __('Add') }}</button>
                    </div>
                </div>
            </form>
        @endif

        <div class="rounded-2xl border border-cream-200 bg-cream-100/60 px-4 py-3 text-xs text-ink-500">
            <span class="font-semibold text-ink-700">{{ __('Tip:') }}</span> {{ __('team members can manage all agency listings and inquiries. Only the owner can edit the agency profile or invite new members.') }}
        </div>
    </div>
</x-layouts.dashboard>
