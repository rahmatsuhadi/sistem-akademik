<div class="max-w-4xl mx-auto space-y-6">

    <!-- Top Sub-Header & Navigation -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b-2 border-primary">
        <div>
            <div class="flex items-center gap-2">
                @if ($redirectSantriId)
                    <a href="{{ route('santri.show', $redirectSantriId) }}" wire:navigate class="text-xs font-bold uppercase tracking-widest text-secondary-dark font-mono hover:underline flex items-center gap-1">
                        <x-heroicon-o-chevron-left class="w-3.5 h-3.5" />
                        Profil Santri
                    </a>
                @else
                    <a href="{{ route('prestasi.index') }}" wire:navigate class="text-xs font-bold uppercase tracking-widest text-secondary-dark font-mono hover:underline flex items-center gap-1">
                        <x-heroicon-o-chevron-left class="w-3.5 h-3.5" />
                        Data Prestasi
                    </a>
                @endif
                <span class="text-on-surface-variant/50">/</span>
                <span class="text-xs font-bold uppercase tracking-widest text-primary font-mono">{{ $isEdit ? 'Edit Data' : 'Catat Baru' }}</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-black text-primary tracking-tight mt-0.5">
                {{ $isEdit ? 'Ubah Data Prestasi Santri' : 'Formulir Prestasi Santri' }}
            </h2>
        </div>

        <!-- Quick Back Button -->
        <div class="self-start sm:self-auto">
            <x-button variant="outline" size="sm" :href="$redirectSantriId ? route('santri.show', $redirectSantriId) : route('prestasi.index')" wire:navigate>
                <x-heroicon-o-arrow-left class="w-4 h-4 text-secondary-dark" />
                <span>Kembali</span>
            </x-button>
        </div>
    </div>

    <!-- Main Form -->
    <form wire:submit="save" class="space-y-8">
        
        <!-- Section: Informasi Prestasi -->
        <div class="bg-white border border-outline shadow-sm p-6 space-y-6 rounded-lg">
            <div class="border-b border-outline pb-3">
                <h3 class="text-base font-extrabold text-primary tracking-tight flex items-center gap-2">
                    <span class="w-2.5 h-2.5 bg-secondary rounded-full"></span>
                    Informasi & Capaian Prestasi
                </h3>
                <p class="text-xs text-on-surface-variant/80 mt-0.5">Lengkapi rincian kejuaraan/penghargaan dan unggah piagam sertifikat pendukung</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- Searchable Combobox Santri Component -->
                <div class="md:col-span-2">
                    <livewire:components.santri-select 
                        wire:model.live="form.santri_id" 
                        label="Santri yang Meraih Prestasi"
                        :required="true"
                    />
                    <x-input-error :messages="$errors->get('form.santri_id')" class="mt-2" />
                </div>

                <!-- Tanggal Pencapaian -->
                <div>
                    <x-input-label for="tanggal" value="Tanggal Pencapaian" :required="true" />
                    <x-input id="tanggal" wire:model="form.tanggal" type="date"
                             :error="$errors->has('form.tanggal')" required />
                    <x-input-error :messages="$errors->get('form.tanggal')" class="mt-2" />
                </div>

                <!-- Nama / Judul Prestasi -->
                <div>
                    <x-input-label for="prestasi" value="Nama / Judul Prestasi" :required="true" />
                    <x-input id="prestasi" wire:model="form.prestasi" type="text" placeholder="Contoh: Juara 1 Musabaqah Hifdzil Qur'an 10 Juz"
                             :error="$errors->has('form.prestasi')" required />
                    <x-input-error :messages="$errors->get('form.prestasi')" class="mt-2" />
                </div>

                <!-- Keterangan / Deskripsi -->
                <div class="md:col-span-2">
                    <x-input-label for="keterangan" value="Keterangan Tambahan / Penyelenggara" />
                    <x-textarea id="keterangan" wire:model="form.keterangan" rows="3" placeholder="Contoh: Tingkat Kabupaten/Nasional diselenggarakan oleh Kemenag..."
                                :error="$errors->has('form.keterangan')" />
                    <x-input-error :messages="$errors->get('form.keterangan')" class="mt-2" />
                </div>

                <!-- Upload Dokumen / Sertifikat -->
                <div class="md:col-span-2 space-y-3" x-data="{ isDropping: false }">
                    <x-input-label for="dokumenUpload" value="Dokumen Piagam / Sertifikat / Bukti (PDF, JPG, PNG)" />
                    
                    <!-- Preview File Upload Terpilih -->
                    @if ($dokumenUpload)
                        @php
                            $isPdf = in_array(strtolower($dokumenUpload->getClientOriginalExtension()), ['pdf']);
                            $isImage = in_array(strtolower($dokumenUpload->getClientOriginalExtension()), ['jpg', 'jpeg', 'png']);
                        @endphp
                        <div class="p-4 rounded-lg border border-secondary/40 bg-surface-bright flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                @if ($isPdf)
                                    <div class="w-12 h-12 rounded bg-red-100 text-red-700 flex items-center justify-center shrink-0 font-bold border border-red-200">
                                        <x-heroicon-o-document-text class="w-6 h-6" />
                                    </div>
                                @elseif ($isImage)
                                    <div class="w-12 h-12 rounded bg-surface border border-outline overflow-hidden shrink-0">
                                        <img src="{{ $dokumenUpload->temporaryUrl() }}" class="w-full h-full object-cover" alt="Preview">
                                    </div>
                                @else
                                    <div class="w-12 h-12 rounded bg-primary/10 text-primary flex items-center justify-center shrink-0">
                                        <x-heroicon-o-paper-clip class="w-6 h-6" />
                                    </div>
                                @endif
                                <div class="truncate">
                                    <div class="text-xs font-bold text-primary truncate">{{ $dokumenUpload->getClientOriginalName() }}</div>
                                    <div class="text-[11px] font-mono text-secondary-dark mt-0.5">
                                        {{ number_format($dokumenUpload->getSize() / 1024, 1) }} KB &bull; Siap diunggah
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <x-button type="button" variant="outline" size="sm" onclick="document.getElementById('dokumenUpload').click()">
                                    Ganti Berkas
                                </x-button>
                                <button type="button" wire:click="removeDokumenUpload" title="Batal upload"
                                        class="p-2 rounded text-red-600 hover:bg-red-50 transition cursor-pointer">
                                    <x-heroicon-o-trash class="w-4 h-4" />
                                </button>
                            </div>
                        </div>
                    @elseif ($dokumenLama)
                        @php
                            $isOldPdf = str_ends_with(strtolower($dokumenLama), '.pdf');
                            $dokumenUrl = $prestasiId ? route('prestasi.dokumen', $prestasiId) : asset('storage/' . $dokumenLama);
                        @endphp
                        <div class="p-4 rounded-lg border border-outline bg-surface-bright flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                @if ($isOldPdf)
                                    <div class="w-12 h-12 rounded bg-red-100 text-red-700 flex items-center justify-center shrink-0 border border-red-200">
                                        <x-heroicon-o-document-text class="w-6 h-6" />
                                    </div>
                                @else
                                    <div class="w-12 h-12 rounded bg-surface border border-outline overflow-hidden shrink-0">
                                        <img src="{{ $dokumenUrl }}" class="w-full h-full object-cover" alt="Berkas saat ini">
                                    </div>
                                @endif
                                <div class="truncate">
                                    <div class="text-xs font-bold text-primary truncate">Dokumen Tersimpan Saat Ini</div>
                                    <a href="{{ $dokumenUrl }}" target="_blank" class="text-[11px] font-bold text-secondary-dark hover:underline inline-flex items-center gap-1 mt-0.5">
                                        Lihat Dokumen
                                        <x-heroicon-o-arrow-top-right-on-square class="w-3 h-3" />
                                    </a>
                                </div>
                            </div>
                            <x-button type="button" variant="outline" size="sm" onclick="document.getElementById('dokumenUpload').click()">
                                <x-heroicon-o-arrow-up-tray class="w-4 h-4 text-secondary-dark" />
                                Ganti Berkas
                            </x-button>
                        </div>
                    @endif

                    <!-- Upload Dropzone Input -->
                    <div x-show="!$wire.dokumenUpload">
                        <label for="dokumenUpload"
                               @dragover.prevent="isDropping = true"
                               @dragleave.prevent="isDropping = false"
                               @drop.prevent="isDropping = false; $refs.fileInput.files = $event.dataTransfer.files; $refs.fileInput.dispatchEvent(new Event('change', { bubbles: true }))"
                               class="w-full p-6 rounded-lg border-2 border-dashed transition flex flex-col items-center justify-center text-center cursor-pointer select-none"
                               :class="isDropping ? 'border-primary bg-primary/5' : 'border-outline bg-surface-bright hover:border-secondary/60 hover:bg-surface'">
                            
                            <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center mb-2">
                                <x-heroicon-o-cloud-arrow-up class="w-5 h-5 text-secondary-dark" />
                            </div>
                            
                            <p class="text-xs font-bold text-primary">
                                <span class="text-secondary-dark hover:underline">Pilih berkas sertifikat/piagam</span> atau seret berkas ke sini
                            </p>
                            <p class="text-[11px] text-on-surface-variant/70 mt-0.5">Format: PDF, JPG, PNG (Maksimal 5MB)</p>
                        </label>
                    </div>

                    <input id="dokumenUpload"
                           x-ref="fileInput"
                           type="file"
                           wire:model="dokumenUpload"
                           accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                           class="sr-only">

                    <!-- Loading State -->
                    <div wire:loading wire:target="dokumenUpload" class="flex items-center gap-2 text-xs font-bold text-primary">
                        <svg class="animate-spin h-4 w-4 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span>Sedang mengunggah berkas...</span>
                    </div>

                    @error('dokumenUpload') <x-input-error :messages="$errors->get('dokumenUpload')" class="mt-2" /> @enderror
                </div>

            </div>
        </div>

        <!-- Form Actions Bar -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-outline">
            <x-button variant="outline" size="md" :href="$redirectSantriId ? route('santri.show', $redirectSantriId) : route('prestasi.index')" wire:navigate>
                Batal
            </x-button>
            <x-button variant="primary" size="md" type="submit" wire:loading.attr="disabled">
                <x-heroicon-o-check class="w-4 h-4" />
                <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Prestasi' }}</span>
            </x-button>
        </div>

    </form>
</div>
