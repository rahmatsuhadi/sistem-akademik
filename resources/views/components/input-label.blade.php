@props(['value', 'required' => false])

<label {{ $attributes->merge(['class' => 'block text-sm font-semibold text-on-surface mb-1.5']) }}>
    {{ $value ?? $slot }}
    @if ($required)
        <span class="text-error font-bold ml-0.5">*</span>
    @endif
</label>

