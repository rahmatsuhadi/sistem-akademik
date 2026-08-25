<div>
    <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs px-5 sm:px-6 py-5 sm:py-6 mb-6">
        <div class="flex items-center gap-2 text-sm font-semibold text-on-surface-variant">
            <a href="{{ route('santri.index') }}" wire:navigate class="inline-flex items-center gap-1 hover:text-primary transition">
                <x-heroicon-o-arrow-left class="w-4 h-4" />
                Data Santri
            </a>
            <span class="text-outline">/</span>
            <span class="text-primary">{{ $isEdit ? 'Edit' : 'Tambah' }} Santri</span>
        </div>
        <div class="flex items-center gap-4 mt-3">
            {{-- <div class="w-12 h-12 rounded-sm bg-primary-fixed/25 text-primary flex items-center justify-center shrink-0">
                <x-heroicon-o-user class="w-6 h-6" />
            </div> --}}
            <div>
                <h2 class="text-xl sm:text-lg font-extrabold text-on-surface tracking-tight">
                    {{ $isEdit ? 'Ubah Data Santri' : 'Tambah Santri Baru' }}
                </h2>
                <p class="text-sm text-on-surface-variant font-medium mt-0.5">Lengkapi biodata dan informasi kelas santri.</p>
            </div>
        </div>
    </div>

    <form wire:submit="save" class="space-y-6">
        <section class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs overflow-hidden">
            <div class="px-6 py-4 bg-surface-container/60 border-b border-outline-variant/15 flex items-center gap-2.5">
                <span class="inline-flex items-center justify-center w-8 h-8  text-primary">
                    <x-heroicon-o-user class="w-6 h-6" />
                </span>
                <div>
                    <h3 class="text-base font-extrabold text-on-surface">Informasi Pribadi</h3>
                    <p class="text-sm font-medium text-on-surface-variant">Identitas dasar santri</p>
                </div>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <x-input-label for="nis" value="NIS (Nomor Induk Santri)" />
                    <x-input id="nis" wire:model="form.nis" type="text" placeholder="202601001"
                             :error="$errors->has('form.nis')"  />
                    <x-input-error :messages="$errors->get('form.nis')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="nama" value="Nama Lengkap" :required="true" />
                    <x-input id="nama" wire:model="form.nama" type="text" placeholder="Ahmad Rivaldi"
                             :error="$errors->has('form.nama')" required />
                    <x-input-error :messages="$errors->get('form.nama')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="tempat_lahir" value="Tempat Lahir" :required="true" />
                    <x-input id="tempat_lahir" wire:model="form.tempat_lahir" type="text" placeholder="Bantul"
                             :error="$errors->has('form.tempat_lahir')" required />
                    <x-input-error :messages="$errors->get('form.tempat_lahir')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="tanggal_lahir" value="Tanggal Lahir" :required="true" />
                    <x-input id="tanggal_lahir" wire:model="form.tanggal_lahir" type="date"
                             :error="$errors->has('form.tanggal_lahir')" required />
                    <x-input-error :messages="$errors->get('form.tanggal_lahir')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="nama_orang_tua" value="Nama Orang Tua / Wali" />
                    <x-input id="nama_orang_tua" wire:model="form.nama_orang_tua" type="text" placeholder="Herman Herlambang"
                             :error="$errors->has('form.nama_orang_tua')" />
                    <x-input-error :messages="$errors->get('form.nama_orang_tua')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="nomor_telepon" value="Nomor Telepon / WhatsApp" />
                    <x-input id="nomor_telepon" wire:model="form.nomor_telepon" type="text" placeholder="081234567890"
                             :error="$errors->has('form.nomor_telepon')" />
                    <x-input-error :messages="$errors->get('form.nomor_telepon')" class="mt-2" />
                </div>

                <div class="md:col-span-2">
                    <x-input-label for="alamat" value="Alamat" :required="true" />
                    <textarea id="alamat" wire:model="form.alamat" rows="2" placeholder="Alamat lengkap tempat tinggal"
                              class="w-full px-3.5 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 outline-none border bg-surface-container-lowest border-outline-variant/60 text-on-surface placeholder:text-outline focus:border-primary focus:ring-2 focus:ring-primary-container/30 {{ $errors->has('form.alamat') ? 'border-error focus:border-error focus:ring-error/20' : 'hover:border-outline' }}" required></textarea>
                    <x-input-error :messages="$errors->get('form.alamat')" class="mt-2" />
                </div>

                <div class="md:col-span-2" x-data="imageCropper({ ratio: {{ $cropRatio }} })">
                    <x-input-label for="foto" value="Foto Santri (opsional)" />
                    <p class="text-xs text-on-surface-variant/80 font-medium mb-3 mt-0.5">Format: {{ strtoupper(implode(', ', $allowedExtensions)) }}. Maks {{ $maxFileSize / 1024 }}MB.</p>
                    <div class="flex items-center gap-4">
                        <div class="w-32 h-32 rounded-sm bg-surface-container flex items-center justify-center text-on-surface-variant shrink-0 overflow-hidden">
                            @if ($fotoUpload)
                                <img src="{{ $fotoUpload->temporaryUrl() }}" class="w-full h-full object-cover" alt="Pratinjau foto santri">
                            @elseif ($fotoLama)
                                <img src="{{ asset('storage/' . $fotoLama) }}" class="w-full h-full object-cover" alt="Pratinjau foto santri">
                            @else
                                <x-heroicon-o-user class="w-7 h-7" />
                            @endif
                        </div>
                        <div class="relative">
                            <x-button type="button" @click="openModal()" class="" variant="outline">
                                <x-heroicon-o-arrow-up-tray class="w-4 h-4" />
                                Pilih Foto
                            </x-button>
                            
                            <div wire:loading wire:target="fotoUpload" class="absolute inset-0 bg-surface/80 rounded-md flex items-center justify-center">
                                <svg class="animate-spin h-5 w-5 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            </div>
                        </div>
                    </div>
                    @error('fotoUpload') <x-input-error :messages="$errors->get('fotoUpload')" class="mt-2" /> @enderror

                    <template x-teleport="body">
                        <div x-show="showModal" x-cloak x-on:keydown.escape.window="closeModal()" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                            <div x-show="showModal"
                                x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                class="absolute inset-0 bg-on-surface/40" x-on:click="closeModal()"></div>

                            <div x-show="showModal"
                                x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                                class="relative w-full max-w-lg bg-surface-container-lowest rounded-lg shadow-xl p-5">
                                
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="text-base font-extrabold text-on-surface tracking-tight" x-text="imageUrl ? 'Sesuaikan Foto' : 'Upload Foto Santri'"></h3>
                                    <button @click="closeModal()" type="button" class="text-outline hover:text-on-surface p-1 rounded-lg hover:bg-surface-container transition">
                                        <x-heroicon-o-x-mark class="w-5 h-5" />
                                    </button>
                                </div>
                                
                                <div x-show="errorMessage" class="mb-4 p-3 rounded-lg bg-error-container/20 border border-error-container text-error text-xs font-semibold flex items-center gap-2">
                                    <x-heroicon-o-exclamation-triangle class="w-4 h-4 shrink-0" />
                                    <span x-text="errorMessage"></span>
                                </div>

                                <div x-show="!imageUrl">
                                    <label @dragover.prevent="dragOver = true"
                                           @dragleave.prevent="dragOver = false"
                                           @drop.prevent="dropFile"
                                           class="w-full h-56 rounded-lg border-2 border-dashed transition-all flex flex-col items-center justify-center text-center cursor-pointer select-none p-4"
                                           :class="dragOver ? 'border-primary bg-surface-container-high/60' : 'border-outline-variant/50 hover:border-primary/60 bg-surface-container-low/40 hover:bg-surface-container-low/80'">
                                        <div class="w-12 h-12 rounded-full bg-surface-container text-primary flex items-center justify-center mb-2.5 shadow-xs">
                                            <x-heroicon-o-cloud-arrow-up class="w-6 h-6" />
                                        </div>
                                        <p class="text-sm font-bold text-on-surface">Klik untuk pilih foto atau seret gambar ke sini</p>
                                        <p class="text-xs text-outline mt-1 font-medium">PNG, JPG, atau WEBP (Maks 2MB)</p>
                                        <input type="file" @change="selectFile" class="sr-only" accept="image/*">
                                    </label>
                                </div>

                                <div x-show="imageUrl" class="space-y-3">
                                    <div class="relative w-full h-72 bg-surface-container-low rounded-lg overflow-hidden flex items-center justify-center">
                                        <img x-ref="image" class="block max-w-full max-h-full" alt="">
                                    </div>
                                    <div class="flex justify-end">
                                        <label class="text-xs font-bold text-primary hover:underline cursor-pointer flex items-center gap-1">
                                            <x-heroicon-o-arrow-path class="w-3.5 h-3.5" />
                                            Ganti Gambar
                                            <input type="file" @change="selectFile" class="sr-only" accept="image/*">
                                        </label>
                                    </div>
                                </div>

                                <div class="mt-6 flex justify-end gap-2 pt-2 border-t border-outline-variant/10">
                                    <x-button variant="ghost" @click="closeModal()" type="button">Batal</x-button>
                                    <x-button variant="primary" @click="cropImage" type="button" x-bind:disabled="!cropper || !imageUrl">
                                        Potong & Simpan
                                    </x-button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </section>

        <section class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs overflow-hidden">
            <div class="px-6 py-4 bg-surface-container/60 border-b border-outline-variant/15 flex items-center gap-2.5">
                <span class="inline-flex items-center justify-center w-8 h-8  text-secondary">
                    <x-heroicon-o-academic-cap class="w-6 h-6" />
                </span>
                <div>
                    <h3 class="text-base font-extrabold text-on-surface">Informasi Akademik</h3>
                    <p class="text-sm font-medium text-on-surface-variant">Kelas dan satuan pendidikan</p>
                </div>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <x-input-label for="kelas_kmi" value="Kelas KMI" :required="true" />
                    <x-select id="kelas_kmi" wire:model="form.kelas_kmi" :error="$errors->has('form.kelas_kmi')" required>
                        <option value="">-- Pilih Kelas KMI --</option>
                        @foreach ($kelasKmiOptions as $k)
                            <option value="{{ $k }}">KMI {{ $k }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error :messages="$errors->get('form.kelas_kmi')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="kelas_umum" value="Kelas Umum" :required="true" />
                    <x-select id="kelas_umum" wire:model="form.kelas_umum" :error="$errors->has('form.kelas_umum')" required>
                        <option value="">-- Pilih Kelas Umum --</option>
                        @foreach ($kelasUmumOptions as $k)
                            <option value="{{ $k }}">{{ $k }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error :messages="$errors->get('form.kelas_umum')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="satuan_pendidikan" value="Satuan Pendidikan" :required="true" />
                    <x-select id="satuan_pendidikan" wire:model="form.satuan_pendidikan" :error="$errors->has('form.satuan_pendidikan')" required> 
                        <option value="">-- Pilih Satuan Pendidikan --</option>
                        @foreach ($satuanOptions as $s)
                            <option value="{{ $s }}">{{ $s }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error :messages="$errors->get('form.satuan_pendidikan')" class="mt-2" />
                </div>
            </div>
        </section>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('santri.index') }}" wire:navigate>
                <x-button variant="ghost" size="lg">Batal</x-button>
            </a>
            <x-button variant="primary" size="lg" type="submit">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Santri' }}
            </x-button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    if (!Alpine.data('imageCropper')) {
        Alpine.data('imageCropper', (config) => ({
            showModal: false,
            imageUrl: null,
            cropper: null,
            dragOver: false,
            errorMessage: null,
            ratio: config.ratio || 1,

            openModal() {
                this.showModal = true;
                this.errorMessage = null;
            },

            closeModal() {
                this.showModal = false;
                if (this.cropper) {
                    this.cropper.destroy();
                    this.cropper = null;
                }
                this.imageUrl = null;
                this.errorMessage = null;
            },

            selectFile(event) {
                this.errorMessage = null;
                const file = event.target.files[0];
                if (file) {
                    this.loadFile(file);
                }
                event.target.value = '';
            },

            dropFile(event) {
                this.dragOver = false;
                this.errorMessage = null;
                const file = event.dataTransfer.files[0];
                if (file && file.type.startsWith('image/')) {
                    this.loadFile(file);
                } else if (file) {
                    this.errorMessage = 'Format file harus berupa gambar (PNG, JPG, WEBP).';
                }
            },

            loadFile(file) {
                if (file.size > 2 * 1024 * 1024) {
                    this.errorMessage = 'Ukuran gambar melebihi batas maksimal 2MB.';
                    return;
                }
                this.imageUrl = URL.createObjectURL(file);
                this.$nextTick(() => {
                    if (this.cropper) {
                        this.cropper.destroy();
                    }
                    this.$refs.image.src = this.imageUrl;
                    this.cropper = new Cropper(this.$refs.image, {
                        aspectRatio: this.ratio,
                        viewMode: 1,
                        autoCropArea: 1,
                    });
                });
            },

            cropImage() {
                if (this.cropper) {
                    this.errorMessage = null;
                    this.cropper.getCroppedCanvas({
                        width: 512,
                        height: 512,
                    }).toBlob((blob) => {
                        const file = new File([blob], "cropped.jpg", { type: "image/jpeg", lastModified: new Date().getTime() });
                        
                        this.$wire.upload('fotoUpload', file, () => {
                            this.closeModal();
                        }, () => {
                            this.errorMessage = 'Gagal mengupload gambar. Silakan coba lagi.';
                        });
                    }, 'image/jpeg', 0.9);
                }
            }
        }));
    }
});
</script>
@endpush