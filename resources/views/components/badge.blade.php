@props(['class' => ''])

<span {{ $attributes->merge(['class' => 'badge '.$class]) }}>{{ $slot }}</span>
