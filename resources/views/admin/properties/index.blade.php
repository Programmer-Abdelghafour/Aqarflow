@php
    use App\Enums\PropertyStatus;
@endphp

<x-layouts.dashboard :title="__('Properties')">
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-display text-2xl font-semibold tracking-tight text-ink-900">{{ __('Property moderation') }}</h2>
                <p class="mt-1 text-sm text-ink-500">{{ __(':count listings · adjust status or feature homes on the homepage.', ['count' => $properties->total()]) }}</p>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.properties.index') }}" class="flex flex-wrap items-center gap-2">
            <label class="relative flex items-center">
                <x-icon name="search" class="pointer-events-none absolute start-3.5 h-4 w-4 text-ink-400" />
                <input type="search" name="q" value="{{ query_string(request(), 'q') }}" placeholder="{{ __('Title or reference') }}" class="input w-56 border-cream-200 py-2 ps-10 text-xs">
            </label>
            <select name="status" class="select w-auto border-cream-200 py-2 text-xs">
                <option value="">{{ __('Any status') }}</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected(query_string(request(), 'status') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
            <select name="city" class="select w-auto border-cream-200 py-2 text-xs">
                <option value="">{{ __('Any city') }}</option>
                @foreach ($cities as $city)
                    <option value="{{ $city->id }}" @selected((string) query_string(request(), 'city') === (string) $city->id)>{{ $city->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-primary btn-sm">{{ __('Filter') }}</button>
            <a href="{{ route('admin.properties.index') }}" class="btn-ghost btn-sm">{{ __('Reset') }}</a>
        </form>

        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-cream-200 bg-cream-50">
                        <tr>
                            <th class="table-head px-5 py-3.5">{{ __('Property') }}</th>
                            <th class="table-head px-5 py-3.5">{{ __('Owner') }}</th>
                            <th class="table-head px-5 py-3.5">{{ __('Price') }}</th>
                            <th class="table-head px-5 py-3.5">{{ __('Status') }}</th>
                            <th class="table-head px-5 py-3.5">{{ __('Featured') }}</th>
                            <th class="table-head px-5 py-3.5 text-end">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-cream-200">
                        @foreach ($properties as $property)
                            <tr class="transition hover:bg-cream-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $property->coverUrl() }}" alt="{{ $property->title }}" class="h-11 w-14 shrink-0 rounded-lg object-cover">
                                        <div class="min-w-0">
                                            <p class="max-w-[240px] truncate font-semibold text-ink-900">{{ $property->title }}</p>
                                            <p class="text-[11px] text-ink-400">{{ $property->reference }} · {{ $property->city?->name }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-ink-600">{{ $property->user?->name ?? '—' }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold text-ink-900">{{ money($property->price) }}</td>
                                <td class="px-5 py-3.5">
                                    <form method="POST" action="{{ route('admin.properties.update', $property) }}" class="flex items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="select w-auto border-cream-200 py-1.5 ps-2.5 pe-7 text-[11px]" data-auto-submit>
                                            @foreach (PropertyStatus::cases() as $status)
                                                <option value="{{ $status->value }}" @selected($property->status === $status)>{{ $status->label() }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td class="px-5 py-3.5">
                                    <form method="POST" action="{{ route('admin.properties.update', $property) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="is_featured" value="{{ $property->is_featured ? 0 : 1 }}">
                                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.08em] transition {{ $property->is_featured ? 'bg-gold-200 text-gold-700' : 'bg-cream-100 text-ink-400 hover:text-ink-700' }}">
                                            <x-icon name="star" class="h-3 w-3" /> {{ $property->is_featured ? __('Featured') : __('Feature') }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-5 py-3.5 text-end">
                                    <a href="{{ route('properties.show', $property) }}" class="icon-btn h-8 w-8" aria-label="{{ __('View') }}"><x-icon name="eye" class="h-3.5 w-3.5" /></a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $properties->links() }}</div>
    </div>
</x-layouts.dashboard>
