@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'space-y-1 mt-1.5']) }}>
        @foreach ((array) $messages as $message)
            <li class="inline-flex items-center gap-1.5 text-xs font-semibold text-error tracking-tight animate-fadeIn">
                <x-heroicon-s-exclamation-circle class="w-3.5 h-3.5 shrink-0 text-error" />
                <span>{{ $message }}</span>
            </li>
        @endforeach
    </ul>
@endif


