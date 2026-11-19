@props(['variant' => 'default'])

<button
    type="button"
    data-theme-toggle
    aria-label="{{ __('Toggle dark mode') }}"
    aria-pressed="false"
    {{ $attributes->merge(['class' => 'icon-btn ' . ($variant === 'inverted' ? '!border-white/15 !bg-white/5 !text-white/70 hover:!text-white' : '')]) }}
>
    <x-icon name="moon" data-theme-icon="moon" class="h-4.5 w-4.5" />
    <x-icon name="sun" data-theme-icon="sun" class="h-4.5 w-4.5" />
</button>
