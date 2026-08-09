@props([
    'variant' => 'primary', // primary, secondary, tertiary, outline, danger, ghost
    'size' => 'md', // sm, md, lg
    'disabled' => false,
    'type' => 'button',
])

@php
$baseClasses = 'inline-flex items-center justify-center font-semibold transition-all duration-200 ease-in-out border select-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-offset-1 active:scale-[0.98] disabled:opacity-50 disabled:cursor-not-allowed disabled:pointer-events-none disabled:transform-none';

$sizeClasses = [
    'sm' => 'px-3 py-1.5 text-xs rounded-md gap-1.5',
    'md' => 'px-4 py-2 text-sm rounded-lg gap-2',
    'lg' => 'px-5 py-2.5 text-base rounded-xl gap-2.5',
][$size] ?? 'px-4 py-2 text-sm rounded-lg gap-2';

$variantClasses = [
    'primary' => 'bg-primary text-on-primary border-transparent hover:bg-primary-container hover:text-on-primary-container focus:ring-primary/40 shadow-sm hover:shadow',
    'secondary' => 'bg-secondary text-on-secondary border-transparent hover:bg-secondary-container hover:text-on-secondary-container focus:ring-secondary/40 shadow-sm',
    'tertiary' => 'bg-tertiary text-on-tertiary border-transparent hover:bg-tertiary-container hover:text-on-tertiary-container focus:ring-tertiary/40',
    'outline' => 'bg-transparent text-on-surface border-outline-variant/80 hover:bg-surface-container-high hover:border-outline focus:ring-outline/30',
    'ghost' => 'bg-transparent text-on-surface-variant border-transparent hover:bg-surface-container-high hover:text-on-surface focus:ring-surface-variant',
    'danger' => 'bg-error text-on-error border-transparent hover:bg-error-container hover:text-on-error-container focus:ring-error/40 shadow-sm',
][$variant] ?? 'bg-primary text-on-primary border-transparent hover:bg-primary-container focus:ring-primary/40 shadow-sm';

$classes = $baseClasses . ' ' . $sizeClasses . ' ' . $variantClasses;
@endphp

<button 
    type="{{ $type }}" 
    @disabled($disabled) 
    {{ $attributes->merge(['class' => $classes]) }}
>
    {{ $slot }}
</button>
