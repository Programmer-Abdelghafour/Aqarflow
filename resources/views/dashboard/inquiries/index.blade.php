@php
    use App\Enums\InquiryStatus;
@endphp

<x-layouts.dashboard :title="__('Inquiries')">
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-display text-2xl font-semibold tracking-tight text-ink-900">{{ __('Inquiry inbox') }}</h2>
                <p class="mt-1 text-sm text-ink-500">{{ __('Every contact request sent from your listings lands here.') }}</p>
            </div>
            <span class="badge-gold">{{ __(':count total', ['count' => $inquiries->total()]) }}</span>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('dashboard.inquiries.index') }}" class="chip {{ ! query_string(request(), 'status') ? 'chip-active' : '' }}">{{ __('All') }}</a>
            @foreach ($statuses as $status)
                <a href="{{ route('dashboard.inquiries.index', ['status' => $status->value]) }}" class="chip {{ query_string(request(), 'status') === $status->value ? 'chip-active' : '' }}">
                    {{ $status->label() }}
                    <span class="rounded-full {{ query_string(request(), 'status') === $status->value ? 'bg-white/20' : 'bg-cream-200' }} px-1.5 py-0.5 text-[10px] font-bold">{{ $counts[$status->value] ?? 0 }}</span>
                </a>
            @endforeach
        </div>

        @if ($inquiries->isEmpty())
            <x-empty-state icon="mail" title="{{ __('No inquiries in this view') }}" message="{{ __('When buyers contact you about a listing, their messages will appear here.') }}" :action="route('dashboard.properties.index')" :action-label="__('Go to my listings')" />
        @else
            <div class="space-y-3">
                @foreach ($inquiries as $inquiry)
                    <article class="card-pad">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-ink-900 text-sm font-bold text-gold-300">{{ mb_strtoupper(mb_substr($inquiry->name, 0, 1)) }}</span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-ink-900">{{ $inquiry->name }}</p>
                                    <p class="mt-0.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-ink-400">
                                        <a href="mailto:{{ $inquiry->email }}" class="inline-flex items-center gap-1 transition hover:text-ink-900"><x-icon name="mail" class="h-3 w-3" /> {{ $inquiry->email }}</a>
                                        @if ($inquiry->phone)
                                            <a href="tel:{{ $inquiry->phone }}" class="inline-flex items-center gap-1 transition hover:text-ink-900"><x-icon name="phone" class="h-3 w-3" /> {{ $inquiry->phone }}</a>
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <x-badge :class="$inquiry->status->badgeClass()">{{ $inquiry->status->label() }}</x-badge>
                                <span class="text-[11px] text-ink-400">{{ $inquiry->created_at->diffForHumans() }}</span>
                            </div>
                        </div>

                        <p class="mt-4 rounded-2xl bg-cream-50 px-4 py-3 text-sm leading-6 text-ink-600">{{ $inquiry->message }}</p>

                        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-cream-200 pt-3.5">
                            <a href="{{ $inquiry->property ? route('properties.show', $inquiry->property) : '#' }}" class="flex min-w-0 items-center gap-2 text-xs text-ink-500 transition hover:text-ink-900">
                                <x-icon name="building" class="h-4 w-4 text-gold-600" />
                                <span class="truncate font-semibold">{{ $inquiry->property?->title ?? __('Listing removed') }}</span>
                            </a>

                            <div class="flex items-center gap-2">
                                @if ($inquiry->email)
                                    <a href="mailto:{{ $inquiry->email }}?subject=Re: {{ urlencode($inquiry->property?->title ?? __('Your inquiry')) }}" class="btn-light btn-sm"><x-icon name="send" class="h-3.5 w-3.5" /> {{ __('Reply by email') }}</a>
                                @endif

                                <form method="POST" action="{{ route('dashboard.inquiries.update', $inquiry) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="select w-auto border-cream-200 py-1.5 ps-3 pe-8 text-xs">
                                        @foreach (InquiryStatus::cases() as $status)
                                            <option value="{{ $status->value }}" @selected($inquiry->status === $status)>{{ $status->label() }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn-primary btn-sm">{{ __('Update') }}</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div>{{ $inquiries->links() }}</div>
        @endif
    </div>
</x-layouts.dashboard>
