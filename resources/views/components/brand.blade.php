@props(['href' => null, 'variant' => 'dark'])

@php
    $href = $href ?? route('home');
    $alt = 'Aqarflow — '.__('Morocco real estate');
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'inline-flex items-center']) }}>
    @if ($variant === 'light')
        <img src="{{ asset('images/brand/aqarflow-logo-light.png') }}" alt="{{ $alt }}" class="h-9 w-auto">
    @else
        <img src="{{ asset('images/brand/aqarflow-logo.png') }}" alt="{{ $alt }}" class="h-9 w-auto dark:hidden">
        <img src="{{ asset('images/brand/aqarflow-logo-light.png') }}" alt="" aria-hidden="true" class="hidden h-9 w-auto dark:block">
    @endif
</a>
