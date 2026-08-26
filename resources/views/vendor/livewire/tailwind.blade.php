@php
if (! isset($scrollTo)) {
    $scrollTo = 'body';
}

$scrollIntoViewJsSnippet = ($scrollTo !== false)
    ? <<<JS
       (\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}')).scrollIntoView()
    JS
    : '';
@endphp

<div>
    @if ($paginator->hasPages() || $paginator->total() > 0)
        <nav role="navigation" aria-label="Pagination Navigation" class="flex flex-col sm:flex-row items-center justify-between gap-3 text-sm text-stone-600 font-medium">
            
            {{-- Counter & Per Page --}}
            <div class="flex items-center gap-3">
                @if (isset($perPage))
                    <select wire:model.live="perPage" class="py-1 px-2 rounded bg-white border border-paper-300  text-emerald-850 text-sm focus:outline-none focus:border-brass-500 cursor-pointer shadow-2xs">
                        <option value="10">10 / hal</option>
                        <option value="15">15 / hal</option>
                        <option value="30">30 / hal</option>
                        <option value="50">50 / hal</option>
                        <option value="100">100 / hal</option>
                    </select>
                    <span class="text-paper-300">|</span>
                @endif

                <p class="text-sm text-stone-600">
                    <span>Menampilkan</span>
                    <span class=" text-emerald-850 font-mono">{{ $paginator->firstItem() ?? 0 }}</span>
                    <span>–</span>
                    <span class=" text-emerald-850 font-mono">{{ $paginator->lastItem() ?? 0 }}</span>
                    <span>dari</span>
                    <span class=" text-emerald-850 font-mono">{{ number_format($paginator->total()) }}</span>
                    <span>Data</span>
                </p>
            </div>

            {{-- Navigation Buttons --}}
            <div class="flex items-center gap-1.5 flex-wrap">
                
                {{-- Previous Page Button --}}
                @if ($paginator->onFirstPage())
                    <span class="px-2.5 py-1 rounded bg-paper-200/50 border border-paper-300/60 text-stone-400  text-sm cursor-not-allowed">
                        Kembali
                    </span>
                @else
                    <button type="button" 
                            wire:click="previousPage('{{ $paginator->getPageName() }}')" 
                            x-on:click="{{ $scrollIntoViewJsSnippet }}" 
                            wire:loading.attr="disabled"
                            class="px-2.5 py-1 rounded bg-white border border-paper-300 hover:bg-paper-200 text-emerald-850  text-sm transition cursor-pointer shadow-2xs">
                        Kembali
                    </button>
                @endif

                {{-- Pagination Numbers --}}
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <span class="px-2 py-1 text-stone-400 font-mono text-sm">
                            {{ $element }}
                        </span>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            <span wire:key="paginator-{{ $paginator->getPageName() }}-page{{ $page }}">
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page" class="px-2.5 py-1 rounded bg-emerald-850 text-brass-400  text-sm shadow-xs inline-block">
                                        {{ $page }}
                                    </span>
                                @else
                                    <button type="button" 
                                            wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')" 
                                            x-on:click="{{ $scrollIntoViewJsSnippet }}" 
                                            class="px-2.5 py-1 rounded bg-white border border-paper-300 hover:bg-paper-200 text-stone-700  text-sm transition cursor-pointer shadow-2xs">
                                        {{ $page }}
                                    </button>
                                @endif
                            </span>
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Button --}}
                @if ($paginator->hasMorePages())
                    <button type="button" 
                            wire:click="nextPage('{{ $paginator->getPageName() }}')" 
                            x-on:click="{{ $scrollIntoViewJsSnippet }}" 
                            wire:loading.attr="disabled"
                            class="px-2.5 py-1 rounded bg-white border border-paper-300 hover:bg-paper-200 text-emerald-850  text-sm transition cursor-pointer shadow-2xs">
                        Lanjut
                    </button>
                @else
                    <span class="px-2.5 py-1 rounded bg-paper-200/50 border border-paper-300/60 text-stone-400  text-sm cursor-not-allowed">
                        Lanjut
                    </span>
                @endif

            </div>
        </nav>
    @endif
</div>


