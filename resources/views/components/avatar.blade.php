@props(['name'])

@php
    $words = explode(' ', trim($name));
    $initials = count($words) >= 2 
        ? strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1))
        : strtoupper(substr($name, 0, 2));
@endphp

<div {{ $attributes->merge(['class' => 'w-9 h-9 rounded-md bg-secondary text-primary-dark flex items-center justify-center font-bold text-xs shadow ']) }}>
    {{ $initials }}
</div>
