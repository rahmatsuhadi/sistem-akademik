@props([
    'variant' => 'primary', // primary, secondary, tertiary, outline, danger, ghost
    'size' => 'md', // sm, md, lg
    'disabled' => false,
    'type' => 'button',
    'href' => null,
])

@php
$baseClasses = 'inline-flex items-center justify-center font-bold transition duration-150 ease-in-out border cursor-pointer focus:outline-none focus:ring-2 focus:ring-offset-1 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed disabled:pointer-events-none disabled:transform-none whitespace-nowrap shrink-0 shadow-xs';

$sizeClasses = [
    'sm' => 'px-3 py-1.5 text-xs rounded gap-1',
    'md' => 'px-4 py-2 text-sm rounded gap-1.5',
    'lg' => 'px-5 py-2.5 text-base rounded-lg gap-2',
][$size] ?? 'px-4 py-2 text-sm rounded gap-1.5';

$variantClasses = [
    'primary' => 'bg-primary text-on-primary-container border-transparent hover:bg-primary-container focus:ring-primary/40',
    'secondary' => 'bg-secondary text-primary-dark border-transparent hover:bg-secondary-container focus:ring-secondary/40',
    'tertiary' => 'bg-secondary-dark text-on-primary border-transparent hover:bg-secondary focus:ring-secondary/40',
    'outline' => 'bg-white text-primary border-outline hover:bg-surface-dim focus:ring-outline/30 shadow-2xs',
    'ghost' => 'bg-transparent text-on-surface-variant border-transparent hover:bg-surface-dim hover:text-on-surface focus:ring-outline/30 shadow-none',
    'danger' => 'bg-red-700 text-white border-transparent hover:bg-red-800 focus:ring-red-700/40',
][$variant] ?? 'bg-primary text-on-primary-container border-transparent hover:bg-primary-container focus:ring-primary/40';

$classes = $baseClasses . ' ' . $sizeClasses . ' ' . $variantClasses;
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button 
        type="{{ $type }}" 
        @disabled($disabled) 
        {{ $attributes->merge(['class' => $classes]) }}
    >
        {{ $slot }}
    </button>
@endif
