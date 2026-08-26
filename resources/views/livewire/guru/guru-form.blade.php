<div class="max-w-4xl mx-auto space-y-6">

    <!-- Top Sub-Header & Navigation -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b-2 border-primary">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('guru.index') }}" wire:navigate class="text-xs font-bold uppercase tracking-widest text-secondary-dark font-mono hover:underline flex items-center gap-1">
                    <x-heroicon-o-chevron-left class="w-3.5 h-3.5" />
                    Data Guru
                </a>
                <span class="text-on-surface-variant/50">/</span>
                <span class="text-xs font-bold uppercase tracking-widest text-primary font-mono">{{ $isEdit ? 'Edit Data' : 'Pendaftaran' }}</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-black text-primary tracking-tight mt-0.5">
                {{ $isEdit ? 'Ubah Data Guru' : 'Formulir Data Guru Baru' }}
            </h2>
        </div>

        <!-- Quick Back Button -->
        <div class="self-start sm:self-auto">
            <x-button variant="outline" size="sm" :href="route('guru.index')" wire:navigate>
                <x-heroicon-o-arrow-left class="w-4 h-4 text-secondary-dark" />
                <span>Kembali ke Direktori</span>
            </x-button>
        </div>
    </div>

    <!-- Main Form -->
    <form wire:submit="save" class="space-y-8">
        
        <!-- Section 1: Upload Foto Profil Guru (Minimalist Single-Row Strip) -->
        <div class="bg-white border border-outline p-4 sm:p-5 rounded-lg" x-data="imageCropper({ ratio: {{ $cropRatio }} })">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                
                <!-- Left: Photo Thumbnail + Spec Info -->
                <div class="flex items-center gap-4">
                    <!-- Photo 3:4 Frame -->
                    <div class="w-16 h-20 sm:w-20 sm:h-24 rounded border border-outline bg-surface-bright relative overflow-hidden shrink-0 flex flex-col items-center justify-center group">
                        @if ($fotoUpload)
                            <img src="{{ $fotoUpload->temporaryUrl() }}" class="w-full h-full object-cover" alt="Foto guru">
                            <button type="button" @click="openModal()" class="absolute inset-0 bg-slate-900/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white">
                                <x-heroicon-o-pencil-square class="w-4 h-4" />
                            </button>
                        @elseif ($fotoLama)
                            <img src="{{ asset('storage/' . $fotoLama) }}" class="w-full h-full object-cover" alt="Foto guru">
                            <button type="button" @click="openModal()" class="absolute inset-0 bg-slate-900/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white">
                                <x-heroicon-o-pencil-square class="w-4 h-4" />
                            </button>
                        @else
                            <button type="button" @click="openModal()" class="w-full h-full flex flex-col items-center justify-center text-stone-400 hover:text-stone-700 hover:bg-surface-dim transition p-1">
                                <x-heroicon-o-camera class="w-5 h-5 text-secondary-dark mb-0.5" />
                                <span class="text-[10px] font-mono font-bold text-on-surface-variant/70">3:4</span>
                            </button>
                        @endif

                        <div wire:loading wire:target="fotoUpload" class="absolute inset-0 bg-white/80 flex items-center justify-center">
                            <svg class="animate-spin h-5 w-5 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        </div>
                    </div>

                    <!-- Spec Info -->
                    <div>
                        <h3 class="text-sm font-extrabold text-primary tracking-tight">Foto Profil Guru</h3>
                        <ul class="text-xs text-on-surface-variant/80 space-y-1 mt-1">
                            <li class="flex items-center gap-1.5">
                                <span class="w-1 h-1 rounded-full bg-secondary shrink-0"></span>
                                <span>Gunakan ekstensi berkas <strong class="font-mono text-primary">{{ strtoupper(implode(', ', $allowedExtensions)) }}</strong></span>
                            </li>
                            <li class="flex items-center gap-1.5">
                                <span class="w-1 h-1 rounded-full bg-secondary shrink-0"></span>
                                <span>Pastikan ukuran file maksimal <strong class="font-mono text-primary">{{ $maxFileSize / 1024 }}MB</strong></span>
                            </li>
                            <li class="flex items-center gap-1.5">
                                <span class="w-1 h-1 rounded-full bg-secondary shrink-0"></span>
                                <span>Gunakan rasio pasfoto <strong class="font-mono text-primary">3:4</strong></span>
                            </li>
                        </ul>
                        @error('fotoUpload') <x-input-error :messages="$errors->get('fotoUpload')" class="mt-1" /> @enderror
                    </div>
                </div>

                <!-- Right: Upload Button -->
                <div class="shrink-0 self-start sm:self-auto">
                    <x-button variant="outline" size="sm" type="button" @click="openModal()">
                        <x-heroicon-o-arrow-up-tray class="w-4 h-4" />
                        <span>{{ ($fotoUpload || $fotoLama) ? 'Ubah Foto' : 'Unggah Foto' }}</span>
                    </x-button>
                </div>

            </div>

            <!-- Modal Cropper Teleport -->
            <template x-teleport="body">
                <div x-show="showModal" x-cloak x-on:keydown.escape.window="closeModal()" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                    <div x-show="showModal"
                        x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                        x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                        class="absolute inset-0 bg-slate-900/60 backdrop-blur-xs" x-on:click="closeModal()"></div>

                    <div x-show="showModal"
                        x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                        class="relative w-full max-w-lg bg-surface-bright border border-outline rounded-xl shadow-xl p-6 text-primary">
                        
                        <div class="flex justify-between items-center mb-4 border-b border-outline pb-2">
                            <h3 class="text-base font-black text-primary tracking-tight" x-text="imageUrl ? 'Sesuaikan & Potong Foto' : 'Upload Foto Guru'"></h3>
                            <button @click="closeModal()" type="button" class="text-stone-400 hover:text-stone-700 p-1 rounded hover:bg-surface-dim transition">
                                <x-heroicon-o-x-mark class="w-5 h-5" />
                            </button>
                        </div>
                        
                        <div x-show="errorMessage" class="mb-4 p-3 rounded-lg bg-red-100 border border-red-300 text-red-800 text-xs font-bold flex items-center gap-2">
                            <x-heroicon-o-exclamation-triangle class="w-4 h-4 shrink-0" />
                            <span x-text="errorMessage"></span>
                        </div>

                        <div x-show="!imageUrl">
                            <label @dragover.prevent="dragOver = true"
                                   @dragleave.prevent="dragOver = false"
                                   @drop.prevent="dropFile"
                                   class="w-full h-56 rounded-lg border-2 border-dashed transition-all flex flex-col items-center justify-center text-center cursor-pointer select-none p-4"
                                   :class="dragOver ? 'border-secondary bg-secondary/10' : 'border-outline hover:border-secondary bg-white'">
                                <div class="w-12 h-12 rounded-full bg-primary/10 text-primary flex items-center justify-center mb-2.5">
                                    <x-heroicon-o-cloud-arrow-up class="w-6 h-6 text-secondary-dark" />
                                </div>
                                <p class="text-xs font-bold text-primary">Klik untuk pilih foto atau seret gambar ke sini</p>
                                <p class="text-[11px] text-on-surface-variant/80 mt-1">PNG, JPG, atau WEBP (Maks 2MB)</p>
                                <input type="file" @change="selectFile" class="sr-only" accept="image/*">
                            </label>
                        </div>

                        <div x-show="imageUrl" class="space-y-3">
                            <div class="relative w-full h-72 bg-stone-900 rounded-lg overflow-hidden flex items-center justify-center">
                                <img x-ref="image" class="block max-w-full max-h-full" alt="">
                            </div>
                            <div class="flex justify-end">
                                <label class="text-xs font-bold text-secondary-dark hover:underline cursor-pointer flex items-center gap-1">
                                    <x-heroicon-o-arrow-path class="w-3.5 h-3.5" />
                                    <span>Ganti Gambar</span>
                                    <input type="file" @change="selectFile" class="sr-only" accept="image/*">
                                </label>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end gap-2 pt-3 border-t border-outline">
                            <x-button variant="outline" size="sm" type="button" @click="closeModal()">
                                Batal
                            </x-button>
                            <x-button variant="primary" size="sm" type="button" @click="cropImage" x-bind:disabled="!cropper || !imageUrl">
                                Potong & Upload
                            </x-button>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Section 2: Data Diri Guru -->
        <div class="bg-white border border-outline p-6 space-y-6 rounded-lg">
            <div class="border-b border-outline pb-3">
                <h3 class="text-base font-extrabold text-primary tracking-tight flex items-center gap-2">
                    <span class="w-2.5 h-2.5 bg-secondary rounded-full"></span>
                    Informasi Demografi & Identitas Guru
                </h3>
                <p class="text-xs text-on-surface-variant/80 mt-0.5">Identitas dasar guru / ustadz sesuai dokumen resmi</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                
                <!-- NIP -->
                <div>
                    <x-input-label for="nip" value="NIP (Nomor Induk Pegawai)" />
                    <x-input id="nip" wire:model="form.nip" type="text" placeholder="198501012026011001" class="font-mono" :error="$errors->has('form.nip')" />
                    <x-input-error :messages="$errors->get('form.nip')" class="mt-1" />
                </div>

                <!-- Nama Lengkap -->
                <div>
                    <x-input-label for="nama" value="Nama Lengkap Guru" :required="true" />
                    <x-input id="nama" wire:model="form.nama" type="text" required placeholder="Ustadz Ridwan Al-Bantani" :error="$errors->has('form.nama')" />
                    <x-input-error :messages="$errors->get('form.nama')" class="mt-1" />
                </div>

                <!-- Email Login Guru -->
                <div>
                    <x-input-label for="email" value="Email (Akun Login Guru)" :required="!$isEdit" />
                    @if($isEdit)
                        <div class="px-3 py-2 bg-surface-dim border border-outline rounded-md text-sm text-on-surface-variant/70 cursor-not-allowed font-medium">
                            {{ $form['email'] ?? '-' }}
                        </div>
                        <p class="text-[11px] text-on-surface-variant/60 mt-1">Email login dikelola melalui menu pengaturan akun.</p>
                    @else
                        <x-input id="email" wire:model="form.email" type="email" required placeholder="ustadz.ridwan@siakad.id" :error="$errors->has('form.email')" />
                        <x-input-error :messages="$errors->get('form.email')" class="mt-1" />
                    @endif
                </div>

                <!-- Tempat Lahir -->
                <div>
                    <x-input-label for="tempat_lahir" value="Tempat Lahir" :required="true" />
                    <x-input id="tempat_lahir" wire:model="form.tempat_lahir" type="text" required placeholder="Cianjur" :error="$errors->has('form.tempat_lahir')" />
                    <x-input-error :messages="$errors->get('form.tempat_lahir')" class="mt-1" />
                </div>

                <!-- Tanggal Lahir -->
                <div>
                    <x-input-label for="tanggal_lahir" value="Tanggal Lahir" :required="true" />
                    <x-input id="tanggal_lahir" wire:model="form.tanggal_lahir" type="date" required :error="$errors->has('form.tanggal_lahir')" />
                    <x-input-error :messages="$errors->get('form.tanggal_lahir')" class="mt-1" />
                </div>

                <!-- Kontak / WA -->
                <div>
                    <x-input-label for="kontak" value="Nomor Telepon / WhatsApp" :required="true" />
                    <x-input id="kontak" wire:model="form.kontak" type="tel" required placeholder="081234567890" class="font-mono" :error="$errors->has('form.kontak')" />
                    <x-input-error :messages="$errors->get('form.kontak')" class="mt-1" />
                </div>

                <!-- Pendidikan Terakhir -->
                <div>
                    <x-input-label for="pendidikan" value="Pendidikan Terakhir" :required="true" />
                    <x-input id="pendidikan" wire:model="form.pendidikan" type="text" required placeholder="S1 Pendidikan Agama Islam" :error="$errors->has('form.pendidikan')" />
                    <x-input-error :messages="$errors->get('form.pendidikan')" class="mt-1" />
                </div>

            </div>
        </div>

        <!-- Section 3: Kepegawaian & Status -->
        <div class="bg-white border border-outline p-6 space-y-6 rounded-lg">
            <div class="border-b border-outline pb-3">
                <h3 class="text-base font-extrabold text-primary tracking-tight flex items-center gap-2">
                    <span class="w-2.5 h-2.5 bg-secondary rounded-full"></span>
                    Penugasan Kepegawaian & Status
                </h3>
                <p class="text-xs text-on-surface-variant/80 mt-0.5">Penetapan unit bagian, status kepegawaian, dan status pernikahan</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                
                <!-- Bagian -->
                <div>
                    <x-input-label for="bagian" value="Bagian Unit Tugas" :required="true" />
                    <x-select id="bagian" wire:model="form.bagian" required :error="$errors->has('form.bagian')">
                        <option value="">-- Pilih Bagian --</option>
                        @foreach ($bagianOptions as $b)
                            <option value="{{ $b }}">{{ $b }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error :messages="$errors->get('form.bagian')" class="mt-1" />
                </div>

                <!-- Status Kepegawaian -->
                <div>
                    <x-input-label for="status_kepegawaian" value="Status Kepegawaian" :required="true" />
                    <x-select id="status_kepegawaian" wire:model="form.status_kepegawaian" required :error="$errors->has('form.status_kepegawaian')">
                        <option value="">-- Pilih Status --</option>
                        @foreach ($statusKepegawaianOptions as $s)
                            <option value="{{ $s }}">{{ $s }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error :messages="$errors->get('form.status_kepegawaian')" class="mt-1" />
                </div>

                <!-- Status Pernikahan -->
                <div>
                    <x-input-label for="status_pernikahan" value="Status Pernikahan" :required="true" />
                    <x-select id="status_pernikahan" wire:model="form.status_pernikahan" required :error="$errors->has('form.status_pernikahan')">
                        <option value="">-- Pilih Status --</option>
                        @foreach ($statusPernikahanOptions as $p)
                            <option value="{{ $p }}">{{ $p }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error :messages="$errors->get('form.status_pernikahan')" class="mt-1" />
                </div>

            </div>
        </div>

        <!-- Section 4: Alamat Domisili -->
        <div class="bg-white border border-outline p-6 space-y-6 rounded-lg">
            <div class="border-b border-outline pb-3">
                <h3 class="text-base font-extrabold text-primary tracking-tight flex items-center gap-2">
                    <span class="w-2.5 h-2.5 bg-secondary rounded-full"></span>
                    Alamat Tempat Tinggal
                </h3>
                <p class="text-xs text-on-surface-variant/80 mt-0.5">Alamat lengkap domisili tempat tinggal guru saat ini</p>
            </div>

            <div>
                <x-input-label for="alamat" value="Alamat Domisili Lengkap" :required="true" />
                <x-textarea id="alamat" wire:model="form.alamat" rows="2.5" required placeholder="Alamat lengkap tempat tinggal (RT/RW, Desa, Kecamatan, Kabupaten)..." :error="$errors->has('form.alamat')" />
                <x-input-error :messages="$errors->get('form.alamat')" class="mt-1" />
            </div>
        </div>

        <!-- Bottom Action Buttons -->
        <div class="p-4 bg-white border border-outline flex items-center justify-between rounded-lg">
            <x-button variant="outline" size="md" :href="route('guru.index')" wire:navigate>
                Batal
            </x-button>

            <x-button variant="primary" size="md" type="submit">
                <x-heroicon-o-check class="w-4 h-4" />
                <span>{{ $isEdit ? 'Simpan Perubahan Data' : 'Simpan Data Guru Baru' }}</span>
            </x-button>
        </div>

    </form>
</div>

@push('scripts')
<script>
(function() {
    function registerImageCropper() {
        const Alpine = window.Alpine;
        if (Alpine && !Alpine.data('imageCropper')) {
            Alpine.data('imageCropper', (config = {}) => ({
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
                        if (this.$refs.image) {
                            this.$refs.image.src = this.imageUrl;
                            this.cropper = new Cropper(this.$refs.image, {
                                aspectRatio: this.ratio,
                                viewMode: 1,
                                autoCropArea: 1,
                            });
                        }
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
    }

    if (window.Alpine) {
        registerImageCropper();
    } else {
        document.addEventListener('alpine:init', registerImageCropper);
    }
})();
</script>
@endpush