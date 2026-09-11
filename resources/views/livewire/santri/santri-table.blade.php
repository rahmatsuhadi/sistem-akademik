<div x-data="{ openDelete: false, selectedId: null, selectedName: '' }" class="space-y-6">

    <!-- Flash Message Notification -->
    @if (session()->has('success'))
        <div class="flex items-center gap-3 p-4 bg-primary-container/10 border border-primary/30 text-on-surface rounded-lg">
            <div class="w-7 h-7 rounded-full bg-primary text-on-primary-container flex items-center justify-center shrink-0 shadow-xs">
                <x-heroicon-o-check class="w-4 h-4" />
            </div>
            <p class="text-xs font-bold">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Header & Action Controls -->
    <div class="space-y-4">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-4 border-b-2 border-primary">
            <div>
                <h3 class="text-xl sm:text-2xl font-black text-primary tracking-tight">Data Santri</h3>
                <p class="text-xs text-on-surface-variant/80 mt-1">Kelola data santri dan status santri</p>
            </div>

            <!-- Action Bar Buttons -->
            <div class="flex items-center gap-2 flex-wrap">
                    <x-button href="{{ route('santri.create') }}">
                        <x-heroicon-o-plus class="w-4 h-4" />
                        Tambah Santri Baru
                    </x-button>
            </div>
        </div>

        <!-- Filter Toolbar (Manuscript Card Style - High Contrast & Clean Accent) -->
        <div class="bg-white border border-outline/70 border-l-4 border-l-primary rounded-r-xl rounded-l-sm p-4 sm:p-5 space-y-4">
            
            <!-- Top Section: Search Bar & Quick Info -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-primary/70">
                        <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                    </div>
                    <input 
                        type="text" 
                        wire:model.live.debounce.300ms="search" 
                        placeholder="Cari santri berdasarkan nama atau NIS..." 
                        class="w-full pl-10 pr-4 py-2.5 bg-surface-bright/50 border border-outline/80 rounded-lg text-sm font-medium text-primary placeholder:text-on-surface-variant/50 focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary transition-all outline-none"
                    />
                </div>

                @if($search || $kelasKmi || $kelasUmum || $satuanPendidikan)
                    <button 
                        type="button" 
                        wire:click="resetFilters" 
                        class="inline-flex items-center justify-center gap-1.5 px-3 py-2.5 text-xs font-bold text-red-700 hover:text-red-800 cursor-pointer"
                    >
                        <x-heroicon-o-x-mark class="w-3.5 h-3.5" />
                        <span>Reset Filter</span>
                    </button>
                @endif
            </div>

            <!-- Bottom Section: Dropdown Filters Grid with Labels -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-3 border-t border-outline/40">
                <!-- Filter Kelas KMI -->
                <div class="space-y-1">
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-primary">Kelas KMI</label>
                    <x-select wire:model.live="kelasKmi">
                        <option value="">Semua</option>
                        @foreach ($kelasKmiOptions as $id => $nama)
                            <option value="{{ $id }}">{{ $nama }}</option>
                        @endforeach
                    </x-select>
                </div>

                <!-- Filter Kelas Umum -->
                <div class="space-y-1">
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-primary">Kelas Umum</label>
                    <x-select wire:model.live="kelasUmum">
                        <option value="">Semua </option>
                        @foreach ($kelasUmumOptions as $opt)
                            <option value="{{ $opt }}">{{ $opt }}</option>
                        @endforeach
                    </x-select>
                </div>

                <!-- Filter Satuan Pendidikan -->
                <div class="space-y-1">
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-primary">Satuan Pendidikan</label>
                    <x-select wire:model.live="satuanPendidikan">
                        <option value="">Semua</option>
                        @foreach ($satuanOptions as $opt)
                            <option value="{{ $opt }}">{{ $opt }}</option>
                        @endforeach
                    </x-select>
                </div>
            </div>

        </div>

    </div>

    <!-- Pure Administrative Table Ledger (Manuscript Hairline Table) -->
    <div class="bg-white border border-outline rounded-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-primary text-on-primary uppercase tracking-wider text-xs border-b border-secondary/40">
                        <th class="py-3.5 px-4 font-bold">Profil Santri & NIS</th>
                        <th class="py-3.5 px-4 font-bold hidden md:table-cell">Tempat, Tgl Lahir</th>
                        <th class="py-3.5 px-4 font-bold">Kelas & Satuan</th>
                        <th class="py-3.5 px-4 font-bold">Status</th>
                        <th class="py-3.5 px-4 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    
                    @forelse ($santris as $index => $santri)
                        <tr wire:key="santri-row-{{ $santri['id'] }}" 
                            class="hover:bg-surface/90 transition {{ $index % 2 === 0 ? 'bg-white' : 'bg-surface-bright' }}">
                            
                            <!-- Profil Santri -->
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    @if(!empty($santri['foto']))
                                        <img src="{{ asset('storage/' . $santri['foto']) }}" class="w-8 h-8 rounded bg-primary-container border border-secondary object-cover" alt="Foto {{ $santri['nama'] }}">
                                    @else
                                        <div class="w-8 h-8 rounded bg-primary-container border border-secondary flex items-center justify-center font-bold text-on-primary-container text-xs shrink-0 shadow-xs">
                                            <span>{{ strtoupper(substr($santri['nama'], 0, 1)) }}</span>
                                        </div>
                                    @endif
                                    <div>
                                        <a href="{{ route('santri.show', $santri['id']) }}" wire:navigate class="font-bold text-primary text-sm hover:text-secondary-dark transition">
                                            {{ $santri['nama'] }}
                                        </a>
                                        <p class="text-on-surface-variant/70 font-mono text-xs leading-tight">
                                            {{ $santri['nis'] ? 'NIS: ' . $santri['nis'] : '-' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <!-- Tempat, Tgl Lahir -->
                            <td class="py-3.5 px-4 hidden md:table-cell text-sm font-semibold text-on-surface">
                                <b class="font-bold text-on-surface">{{ $santri['tempat_lahir'] }}</b>, {{ is_object($santri['tanggal_lahir']) ? $santri['tanggal_lahir']->format('d M Y') : $santri['tanggal_lahir'] }}
                            </td>

                            <!-- Kelas & Satuan -->
                            <td class="py-3.5 px-4">
                                <p class="font-semibold text-sm text-on-surface">KMI {{ $santri['kelas']['nama'] ?? '-' }} - {{ $santri['kelas_umum'] }}</p>
                                <p class="text-on-surface-variant/70 text-xs">{{ $santri['satuan_pendidikan'] }}</p>
                            </td>

                            <!-- Status -->
                            <td class="py-3.5 px-4">
                                <span class="font-semibold text-xs text-emerald-700">
                                    Aktif
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5" x-data="{ menuOpen: false, top: 0, left: 0 }" @click.outside="menuOpen = false">
                                    <!-- Detail -->
                                    <x-button size="sm" variant="outline" class="py-1" title="Detail Profil" href="{{ route('santri.show', $santri['id']) }}" wire:navigate>Detail</x-button>

                                    <!-- Dropdown Menu Icon -->
                                    <div class="relative">
                                        <button @click="
                                                    menuOpen = !menuOpen;
                                                    if (menuOpen) {
                                                        let rect = $el.getBoundingClientRect();
                                                        top = rect.bottom + 4;
                                                        left = rect.right - 128;
                                                        if (top + 100 > window.innerHeight) {
                                                            top = rect.top - 84;
                                                        }
                                                    }
                                                " 
                                                type="button" 
                                                class="p-1.5 rounded hover:bg-surface-dim text-on-surface-variant border border-outline transition cursor-pointer shadow-2xs"
                                                title="Opsi Lanjutan">
                                            <x-heroicon-o-ellipsis-vertical class="w-4 h-4" />
                                        </button>

                                        <!-- Dropdown Menu List (Teleported to Body) -->
                                        <template x-teleport="body">
                                            <div x-show="menuOpen" 
                                                 :style="`top: ${top}px; left: ${left}px;`"
                                                 x-transition:enter="transition ease-out duration-100"
                                                 x-transition:enter-start="opacity-0 scale-95"
                                                 x-transition:enter-end="opacity-100 scale-100"
                                                 x-transition:leave="transition ease-in duration-75"
                                                 x-transition:leave-start="opacity-100 scale-100"
                                                 x-transition:leave-end="opacity-0 scale-95"
                                                 class="fixed w-32 bg-surface-bright border border-outline rounded-sm shadow-xl py-1 z-50 text-left"
                                                 x-cloak>
                                                
                                                <a href="{{ route('santri.edit', $santri['id']) }}" wire:navigate 
                                                   class="flex items-center gap-2 px-3 py-1.5 text-xs font-bold text-primary hover:bg-surface-dim transition">
                                                    <x-heroicon-o-pencil-square class="w-3.5 h-3.5 text-secondary-dark" />
                                                    <span>Edit</span>
                                                </a>
                                                <button type="button" 
                                                        x-on:click="menuOpen = false; $dispatch('open-mutasi-modal', { santriIds: [{{ $santri['id'] }}], santriNames: ['{{ addslashes($santri['nama']) }}'] })" 
                                                        class="w-full flex items-center gap-2 px-3 py-1.5 text-xs font-bold text-primary hover:bg-surface-dim transition cursor-pointer text-left">
                                                    <x-heroicon-o-arrows-right-left class="w-3.5 h-3.5 text-secondary" />
                                                    <span>Pindah Kelas</span>
                                                </button>
                                                <button type="button" 
                                                        x-on:click="menuOpen = false; openDelete = true; selectedId = {{ $santri['id'] }}; selectedName = '{{ addslashes($santri['nama']) }}'" 
                                                        class="w-full flex items-center gap-2 px-3 py-1.5 text-xs font-bold text-red-700 hover:bg-red-200 transition cursor-pointer text-left">
                                                    <x-heroicon-o-trash class="w-3.5 h-3.5 text-red-600" />
                                                    <span>Hapus</span>
                                                </button>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-on-surface-variant/70">
                                <div class="flex flex-col items-center gap-2">
                                    <x-heroicon-o-academic-cap class="w-8 h-8 text-stone-400" />
                                    <p class="font-bold text-sm text-on-surface">Data Santri Tidak Ditemukan</p>
                                    <p class="text-xs text-on-surface-variant/70">Silakan tambahkan data baru atau reset filter pencarian.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <!-- Pagination Bar -->
        <div class="px-4 py-3 bg-surface border-t border-outline">
            {{ $santris->onEachSide(1)->links() }}
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <x-modal x-model="openDelete" maxWidth="md">
        <div class="flex items-center gap-3 text-red-700 mb-2">
            <x-heroicon-o-exclamation-triangle class="w-6 h-6 shrink-0" />
            <h3 class="text-base font-extrabold tracking-tight">Hapus Data Santri</h3>
        </div>

        <p class="text-sm text-on-surface-variant leading-relaxed">
            Apakah kamu yakin ingin menghapus data santri <span class="font-bold text-primary" x-text="selectedName"></span>? Data ini akan dihapus permanen dari sistem.
        </p>

        <div class="mt-6 flex justify-end gap-2">
            <x-button variant="outline"  type="button" x-on:click="openDelete = false">
                Batal
            </x-button>
            <x-button variant="danger"  type="button" x-on:click="$wire.delete(selectedId); openDelete = false">
                Hapus Permanen
            </x-button>
        </div>
    </x-modal>

    <!-- Modal Mutasi Kelas -->
    <livewire:kelas.mutasi-kelas-modal />

</div>