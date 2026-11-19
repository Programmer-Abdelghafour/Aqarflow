@props(['variant' => 'default'])

@php
    $locales = ['en' => 'EN', 'fr' => 'FR', 'ar' => 'AR'];
    $isInverted = $variant === 'inverted';
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-0.5 rounded-full border p-0.5 ' . ($isInverted ? 'border-white/15 bg-white/5' : 'border-cream-300 bg-white')]) }}>
    @foreach ($locales as $code => $label)
        <a
            href="{{ route('locale.switch', $code) }}"
            @class([
                'rounded-full px-2.5 py-1 text-[11px] font-bold transition',
                'bg-gold-400 text-ink-900' => app()->getLocale() === $code,
                'text-ink-500 hover:text-ink-900' => app()->getLocale() !== $code && ! $isInverted,
                'text-white/55 hover:text-white' => app()->getLocale() !== $code && $isInverted,
            ])
            @if (app()->getLocale() === $code) aria-current="true" @endif
        >{{ $label }}</a>
    @endforeach
</div>
