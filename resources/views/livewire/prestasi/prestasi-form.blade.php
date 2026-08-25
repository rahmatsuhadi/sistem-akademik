<div>
    {{-- Header / Breadcrumb --}}
    <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs px-5 sm:px-6 py-5 sm:py-6 mb-6">
        <div class="flex items-center gap-2 text-sm font-semibold text-on-surface-variant">
            @if ($redirectSantriId)
                <a href="{{ route('santri.show', $redirectSantriId) }}" wire:navigate class="inline-flex items-center gap-1 hover:text-primary transition">
                    <x-heroicon-o-arrow-left class="w-4 h-4" />
                    Profil Santri
                </a>
            @else
                <a href="{{ route('prestasi.index') }}" wire:navigate class="inline-flex items-center gap-1 hover:text-primary transition">
                    <x-heroicon-o-arrow-left class="w-4 h-4" />
                    Data Prestasi
                </a>
            @endif
            <span class="text-outline">/</span>
            <span class="text-primary">{{ $isEdit ? 'Edit' : 'Tambah' }} Prestasi</span>
        </div>
        <div class="flex items-center gap-4 mt-3">
            <div>
                <h2 class="text-xl sm:text-lg font-extrabold text-on-surface tracking-tight">
                    {{ $isEdit ? 'Ubah Data Prestasi' : 'Catat Prestasi Baru' }}
                </h2>
                <p class="text-sm text-on-surface-variant font-medium mt-0.5">Masukkan rincian prestasi dan dokumen sertifikat/piagam santri.</p>
            </div>
        </div>
    </div>

    <form wire:submit="save" class="space-y-6">
        <section class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs overflow-hidden">
            <div class="px-6 py-4 bg-surface-container/60 border-b border-outline-variant/15 flex items-center gap-2.5">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-sm ">
                    <x-heroicon-o-trophy class="w-5 h-5" />
                </span>
                <div>
                    <h3 class="text-base font-extrabold text-on-surface">Informasi Prestasi</h3>
                    <p class="text-sm font-medium text-on-surface-variant">Detail capaian santri</p>
                </div>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- Searchable Combobox Santri --}}
                <div class="md:col-span-2"
                     x-data="{
                         open: false,
                         search: '',
                         selectedId: @entangle('form.santri_id'),
                         options: {{ Js::from($santriOptions) }},
                         get selectedSantri() {
                             return this.options.find(s => String(s.id) === String(this.selectedId)) || null;
                         },
                         get filteredOptions() {
                             if (!this.search.trim()) {
                                 return this.options;
                             }
                             const query = this.search.toLowerCase();
                             return this.options.filter(s => 
                                 s.nama.toLowerCase().includes(query) ||
                                 (s.nis && s.nis.toLowerCase().includes(query)) ||
                                 ('kmi ' + s.kelas_kmi).toLowerCase().includes(query)
                             );
                         },
                         select(item) {
                             this.selectedId = item.id;
                             this.open = false;
                             this.search = '';
                         },
                         clear() {
                             this.selectedId = '';
                             this.search = '';
                             this.$nextTick(() => {
                                 this.$refs.searchInput.focus();
                             });
                         }
                     }"
                     @click.outside="open = false"
                     class="relative">
                    <x-input-label for="santri_id" value="Santri yang Meraih Prestasi" :required="true" />
                    
                    {{-- Selected Box / Search Input Trigger --}}
                    <div class="mt-1 relative">
                        <template x-if="selectedSantri && !open">
                            <div @click="open = true; $nextTick(() => $refs.searchInput.focus())"
                                 class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-lg border bg-surface-container-lowest border-outline-variant/60 cursor-pointer hover:border-primary transition group">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-8 h-8 rounded-full bg-primary-fixed text-primary flex items-center justify-center font-bold text-xs shrink-0">
                                        <span x-text="selectedSantri.nama.substring(0, 2).toUpperCase()"></span>
                                    </div>
                                    <div class="truncate">
                                        <span class="text-sm font-extrabold text-on-surface" x-text="selectedSantri.nama"></span>
                                        <span class="text-xs text-outline ml-2 font-medium" x-show="selectedSantri.nis" x-text="'NIS: ' + selectedSantri.nis"></span>
                                    </div>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-sm text-[11px] font-bold bg-primary-fixed/30 text-on-primary-fixed-variant shrink-0"
                                          x-text="'KMI ' + selectedSantri.kelas_kmi"></span>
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

                        <template x-if="!selectedSantri || open">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-outline">
                                    <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                                </div>
                                <input type="text"
                                       x-ref="searchInput"
                                       x-model="search"
                                       @focus="open = true"
                                       @keydown.escape="open = false"
                                       placeholder="Ketik untuk mencari nama santri, NIS, atau kelas..."
                                       class="w-full pl-10 pr-10 py-2.5 rounded-lg text-sm font-medium border bg-surface-container-lowest border-outline-variant/60 text-on-surface placeholder:text-outline focus:border-primary focus:ring-2 focus:ring-primary-container/30 outline-none transition {{ $errors->has('form.santri_id') ? 'border-error ring-1 ring-error' : '' }}">
                                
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
                        
                        <template x-for="item in filteredOptions" :key="item.id">
                            <div @click="select(item)"
                                 class="px-3.5 py-2.5 flex items-center justify-between cursor-pointer transition hover:bg-surface-container-low"
                                 :class="String(selectedId) === String(item.id) ? 'bg-primary/10 text-primary font-bold' : 'text-on-surface'">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-7 h-7 rounded-full bg-surface-container text-primary flex items-center justify-center font-bold text-xs shrink-0"
                                         :class="String(selectedId) === String(item.id) ? 'bg-primary text-on-primary' : ''">
                                        <span x-text="item.nama.substring(0, 2).toUpperCase()"></span>
                                    </div>
                                    <div class="truncate">
                                        <div class="font-extrabold text-sm truncate" x-text="item.nama"></div>
                                        <div class="text-xs font-semibold text-outline" x-show="item.nis" x-text="'NIS: ' + item.nis"></div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0 ml-2">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-sm text-xs font-bold bg-primary-fixed/30 text-on-primary-fixed-variant"
                                          x-text="'KMI ' + item.kelas_kmi"></span>
                                    <x-heroicon-o-check x-show="String(selectedId) === String(item.id)" class="w-4 h-4 text-primary" />
                                </div>
                            </div>
                        </template>

                        <div x-show="filteredOptions.length === 0" class="px-4 py-6 text-center text-outline">
                            <x-heroicon-o-user-minus class="w-6 h-6 mx-auto mb-1 stroke-1" />
                            <p class="text-xs font-semibold">Santri tidak ditemukan</p>
                        </div>
                    </div>

                    <x-input-error :messages="$errors->get('form.santri_id')" class="mt-2" />
                </div>

                {{-- Tanggal Prestasi --}}
                <div>
                    <x-input-label for="tanggal" value="Tanggal Pencapaian" :required="true" />
                    <x-input id="tanggal" wire:model="form.tanggal" type="date"
                             :error="$errors->has('form.tanggal')" required />
                    <x-input-error :messages="$errors->get('form.tanggal')" class="mt-2" />
                </div>

                {{-- Nama / Judul Prestasi --}}
                <div>
                    <x-input-label for="prestasi" value="Nama / Judul Prestasi" :required="true" />
                    <x-input id="prestasi" wire:model="form.prestasi" type="text" placeholder="Contoh: Juara 1 Musabaqah Hifdzil Qur'an 10 Juz"
                             :error="$errors->has('form.prestasi')" required />
                    <x-input-error :messages="$errors->get('form.prestasi')" class="mt-2" />
                </div>

                {{-- Keterangan / Deskripsi --}}
                <div class="md:col-span-2">
                    <x-input-label for="keterangan" value="Keterangan Tambahan / Penyelenggara" />
                    <textarea id="keterangan" wire:model="form.keterangan" rows="3" placeholder="Contoh: Tingkat Kabupaten/Nasional diselenggarakan oleh Kemenag..."
                              class="w-full px-3.5 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 outline-none border bg-surface-container-lowest border-outline-variant/60 text-on-surface placeholder:text-outline focus:border-primary focus:ring-2 focus:ring-primary-container/30 {{ $errors->has('form.keterangan') ? 'border-error focus:border-error focus:ring-error/20' : 'hover:border-outline' }}"></textarea>
                    <x-input-error :messages="$errors->get('form.keterangan')" class="mt-2" />
                </div>

                {{-- Upload Dokumen / Piagam Sertifikat (Support PDF, JPG, PNG) --}}
                <div class="md:col-span-2"
                     x-data="{ isDropping: false }">
                    <x-input-label for="dokumenUpload" value="Dokumen Piagam / Sertifikat / Bukti Prestasi (PDF, JPG, PNG)" />
                    <p class="text-xs text-on-surface-variant/80 font-medium mb-3 mt-0.5">Format didukung: PDF, JPG, atau PNG. Maksimal 5MB.</p>
                    
                    {{-- Box File Terpilih / File Lama --}}
                    @if ($dokumenUpload)
                        @php
                            $isPdf = in_array(strtolower($dokumenUpload->getClientOriginalExtension()), ['pdf']);
                            $isImage = in_array(strtolower($dokumenUpload->getClientOriginalExtension()), ['jpg', 'jpeg', 'png']);
                        @endphp
                        <div class="p-4 rounded-xl border border-primary/30 bg-primary/5 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                @if ($isPdf)
                                    <div class="w-12 h-12 rounded-lg bg-error-container text-error flex items-center justify-center shrink-0">
                                        <x-heroicon-o-document-text class="w-6 h-6" />
                                    </div>
                                @elseif ($isImage)
                                    <div class="w-12 h-12 rounded-lg bg-surface-container overflow-hidden shrink-0 border border-outline-variant/20">
                                        <img src="{{ $dokumenUpload->temporaryUrl() }}" class="w-full h-full object-cover" alt="Preview">
                                    </div>
                                @else
                                    <div class="w-12 h-12 rounded-lg bg-secondary-fixed text-secondary flex items-center justify-center shrink-0">
                                        <x-heroicon-o-paper-clip class="w-6 h-6" />
                                    </div>
                                @endif
                                <div class="truncate">
                                    <div class="text-sm font-bold text-on-surface truncate">{{ $dokumenUpload->getClientOriginalName() }}</div>
                                    <div class="text-xs font-semibold text-primary mt-0.5">
                                        {{ number_format($dokumenUpload->getSize() / 1024, 1) }} KB &bull; Siap diupload
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <label for="dokumenUpload" class="cursor-pointer">
                                    <x-button type="button" variant="outline" size="sm" onclick="document.getElementById('dokumenUpload').click()">
                                        Ganti File
                                    </x-button>
                                </label>
                                <button type="button" wire:click="removeDokumenUpload" title="Batal upload"
                                        class="p-2 rounded-lg text-outline hover:text-error hover:bg-surface-container transition">
                                    <x-heroicon-o-trash class="w-4 h-4" />
                                </button>
                            </div>
                        </div>
                    @elseif ($dokumenLama)
                        @php
                            $isOldPdf = str_ends_with(strtolower($dokumenLama), '.pdf');
                            $dokumenUrl = $prestasiId ? route('prestasi.dokumen', $prestasiId) : asset('storage/' . $dokumenLama);
                        @endphp
                        <div class="p-4 rounded-xl border border-outline-variant/20 bg-surface-container-low/60 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                @if ($isOldPdf)
                                    <div class="w-12 h-12 rounded-lg bg-error-container/60 text-error flex items-center justify-center shrink-0">
                                        <x-heroicon-o-document-text class="w-6 h-6" />
                                    </div>
                                @else
                                    <div class="w-12 h-12 rounded-lg bg-surface-container overflow-hidden shrink-0 border border-outline-variant/20">
                                        <img src="{{ $dokumenUrl }}" class="w-full h-full object-cover" alt="File saat ini">
                                    </div>
                                @endif
                                <div class="truncate">
                                    <div class="text-sm font-bold text-on-surface truncate">Dokumen Tersimpan Saat Ini</div>
                                    <a href="{{ $dokumenUrl }}" target="_blank" class="text-xs font-semibold text-primary hover:underline inline-flex items-center gap-1 mt-0.5">
                                        Lihat Dokumen
                                        <x-heroicon-o-arrow-top-right-on-square class="w-3.5 h-3.5" />
                                    </a>
                                </div>
                            </div>
                            <label for="dokumenUpload" class="cursor-pointer">
                                <x-button type="button" variant="outline" size="sm" onclick="document.getElementById('dokumenUpload').click()">
                                    <x-heroicon-o-arrow-up-tray class="w-4 h-4" />
                                    Ganti Dokumen
                                </x-button>
                            </label>
                        </div>
                    @endif

                    {{-- Upload Dropzone Input --}}
                    <div class="mt-2.5" x-show="!$wire.dokumenUpload">
                        <label for="dokumenUpload"
                               @dragover.prevent="isDropping = true"
                               @dragleave.prevent="isDropping = false"
                               @drop.prevent="isDropping = false; $refs.fileInput.files = $event.dataTransfer.files; $refs.fileInput.dispatchEvent(new Event('change', { bubbles: true }))"
                               class="w-full p-6 rounded-xl border-2 border-dashed transition-all flex flex-col items-center justify-center text-center cursor-pointer select-none"
                               :class="isDropping ? 'border-primary bg-primary/5' : 'border-outline-variant/50 hover:border-primary/60 bg-surface-container-low/40 hover:bg-surface-container-low/80'">
                            
                            <div class="w-12 h-12 rounded-full bg-surface-container text-primary flex items-center justify-center mb-3 shadow-xs">
                                <x-heroicon-o-arrow-up-tray class="w-6 h-6" />
                            </div>
                            
                            <div class="text-sm font-bold text-on-surface">
                                <span class="text-primary hover:underline">Pilih dokumen / sertifikat</span> atau seret file ke sini
                            </div>
                            <p class="text-xs text-outline mt-1 font-medium">Format: PDF, JPG, atau PNG (Maksimal 5MB)</p>
                        </label>
                    </div>

                    <input id="dokumenUpload"
                           x-ref="fileInput"
                           type="file"
                           wire:model="dokumenUpload"
                           accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                           class="sr-only">

                    {{-- Loading State --}}
                    <div wire:loading wire:target="dokumenUpload" class="mt-2 flex items-center gap-2 text-xs font-semibold text-primary">
                        <svg class="animate-spin h-4 w-4 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span>Sedang memproses dokumen...</span>
                    </div>

                    @error('dokumenUpload') <x-input-error :messages="$errors->get('dokumenUpload')" class="mt-2" /> @enderror
                </div>
            </div>
        </section>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ $redirectSantriId ? route('santri.show', $redirectSantriId) : route('prestasi.index') }}" wire:navigate>
                <x-button variant="ghost" size="lg">Batal</x-button>
            </a>
            <x-button variant="primary" size="lg" type="submit" wire:loading.attr="disabled">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Prestasi' }}
            </x-button>
        </div>
    </form>
</div>
