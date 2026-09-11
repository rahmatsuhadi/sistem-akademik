@props(['disabled' => false, 'error' => false])

@php
$baseClasses = 'w-full px-3.5 py-2.5 rounded-md text-sm font-medium transition-all duration-200 ease-in-out outline-none border focus:ring-2 focus:ring-offset-1 disabled:opacity-50 disabled:cursor-not-allowed disabled:bg-surface-container-low';
// $colorClasses = $error
//     ? 'bg-surface-container-lowest border-error text-on-surface focus:border-error focus:ring-error/20 placeholder-error/40'
//     : 'bg-surface-container-lowest border-outline-variant/60 text-on-surface hover:border-outline focus:border-primary focus:ring-primary-container/30 placeholder:text-outline';
$colorClasses = $error
    ? 'bg-surface-container-lowest border-error text-on-surface focus:border-error focus:ring-2 focus:ring-error/20'
    : 'bg-surface-container-lowest border-outline/80 text-primary hover:border-secondary focus:border-primary focus:ring-2 focus:ring-primary/10 shadow-2xs';

@endphp

<input 
    @disabled($disabled) 
    {{ $attributes->merge(['class' => $baseClasses . ' ' . $colorClasses]) }}
>
