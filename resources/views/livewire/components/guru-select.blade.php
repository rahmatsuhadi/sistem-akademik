<div class="relative"
     x-data="{
         open: false,
         search: '',
         selectedId: @entangle('value').live,
         initialOptions: {{ Js::from($initialOptions) }},
         options: {{ Js::from($initialOptions) }},
         selectedGuru: @js($selectedGuru),
         isLoading: false,
         debounceTimer: null,
         init() {
             this.$watch('selectedGuru', (val) => {
                 this.selectedGuru = val;
             });
             this.$watch('search', (val) => {
                 clearTimeout(this.debounceTimer);
                 const query = (val || '').trim();
                 if (query === '') {
                     this.options = this.initialOptions;
                     this.isLoading = false;
                     return;
                 }
                 if (query.length < 2) {
                     this.options = [];
                     this.isLoading = false;
                     return;
                 }
                 this.isLoading = true;
                 this.debounceTimer = setTimeout(async () => {
                     try {
                         this.options = await $wire.cariGuru(query);
                     } catch (e) {
                         this.options = [];
                     } finally {
                         this.isLoading = false;
                     }
                 }, 300);
             });
         },
         select(item) {
             this.selectedId = item.id;
             this.selectedGuru = item;
             this.open = false;
             this.search = '';
             this.options = this.initialOptions;
         },
         clear() {
             this.selectedId = '';
             this.selectedGuru = null;
             this.search = '';
             this.options = this.initialOptions;
             this.$nextTick(() => {
                 this.$refs.searchInput.focus();
             });
         }
     }"
     @click.outside="open = false">

    @if ($label)
        <x-input-label :value="$label" :required="$required" />
    @endif

    {{-- Search Input Trigger --}}
    <div class="mt-1 relative">
        <template x-if="selectedGuru && !open">
            <div @click="open = true; $nextTick(() => $refs.searchInput.focus())"
                 class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-lg border bg-surface-container-lowest border-outline-variant/60 cursor-pointer hover:border-primary transition group">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-8 h-8 rounded-full bg-primary-fixed text-primary flex items-center justify-center font-bold text-xs shrink-0">
                        <span x-text="selectedGuru.nama ? selectedGuru.nama.substring(0, 2).toUpperCase() : ''"></span>
                    </div>
                    <div class="truncate">
                        <span class="text-sm font-extrabold text-on-surface" x-text="selectedGuru.nama"></span>
                        <span class="text-xs text-outline ml-2 font-medium" x-show="selectedGuru.nip" x-text="'NIP: ' + selectedGuru.nip"></span>
                    </div>
                    <span class="inline-flex items-center text-xs font-bold shrink-0 text-on-surface-variant"
                          x-show="selectedGuru.bagian"
                          x-text="selectedGuru.bagian"></span>
                </div>
                <div class="flex items-center gap-1.5 shrink-0 ml-2">
                    <button type="button" @click.stop="clear()" title="Hapus pilihan"
                            class="p-1 rounded-md text-outline hover:text-error hover:bg-surface-container transition">
                        <x-heroicon-o-x-mark class="w-4 h-4" />
                    </button>
                    <x-heroicon-o-chevron-up-down class="w-4 h-4 text-outline group-hover:text-primary transition" />
                </div>
            </div>
        </template>

        <template x-if="!selectedGuru || open">
            <div class="relative">
                <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-outline">
                    <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                </div>
                <input type="text"
                       x-ref="searchInput"
                       x-model="search"
                       @focus="open = true"
                       @keydown.escape="open = false"
                       placeholder="{{ $placeholder }}"
                       class="w-full pl-10 pr-10 py-2.5 rounded-lg text-sm font-medium border bg-surface-container-lowest border-outline-variant/60 text-on-surface placeholder:text-outline focus:border-primary focus:ring-2 focus:ring-primary-container/30 outline-none transition">

                <div class="absolute inset-y-0 right-2.5 flex items-center gap-1">
                    <button x-show="search.length > 0" type="button" @click="search = ''" class="p-1 text-outline hover:text-on-surface">
                        <x-heroicon-o-x-mark class="w-4 h-4" />
                    </button>
                    <button type="button" @click="open = !open" class="p-1 text-outline hover:text-on-surface">
                        <x-heroicon-o-chevron-up-down class="w-4 h-4" />
                    </button>
                </div>
            </div>
        </template>
    </div>

    {{-- Dropdown Menu --}}
    <div x-show="open"
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="transform opacity-100 scale-100"
         x-transition:leave-end="transform opacity-0 scale-95"
         x-cloak
         class="absolute z-50 mt-1.5 w-full max-h-60 overflow-y-auto bg-surface-container-lowest border border-outline-variant/20 rounded-lg shadow-xl py-1 text-sm">

        <div x-show="isLoading" class="px-4 py-4 text-center text-xs text-outline">
            <span class="inline-flex items-center gap-1.5">
                <svg class="animate-spin h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                Mencari data...
            </span>
        </div>

        <template x-for="item in options" :key="item.id">
            <div @click="select(item)"
                 class="px-3.5 py-2.5 flex items-center justify-between cursor-pointer transition hover:bg-surface-container-low"
                 :class="String(selectedId) === String(item.id) ? 'bg-primary/10 text-primary font-bold' : 'text-on-surface'">
                <div class="flex items-center gap-2.5 min-w-0">
                    <x-avatar name="item.nama" class="w-7 h-7 text-xs px-3.5 py-2.5"/>
                    <div class="truncate">
                        <div class="font-extrabold text-sm truncate" x-text="item.nama"></div>
                        <div class="text-xs font-semibold text-outline" x-show="item.nip" x-text="'NIP: ' + item.nip"></div>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0 ml-2">
                    <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium text-on-surface-variant"
                          x-show="item.bagian"
                          x-text="item.bagian"></span>
                    <x-heroicon-o-check x-show="String(selectedId) === String(item.id)" class="w-4 h-4 text-primary" />
                </div>
            </div>
        </template>

        <div x-show="!isLoading && search.trim().length > 0 && search.trim().length < 2" class="px-4 py-4 text-center text-xs text-outline font-medium">
            Ketik minimal 2 karakter...
        </div>

        <div x-show="!isLoading && search.trim().length >= 2 && options.length === 0" class="px-4 py-6 text-center text-outline">
            <x-heroicon-o-user-minus class="w-6 h-6 mx-auto mb-1 stroke-1" />
            <p class="text-xs font-semibold">Guru tidak ditemukan</p>
        </div>

        <div x-show="!isLoading && search.trim().length === 0 && options.length === 0" class="px-4 py-4 text-center text-xs text-outline font-medium">
            Ketik nama guru atau NIP untuk mencari...
        </div>
    </div>
</div>
