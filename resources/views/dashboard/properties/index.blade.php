@php
    use App\Enums\PropertyStatus;
@endphp

<x-layouts.dashboard :title="__('My properties')">
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-display text-2xl font-semibold tracking-tight text-ink-900">{{ __('Your listings') }}</h2>
                <p class="mt-1 text-sm text-ink-500">{{ __(':count properties · manage status, photos and pricing', ['count' => $properties->total()]) }}</p>
            </div>
            <a href="{{ route('dashboard.properties.create') }}" class="btn-gold"><x-icon name="plus" class="h-4 w-4" /> {{ __('Add property') }}</a>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex gap-2 overflow-x-auto pb-1 no-scrollbar">
                <a href="{{ route('dashboard.properties.index', request()->except('status', 'page')) }}" class="chip shrink-0 {{ ! query_string(request(), 'status') ? 'chip-active' : '' }}">{{ __('All') }}</a>
                @foreach ($statuses as $status)
                    <a href="{{ route('dashboard.properties.index', array_merge(request()->except('page'), ['status' => $status->value])) }}" class="chip shrink-0 {{ query_string(request(), 'status') === $status->value ? 'chip-active' : '' }}">
                        {{ $status->label() }}
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('dashboard.properties.index') }}" class="flex items-center gap-2">
                @if (query_string(request(), 'status'))
                    <input type="hidden" name="status" value="{{ query_string(request(), 'status') }}">
                @endif
                <label class="relative flex items-center">
                    <x-icon name="search" class="pointer-events-none absolute start-3.5 h-4 w-4 text-ink-400" />
                    <input type="search" name="q" value="{{ query_string(request(), 'q') }}" placeholder="{{ __('Search listings') }}" class="input w-56 border-cream-200 py-2 ps-10 text-xs">
                </label>
                <button type="submit" class="btn-light btn-sm">{{ __('Search') }}</button>
            </form>
        </div>

        @if ($properties->isEmpty())
            <x-empty-state
                icon="building"
                title="{{ __('No properties here yet') }}"
                message="{{ __('Publish your first listing and start receiving inquiries from buyers across Morocco.') }}"
                :action="route('dashboard.properties.create')"
                :action-label="__('Add your first property')"
            />
        @else
            <div class="card overflow-hidden">
                <div class="hidden overflow-x-auto md:block">
                    <table class="w-full text-sm">
                        <thead class="border-b border-cream-200 bg-cream-50">
                            <tr>
                                <th class="table-head px-5 py-3.5">{{ __('Property') }}</th>
                                <th class="table-head px-5 py-3.5">{{ __('Location') }}</th>
                                <th class="table-head px-5 py-3.5">{{ __('Price') }}</th>
                                <th class="table-head px-5 py-3.5">{{ __('Status') }}</th>
                                <th class="table-head px-5 py-3.5">{{ __('Views') }}</th>
                                <th class="table-head px-5 py-3.5 text-end">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-cream-200">
                            @foreach ($properties as $property)
                                <tr class="transition hover:bg-cream-50/70">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $property->coverUrl() }}" alt="{{ $property->title }}" class="h-12 w-16 shrink-0 rounded-xl object-cover">
                                            <div class="min-w-0">
                                                <a href="{{ route('properties.show', $property) }}" class="block max-w-[240px] truncate font-semibold text-ink-900 transition hover:text-gold-600">{{ $property->title }}</a>
                                                <p class="mt-0.5 text-[11px] text-ink-400">{{ $property->reference }} · {{ $property->property_type->label() }} · {{ $property->listing_type->label() }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-xs text-ink-500">
                                        {{ $property->locationLabel() }}
                                        <p class="text-[10px] text-ink-400">{{ __('Listed :date', ['date' => $property->created_at->translatedFormat('M j, Y')]) }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 font-semibold text-ink-900">
                                        {{ money($property->price) }}<span class="text-[10px] font-medium text-ink-400">{{ price_period($property->listing_type) }}</span>
                                    </td>
                                    <td class="px-5 py-4"><x-badge :class="$property->status->badgeClass()">{{ $property->status->label() }}</x-badge></td>
                                    <td class="px-5 py-4 text-xs font-semibold text-ink-700">{{ number_format($property->views_count) }}</td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ route('properties.show', $property) }}" class="icon-btn h-8 w-8" aria-label="{{ __('View') }}"><x-icon name="eye" class="h-3.5 w-3.5" /></a>
                                            <a href="{{ route('dashboard.properties.edit', $property) }}" class="icon-btn h-8 w-8" aria-label="{{ __('Edit') }}"><x-icon name="edit" class="h-3.5 w-3.5" /></a>
                                            <form method="POST" action="{{ route('dashboard.properties.destroy', $property) }}" data-confirm="{{ __('Delete this property and all its photos? This cannot be undone.') }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="icon-btn h-8 w-8 hover:!border-danger-100 hover:!bg-danger-100 hover:!text-danger-700" aria-label="{{ __('Delete') }}"><x-icon name="trash" class="h-3.5 w-3.5" /></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="divide-y divide-cream-200 md:hidden">
                    @foreach ($properties as $property)
                        <div class="flex gap-3 p-4">
                            <img src="{{ $property->coverUrl() }}" alt="{{ $property->title }}" class="h-20 w-24 shrink-0 rounded-xl object-cover">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-2">
                                    <a href="{{ route('properties.show', $property) }}" class="line-clamp-2 text-sm font-semibold text-ink-900">{{ $property->title }}</a>
                                    <x-badge :class="$property->status->badgeClass()">{{ $property->status->label() }}</x-badge>
                                </div>
                                <p class="mt-1 text-[11px] text-ink-400">{{ $property->locationLabel() }}</p>
                                <div class="mt-2 flex items-center justify-between">
                                    <p class="text-sm font-semibold text-ink-900">{{ money($property->price) }}</p>
                                    <div class="flex gap-1.5">
                                        <a href="{{ route('dashboard.properties.edit', $property) }}" class="icon-btn h-8 w-8"><x-icon name="edit" class="h-3.5 w-3.5" /></a>
                                        <form method="POST" action="{{ route('dashboard.properties.destroy', $property) }}" data-confirm="{{ __('Delete this property and all its photos?') }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="icon-btn h-8 w-8"><x-icon name="trash" class="h-3.5 w-3.5" /></button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div>{{ $properties->links() }}</div>
        @endif
    </div>
</x-layouts.dashboard>
