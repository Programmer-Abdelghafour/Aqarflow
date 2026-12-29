@php
    use App\Enums\UserRole;
@endphp

<x-layouts.dashboard :title="__('Users')">
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-display text-2xl font-semibold tracking-tight text-ink-900">{{ __('User management') }}</h2>
                <p class="mt-1 text-sm text-ink-500">{{ __(':count accounts · change roles to control dashboard access.', ['count' => $users->total()]) }}</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.users.index', request()->except('role', 'page')) }}" class="chip {{ ! query_string(request(), 'role') ? 'chip-active' : '' }}">{{ __('All (:count)', ['count' => $roleCounts->sum()]) }}</a>
                @foreach ($roles as $role)
                    <a href="{{ route('admin.users.index', array_merge(request()->except('page'), ['role' => $role->value])) }}" class="chip {{ query_string(request(), 'role') === $role->value ? 'chip-active' : '' }}">
                        {{ $role->label() }} ({{ $roleCounts[$role->value] ?? 0 }})
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.users.index') }}" class="flex items-center gap-2">
                @if (query_string(request(), 'role'))
                    <input type="hidden" name="role" value="{{ query_string(request(), 'role') }}">
                @endif
                <label class="relative flex items-center">
                    <x-icon name="search" class="pointer-events-none absolute start-3.5 h-4 w-4 text-ink-400" />
                    <input type="search" name="q" value="{{ query_string(request(), 'q') }}" placeholder="{{ __('Search name or email') }}" class="input w-60 border-cream-200 py-2 ps-10 text-xs">
                </label>
                <button type="submit" class="btn-light btn-sm">{{ __('Search') }}</button>
            </form>
        </div>

        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-cream-200 bg-cream-50">
                        <tr>
                            <th class="table-head px-5 py-3.5">{{ __('User') }}</th>
                            <th class="table-head px-5 py-3.5">{{ __('Listings') }}</th>
                            <th class="table-head px-5 py-3.5">{{ __('Joined') }}</th>
                            <th class="table-head px-5 py-3.5">{{ __('Role') }}</th>
                            <th class="table-head px-5 py-3.5 text-end">{{ __('Update') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-cream-200">
                        @foreach ($users as $user)
                            <tr class="transition hover:bg-cream-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="h-9 w-9 rounded-full object-cover">
                                        <div class="min-w-0">
                                            <p class="truncate font-semibold text-ink-900">{{ $user->name }}</p>
                                            <p class="truncate text-[11px] text-ink-400">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-xs font-semibold text-ink-700">{{ $user->properties_count }}</td>
                                <td class="px-5 py-3.5 text-xs text-ink-500">{{ $user->created_at->translatedFormat('M j, Y') }}</td>
                                <td class="px-5 py-3.5"><x-badge :class="$user->role->badgeClass()">{{ $user->role->label() }}</x-badge></td>
                                <td class="px-5 py-3.5">
                                    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="flex items-center justify-end gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" class="select w-auto border-cream-200 py-1.5 ps-3 pe-8 text-xs" @disabled($user->id === auth()->id() && $user->isAdmin())>
                                            @foreach (UserRole::cases() as $role)
                                                <option value="{{ $role->value }}" @selected($user->role === $role)>{{ $role->label() }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn-primary btn-sm" @disabled($user->id === auth()->id() && $user->isAdmin())>{{ __('Save') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $users->links() }}</div>
    </div>
</x-layouts.dashboard>
