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
    @if ($paginator->hasPages() || $paginator->total() > 10)
        <nav role="navigation" aria-label="Pagination Navigation" class="flex flex-col sm:flex-row items-center justify-between gap-4">
            
            {{-- Mobile view --}}
            <div class="flex items-center justify-between w-full sm:hidden gap-3">
                <div class="flex items-center gap-1.5 text-xs font-semibold text-on-surface-variant">
                    <select wire:model.live="perPage" class="py-1 pl-2.5 pr-7 text-xs  rounded-sm border border-outline-variant/40 bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none">
                        <option value="10">10</option>
                        <option value="15">15</option>
                        <option value="30">30</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    @if ($paginator->onFirstPage())
                        <span class="inline-flex items-center px-3 py-1.5 text-xs  text-outline-variant bg-surface-container/50 border border-outline-variant/20 cursor-not-allowed rounded-sm">
                            {!! __('pagination.previous') !!}
                        </span>
                    @else
                        <button type="button" wire:click="previousPage('{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:loading.attr="disabled" class="inline-flex items-center px-3 py-1.5 text-xs  text-on-surface bg-surface-container-lowest border border-outline-variant/30 rounded-sm hover:bg-surface-container hover:text-primary transition shadow-xs">
                            {!! __('pagination.previous') !!}
                        </button>
                    @endif

                    @if ($paginator->hasMorePages())
                        <button type="button" wire:click="nextPage('{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:loading.attr="disabled" class="inline-flex items-center px-3 py-1.5 text-xs  text-on-surface bg-surface-container-lowest border border-outline-variant/30 rounded-sm hover:bg-surface-container hover:text-primary transition shadow-xs">
                            {!! __('pagination.next') !!}
                        </button>
                    @else
                        <span class="inline-flex items-center px-3 py-1.5 text-xs  text-outline-variant bg-surface-container/50 border border-outline-variant/20 cursor-not-allowed rounded-sm">
                            {!! __('pagination.next') !!}
                        </span>
                    @endif
                </div>
            </div>

            {{-- Desktop view --}}
            <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2 ">
                        <select wire:model.live="perPage" class="py-1 pl-2.5 pr-7 text-xs  rounded-sm border border-outline-variant/40 bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none cursor-pointer transition">
                            <option value="10">10</option>
                            <option value="15">15</option>
                            <option value="30">30</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>

                    <span class="text-outline-variant/40">|</span>

                    <p class="text-sm  ">
                        <span>Menampilkan</span>
                        <span class=" ">{{ $paginator->firstItem() ?? 0 }}</span>
                        <span>-</span>
                        <span class=" ">{{ $paginator->lastItem() ?? 0 }}</span>
                        <span>dari</span>
                        <span class=" ">{{ $paginator->total() }}</span>
                        <span>data</span>
                    </p>
                </div>

                <div>
                    <span class="inline-flex items-center gap-1">
                        {{-- Previous Page Button --}}
                        @if ($paginator->onFirstPage())
                            <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-sm text-outline-variant/40 bg-surface-container/30 border border-outline-variant/15 cursor-not-allowed text-xs ">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                            </span>
                        @else
                            <button type="button" wire:click="previousPage('{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" class="inline-flex items-center justify-center w-8 h-8 rounded-sm text-on-surface-variant bg-surface-container-lowest border border-outline-variant/30 hover:bg-primary-fixed/30 hover:text-primary hover:border-primary/40 transition shadow-xs text-xs " aria-label="{{ __('pagination.previous') }}">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        @endif

                        {{-- Pagination Numbers --}}
                        @foreach ($elements as $element)
                            {{-- "Three Dots" Separator --}}
                            @if (is_string($element))
                                <span class="inline-flex items-center justify-center w-8 h-8 text-outline text-xs ">
                                    {{ $element }}
                                </span>
                            @endif

                            {{-- Array Of Links --}}
                            @if (is_array($element))
                                @foreach ($element as $page => $url)
                                    <span wire:key="paginator-{{ $paginator->getPageName() }}-page{{ $page }}">
                                        @if ($page == $paginator->currentPage())
                                            <span aria-current="page">
                                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-sm text-xs font-extrabold bg-primary text-on-primary shadow-xs">
                                                    {{ $page }}
                                                </span>
                                            </span>
                                        @else
                                            <button type="button" wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" class="inline-flex items-center justify-center w-8 h-8 rounded-sm text-xs  text-on-surface-variant bg-surface-container-lowest border border-outline-variant/30 hover:bg-primary-fixed/30 hover:text-primary hover:border-primary/40 transition shadow-xs">
                                                {{ $page }}
                                            </button>
                                        @endif
                                    </span>
                                @endforeach
                            @endif
                        @endforeach

                        {{-- Next Page Button --}}
                        @if ($paginator->hasMorePages())
                            <button type="button" wire:click="nextPage('{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" class="inline-flex items-center justify-center w-8 h-8 rounded-sm text-on-surface-variant bg-surface-container-lowest border border-outline-variant/30 hover:bg-primary-fixed/30 hover:text-primary hover:border-primary/40 transition shadow-xs text-xs " aria-label="{{ __('pagination.next') }}">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        @else
                            <span aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-sm text-outline-variant/40 bg-surface-container/30 border border-outline-variant/15 cursor-not-allowed text-xs ">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                            </span>
                        @endif
                    </span>
                </div>
            </div>
        </nav>
    @endif
</div>

