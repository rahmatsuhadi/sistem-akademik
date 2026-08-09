@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-xs font-bold text-on-surface uppercase tracking-wider mb-1.5']) }}>
    {{ $value ?? $slot }}
</label>

