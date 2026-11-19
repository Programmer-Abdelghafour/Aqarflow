@props(['icon' => 'search', 'title', 'message', 'action' => null, 'actionLabel' => null])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center rounded-3xl border border-dashed border-cream-400 bg-cream-50 px-6 py-14 text-center']) }}>
    <span class="grid h-14 w-14 place-items-center rounded-2xl bg-white text-ink-400 shadow-sm">
        <x-icon :name="$icon" class="h-6 w-6" />
    </span>
    <h3 class="mt-4 text-lg font-semibold text-ink-900">{{ $title }}</h3>
    <p class="mt-1 max-w-sm text-sm text-ink-500">{{ $message }}</p>
    @if ($action)
        <a href="{{ $action }}" class="btn-primary mt-5">{{ $actionLabel ?? __('Continue') }}</a>
    @endif
</div>
