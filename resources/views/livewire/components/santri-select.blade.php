<div class="relative"
     x-data="{
         open: false,
         search: '',
         selectedId: @entangle('value').live,
         initialOptions: {{ Js::from($initialOptions) }},
         options: {{ Js::from($initialOptions) }},
         selectedSantri: @js($selectedSantri),
         isLoading: false,
         debounceTimer: null,
         init() {
             this.$watch('selectedSantri', (val) => {
                 this.selectedSantri = val;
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
                         this.options = await $wire.cariSantri(query);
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
             this.selectedSantri = item;
             this.open = false;
             this.search = '';
             this.options = this.initialOptions;
         },
         clear() {
             this.selectedId = '';
             this.selectedSantri = null;
             this.search = '';
             this.options = this.initialOptions;
             this.$nextTick(() => {
                 this.$refs.searchInput?.focus();
             });
         }
     }"
     @click.outside="open = false">

    @if ($label)
        <x-input-label :value="$label" :required="$required" />
    @endif

    {{-- Search / Selected Trigger --}}
    <div class="mt-1 relative">
        <template x-if="selectedSantri && !open">
            <div @click="open = true; $nextTick(() => $refs.searchInput?.focus())"
                 class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-lg border border-outline bg-white cursor-pointer hover:border-primary transition group shadow-2xs">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-8 h-8 rounded-full bg-primary/10 text-primary border border-primary/20 flex items-center justify-center font-bold text-xs shrink-0 shadow-xs">
                        <span x-text="selectedSantri.nama ? selectedSantri.nama.substring(0, 1).toUpperCase() : 'S'"></span>
                    </div>
                    <div class="truncate">
                        <span class="text-sm font-extrabold text-primary" x-text="selectedSantri.nama"></span>
                        <span class="text-xs text-secondary-dark font-mono ml-2 font-bold" x-show="selectedSantri.nis" x-text="'NIS: ' + selectedSantri.nis"></span>
                    </div>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-primary/10 text-primary border border-primary/20 shrink-0"
                          x-show="selectedSantri.kelas" x-text="'KMI ' + (selectedSantri.kelas?.nama || selectedSantri.kelas)"></span>
                </div>
                <div class="flex items-center gap-1.5 shrink-0 ml-2">
                    <button type="button" @click.stop="clear()" title="Hapus pilihan"
                            class="p-1 rounded text-on-surface-variant/60 hover:text-red-700 hover:bg-red-50 transition cursor-pointer">
                        <x-heroicon-o-x-mark class="w-4 h-4" />
                    </button>
                    <x-heroicon-o-chevron-up-down class="w-4 h-4 text-secondary-dark group-hover:text-primary transition" />
                </div>
            </div>
        </template>

        <template x-if="!selectedSantri || open">
            <div class="relative">
                <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-secondary-dark">
                    <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                </div>
                <input type="text"
                       x-ref="searchInput"
                       x-model="search"
                       @focus="open = true"
                       @keydown.escape="open = false"
                       placeholder="{{ $placeholder }}"
                       class="w-full pl-10 pr-10 py-2.5 rounded-lg text-sm font-medium border border-outline bg-white text-primary placeholder:text-on-surface-variant/50 focus:border-primary focus:ring-2 focus:ring-primary/10 outline-none transition shadow-2xs">

                <div class="absolute inset-y-0 right-2.5 flex items-center gap-1">
                    <button x-show="search.length > 0" type="button" @click="search = ''" class="p-1 text-on-surface-variant/60 hover:text-primary">
                        <x-heroicon-o-x-mark class="w-4 h-4" />
                    </button>
                    <button type="button" @click="open = !open" class="p-1 text-secondary-dark hover:text-primary">
                        <x-heroicon-o-chevron-up-down class="w-4 h-4" />
                    </button>
                </div>
            </div>
        </template>
    </div>

    {{-- Dropdown Menu List --}}
    <div x-show="open"
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="transform opacity-100 scale-100"
         x-transition:leave-end="transform opacity-0 scale-95"
         x-cloak
         class="absolute z-50 mt-1.5 w-full max-h-60 overflow-y-auto bg-surface-bright border border-outline rounded-lg shadow-xl py-1 text-xs">

        <div x-show="isLoading" class="px-4 py-4 text-center text-xs text-on-surface-variant/70">
            <span class="inline-flex items-center gap-1.5 font-bold text-primary">
                <svg class="animate-spin h-3.5 w-3.5 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                Mencari data santri...
            </span>
        </div>

        <template x-for="item in options" :key="item.id">
            <div @click="select(item)"
                 class="px-3.5 py-2.5 flex items-center justify-between cursor-pointer transition hover:bg-surface-dim"
                 :class="String(selectedId) === String(item.id) ? 'bg-primary/10 text-primary font-bold border-l-2 border-primary' : 'text-primary'">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-7 h-7 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold text-xs shrink-0 border border-primary/20" x-text="item.nama ? item.nama.substring(0, 1).toUpperCase() : 'S'"></div>
                    <div class="truncate">
                        <div class="font-extrabold text-sm truncate" x-text="item.nama"></div>
                        <div class="text-xs font-mono text-secondary-dark" x-show="item.nis" x-text="'NIS: ' + item.nis"></div>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0 ml-2">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-primary/10 text-primary border border-primary/20"
                          x-show="item.kelas" x-text="'KMI ' + (item.kelas?.nama || item.kelas)"></span>
                    <x-heroicon-o-check x-show="String(selectedId) === String(item.id)" class="w-4 h-4 text-primary" />
                </div>
            </div>
        </template>

        <div x-show="!isLoading && search.trim().length > 0 && search.trim().length < 2" class="px-4 py-4 text-center text-xs text-on-surface-variant/70 font-medium">
            Ketik minimal 2 karakter untuk mencari...
        </div>

        <div x-show="!isLoading && search.trim().length >= 2 && options.length === 0" class="px-4 py-6 text-center text-on-surface-variant/70">
            <x-heroicon-o-user-minus class="w-6 h-6 mx-auto mb-1 text-primary/40" />
            <p class="text-xs font-bold text-primary">Santri tidak ditemukan</p>
        </div>

        <div x-show="!isLoading && search.trim().length === 0 && options.length === 0" class="px-4 py-4 text-center text-xs text-on-surface-variant/70 font-medium">
            Ketik nama santri atau NIS untuk mencari...
        </div>
    </div>
</div>
