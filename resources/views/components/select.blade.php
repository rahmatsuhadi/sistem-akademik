@props(['disabled' => false, 'error' => false])

@php
$baseClasses = 'w-full appearance-none pl-3.5 pr-9 py-3 rounded-md text-xs font-semibold tracking-wide transition-all duration-200 ease-in-out outline-none border cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed';
$colorClasses = $error
    ? 'bg-surface-container-lowest border-error text-on-surface focus:border-error focus:ring-2 focus:ring-error/20'
    : 'bg-surface-container-lowest border-outline/80 text-primary hover:border-secondary focus:border-primary focus:ring-2 focus:ring-primary/10 shadow-2xs';
@endphp

<div class="relative w-full">
    <select 
        @disabled($disabled) 
        {{ $attributes->merge(['class' => $baseClasses . ' ' . $colorClasses]) }}
    >
        {{ $slot }}
    </select>
    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2.5 text-secondary-dark">
        <svg class="w-4 h-4 fill-current opacity-80" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
            <path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/>
        </svg>
    </div>
</div>
