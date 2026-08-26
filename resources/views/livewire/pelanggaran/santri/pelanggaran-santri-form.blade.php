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
                    <a href="{{ route('pelanggaran-santri.index') }}" wire:navigate class="text-xs font-bold uppercase tracking-widest text-secondary-dark font-mono hover:underline flex items-center gap-1">
                        <x-heroicon-o-chevron-left class="w-3.5 h-3.5" />
                        Data Pelanggaran
                    </a>
                @endif
                <span class="text-on-surface-variant/50">/</span>
                <span class="text-xs font-bold uppercase tracking-widest text-primary font-mono">{{ $isEdit ? 'Edit Data' : 'Catat Baru' }}</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-black text-primary tracking-tight mt-0.5">
                {{ $isEdit ? 'Ubah Data Pelanggaran Santri' : 'Formulir Pelanggaran Santri' }}
            </h2>
        </div>

        <!-- Quick Back Button -->
        <div class="self-start sm:self-auto">
            <x-button variant="outline" size="sm" :href="$redirectSantriId ? route('santri.show', $redirectSantriId) : route('pelanggaran-santri.index')" wire:navigate>
                <x-heroicon-o-arrow-left class="w-4 h-4 text-secondary-dark" />
                <span>Kembali</span>
            </x-button>
        </div>
    </div>

    <!-- Main Form -->
    <form wire:submit="save" class="space-y-8">
        
        <!-- Section: Informasi Pelanggaran -->
        <div class="bg-white border border-outline shadow-sm p-6 space-y-6 rounded-lg">
            <div class="border-b border-outline pb-3">
                <h3 class="text-base font-extrabold text-primary tracking-tight flex items-center gap-2">
                    <span class="w-2.5 h-2.5 bg-red-600 rounded-full"></span>
                    Informasi & Catatan Pelanggaran
                </h3>
                <p class="text-xs text-on-surface-variant/80 mt-0.5">Lengkapi rincian kedisiplinan dan bukti foto dokumen pendukung</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- Searchable Combobox Santri Component -->
                <div class="md:col-span-2">
                    <livewire:components.santri-select 
                        wire:model.live="form.santri_id" 
                        label="Santri yang Melanggar"
                        :required="true"
                    />
                    <x-input-error :messages="$errors->get('form.santri_id')" class="mt-2" />
                </div>

                <!-- Tanggal Pelanggaran -->
                <div>
                    <x-input-label for="tanggal" value="Tanggal Pelanggaran" :required="true" />
                    <x-input id="tanggal" wire:model="form.tanggal" type="date"
                             :error="$errors->has('form.tanggal')" required />
                    <x-input-error :messages="$errors->get('form.tanggal')" class="mt-2" />
                </div>

                <!-- Nama / Bentuk Pelanggaran -->
                <div>
                    <x-input-label for="pelanggaran" value="Nama / Bentuk Pelanggaran" :required="true" />
                    <x-input id="pelanggaran" wire:model="form.pelanggaran" type="text" placeholder="Terlambat Masuk Kelas / Tidak Membawa Kitab"
                             :error="$errors->has('form.pelanggaran')" required />
                    <x-input-error :messages="$errors->get('form.pelanggaran')" class="mt-2" />
                </div>

                <!-- Keterangan / Deskripsi -->
                <div class="md:col-span-2">
                    <x-input-label for="keterangan" value="Keterangan Tambahan / Tindak Lanjut" />
                    <x-textarea id="keterangan" wire:model="form.keterangan" rows="3" placeholder="Telah diberikan peringatan lisan dan tugas hafalan..."
                                :error="$errors->has('form.keterangan')" />
                    <x-input-error :messages="$errors->get('form.keterangan')" class="mt-2" />
                </div>

                <!-- Upload Foto / Dokumen -->
                <div class="md:col-span-2 space-y-3" x-data="{ isDropping: false }">
                    <x-input-label for="dokumenUpload" value="Foto Bukti Dokumen Pelanggaran (JPG, PNG)" />
                    
                    <!-- Preview File Upload Terpilih -->
                    @if ($dokumenUpload)
                        <div class="p-4 rounded-lg border border-secondary/40 bg-surface-bright flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-14 h-14 rounded bg-surface border border-outline overflow-hidden shrink-0">
                                    <img src="{{ $dokumenUpload->temporaryUrl() }}" class="w-full h-full object-cover" alt="Preview Bukti">
                                </div>
                                <div class="truncate">
                                    <div class="text-xs font-bold text-primary truncate">{{ $dokumenUpload->getClientOriginalName() }}</div>
                                    <div class="text-[11px] font-mono text-secondary-dark mt-0.5">
                                        {{ number_format($dokumenUpload->getSize() / 1024, 1) }} KB &bull; Siap diunggah
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <x-button type="button" variant="outline" size="sm" onclick="document.getElementById('dokumenUpload').click()">
                                    Ganti Foto
                                </x-button>
                                <button type="button" wire:click="removeDokumenUpload" title="Batal upload"
                                        class="p-2 rounded text-red-600 hover:bg-red-50 transition cursor-pointer">
                                    <x-heroicon-o-trash class="w-4 h-4" />
                                </button>
                            </div>
                        </div>
                    @elseif ($dokumenLama)
                        @php
                            $dokumenUrl = $pelanggaranId ? route('pelanggaran-santri.dokumen', $pelanggaranId) : asset('storage/' . $dokumenLama);
                        @endphp
                        <div class="p-4 rounded-lg border border-outline bg-surface-bright flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-14 h-14 rounded bg-surface border border-outline overflow-hidden shrink-0">
                                    <img src="{{ $dokumenUrl }}" class="w-full h-full object-cover" alt="Foto saat ini">
                                </div>
                                <div class="truncate">
                                    <div class="text-xs font-bold text-primary truncate">Foto Bukti Tersimpan</div>
                                    <a href="{{ $dokumenUrl }}" target="_blank" class="text-[11px] font-bold text-secondary-dark hover:underline inline-flex items-center gap-1 mt-0.5">
                                        Lihat Foto Penuh
                                        <x-heroicon-o-arrow-top-right-on-square class="w-3 h-3" />
                                    </a>
                                </div>
                            </div>
                            <x-button type="button" variant="outline" size="sm" onclick="document.getElementById('dokumenUpload').click()">
                                <x-heroicon-o-arrow-up-tray class="w-4 h-4 text-secondary-dark" />
                                Ganti Foto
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
                                <span class="text-secondary-dark hover:underline">Pilih berkas foto</span> atau seret berkas ke sini
                            </p>
                            <p class="text-[11px] text-on-surface-variant/70 mt-0.5">Format: JPG, PNG (Maksimal 5MB)</p>
                        </label>
                    </div>

                    <input id="dokumenUpload"
                           x-ref="fileInput"
                           type="file"
                           wire:model="dokumenUpload"
                           accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                           class="sr-only">

                    <!-- Loading State -->
                    <div wire:loading wire:target="dokumenUpload" class="flex items-center gap-2 text-xs font-bold text-primary">
                        <svg class="animate-spin h-4 w-4 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span>Sedang mengunggah foto...</span>
                    </div>

                    @error('dokumenUpload') <x-input-error :messages="$errors->get('dokumenUpload')" class="mt-2" /> @enderror
                </div>

            </div>
        </div>

        <!-- Form Actions Bar -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-outline">
            <x-button variant="outline" size="md" :href="$redirectSantriId ? route('santri.show', $redirectSantriId) : route('pelanggaran-santri.index')" wire:navigate>
                Batal
            </x-button>
            <x-button variant="primary" size="md" type="submit" wire:loading.attr="disabled">
                <x-heroicon-o-check class="w-4 h-4" />
                <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pelanggaran' }}</span>
            </x-button>
        </div>

    </form>
</div>
