@props(['label', 'value', 'icon' => 'chart', 'hint' => null, 'tone' => 'gold'])

@php
    $tones = [
        'gold' => 'bg-gold-200/70 text-gold-700',
        'navy' => 'bg-ink-900 text-white',
        'green' => 'bg-success-100 text-success-700',
        'cream' => 'bg-cream-200 text-ink-700',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'card-pad flex flex-col gap-4']) }}>
    <div class="flex items-start justify-between">
        <span class="grid h-10 w-10 place-items-center rounded-2xl {{ $tones[$tone] ?? $tones['gold'] }}">
            <x-icon :name="$icon" class="h-5 w-5" />
        </span>
    </div>
    <div>
        <p class="text-3xl font-semibold tracking-tight text-ink-900">{{ $value }}</p>
        <p class="mt-1 text-sm font-medium text-ink-500">{{ $label }}</p>
        @if ($hint)
            <p class="mt-2 text-xs text-ink-400">{{ $hint }}</p>
        @endif
    </div>
</div>
