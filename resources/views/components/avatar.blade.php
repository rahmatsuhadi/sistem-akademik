@props(['name'])

@php
    $words = explode(' ', trim($name));
    $initials = count($words) >= 2 
        ? strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1))
        : strtoupper(substr($name, 0, 2));
@endphp

<div {{ $attributes->merge(['class' => 'w-10 h-10 rounded-full bg-surface-container text-primary font-bold flex items-center justify-center text-sm shadow-sm shrink-0']) }}>
    {{ $initials }}
</div>
