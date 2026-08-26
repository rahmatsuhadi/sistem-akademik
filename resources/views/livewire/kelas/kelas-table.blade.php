<div x-data="{ openDelete: false, deleteId: null, deleteName: '' }" class="space-y-6">

    <!-- Flash Notifications -->
    @if (session()->has('success'))
        <div class="flex items-center gap-3 p-4 bg-primary-container/10 border border-primary/30 text-on-surface rounded-lg"
             x-data="{ show: true }" x-cloak x-show="show" x-transition>
            <div class="w-7 h-7 rounded-full bg-primary text-on-primary-container flex items-center justify-center shrink-0 shadow-xs">
                <x-heroicon-o-check class="w-4 h-4" />
            </div>
            <p class="text-xs font-bold">{{ session('success') }}</p>
            <button class="ml-auto text-on-surface-variant/60 hover:text-primary transition cursor-pointer text-base" x-on:click="show = false">&times;</button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="flex items-center gap-3 p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg"
             x-data="{ show: true }" x-cloak x-show="show" x-transition>
            <div class="w-7 h-7 rounded-full bg-red-600 text-white flex items-center justify-center shrink-0 shadow-xs">
                <x-heroicon-o-exclamation-triangle class="w-4 h-4" />
            </div>
            <p class="text-xs font-bold">{{ session('error') }}</p>
            <button class="ml-auto text-red-600 hover:text-red-800 transition cursor-pointer text-base" x-on:click="show = false">&times;</button>
        </div>
    @endif

    <!-- Sub-Header & Navigation -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-4 border-b-2 border-primary">
        <div>
            <h3 class="text-xl sm:text-2xl font-black text-primary tracking-tight">Master Data Kelas</h3>
            <p class="text-xs text-on-surface-variant/80 mt-1">Kelola daftar kelas dan penetapan wali kelas santri</p>
        </div>

        <!-- Top Action Button -->
        <div class="flex items-center gap-2 flex-wrap">
            <x-button type="button" wire:click="openCreateModal">
                <x-heroicon-o-plus class="w-4 h-4" />
                <span>Tambah Kelas Baru</span>
            </x-button>
        </div>
    </div>

    <!-- Stats Summary Cards (Emerald Manuscript) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        
        <!-- Total Kelas -->
        <div class="bg-surface-bright border border-outline rounded-xl p-4 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-mono font-bold uppercase tracking-wider text-secondary-dark">Total Kelas</span>
                <h4 class="text-2xl font-black text-primary mt-0.5 font-mono">{{ $totalKelas }}</h4>
            </div>
            <div class="w-10 h-10 rounded-lg bg-primary/10 text-primary border border-primary/20 flex items-center justify-center shrink-0">
                <x-heroicon-o-academic-cap class="w-5 h-5 text-secondary-dark" />
            </div>
        </div>

        <!-- Santri Terdistribusi -->
        <div class="bg-surface-bright border border-outline rounded-xl p-4 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-mono font-bold uppercase tracking-wider text-secondary-dark">Santri Terdistribusi</span>
                <h4 class="text-2xl font-black text-primary mt-0.5 font-mono">{{ $totalSantri }}</h4>
            </div>
            <div class="w-10 h-10 rounded-lg bg-secondary/10 text-secondary-dark border border-secondary/30 flex items-center justify-center shrink-0">
                <x-heroicon-o-user-group class="w-5 h-5" />
            </div>
        </div>

        <!-- Kelas Berwali -->
        <div class="bg-surface-bright border border-outline rounded-xl p-4 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-mono font-bold uppercase tracking-wider text-secondary-dark">Kelas Berwali</span>
                <h4 class="text-2xl font-black text-primary mt-0.5 font-mono">{{ $kelasBerwali }} <span class="text-xs font-normal text-on-surface-variant/70">/ {{ $totalKelas }}</span></h4>
            </div>
            <div class="w-10 h-10 rounded-lg bg-primary/10 text-primary border border-primary/20 flex items-center justify-center shrink-0">
                <x-heroicon-o-user-circle class="w-5 h-5 text-secondary-dark" />
            </div>
        </div>

    </div>

    <!-- Filter Toolbar -->
    <div class="bg-surface-bright border border-outline/70 rounded-xl p-4 sm:p-5 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-secondary-dark">
                    <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                </div>
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="search" 
                    placeholder="Cari nama kelas atau nama wali kelas..." 
                    class="w-full pl-10 pr-4 py-3 bg-white border border-outline/80 rounded-lg text-sm font-medium text-primary placeholder:text-on-surface-variant/50 focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all outline-none shadow-2xs"
                />
            </div>

            @if ($search)
                <button 
                    type="button" 
                    wire:click="resetFilters" 
                    class="inline-flex items-center justify-center gap-1.5 px-3 py-3 text-xs font-bold text-red-700 hover:text-red-800 bg-red-50 hover:bg-red-100 border border-red-200 rounded-lg transition cursor-pointer shrink-0"
                >
                    <x-heroicon-o-x-mark class="w-3.5 h-3.5" />
                    <span>Reset Filter</span>
                </button>
            @endif
        </div>
    </div>

    <!-- Administrative Table Ledger (Manuscript Hairline Table) -->
    <div class="bg-white border border-outline rounded-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-primary text-on-primary uppercase tracking-widest text-[10px] border-b border-secondary/40">
                        <th class="py-5 px-4 text-xs font-bold">Nama Kelas</th>
                        <th class="py-5 px-4 text-xs font-bold">Wali Kelas</th>
                        <th class="py-5 px-4 text-xs font-bold text-center">Jumlah Santri</th>
                        <th class="py-5 px-4 text-xs font-bold text-center">Jadwal KBM</th>
                        <th class="py-5 px-4 text-xs font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    
                    @forelse ($kelases as $index => $item)
                        <tr wire:key="kelas-row-{{ $item->id }}" 
                            class="hover:bg-surface/90 transition {{ $index % 2 === 0 ? 'bg-white' : 'bg-surface-bright' }}">
                            
                            <!-- Nama Kelas -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded bg-primary/10 text-primary border border-primary/20 flex items-center justify-center shrink-0 font-black text-xs">
                                        {{ $item->nama }}
                                    </div>
                                    <span class="font-bold text-primary text-sm">
                                        Kelas {{ $item->nama }}
                                    </span>
                                </div>
                            </td>

                            <!-- Wali Kelas -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if ($item->waliKelas)
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-7 h-7 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center text-xs font-bold shrink-0 shadow-xs border border-secondary/30">
                                            {{ strtoupper(substr($item->waliKelas->nama, 0, 1)) }}
                                        </div>
                                        <div>
                                            <span class="font-bold text-primary text-xs">
                                                {{ $item->waliKelas->nama }}
                                            </span>
                                            @if ($item->waliKelas->nip)
                                                <p class="text-[11px] font-mono text-secondary-dark">
                                                    NIP: {{ $item->waliKelas->nip }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <span class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-secondary/10 text-secondary-dark border border-secondary/30">
                                        Belum Ditentukan
                                    </span>
                                @endif
                            </td>

                            <!-- Jumlah Santri -->
                            <td class="py-3.5 px-4 whitespace-nowrap text-center">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-primary/10 text-primary border border-primary/20">
                                    <x-heroicon-o-user-group class="w-3.5 h-3.5 text-secondary-dark" />
                                    <span>{{ $item->santris_count }} Santri</span>
                                </span>
                            </td>

                            <!-- Jadwal KBM -->
                            <td class="py-3.5 px-4 whitespace-nowrap text-center">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-surface-dim text-primary border border-outline">
                                    <x-heroicon-o-calendar-days class="w-3.5 h-3.5 text-secondary-dark" />
                                    <span>{{ $item->jadwal_kelases_count }} Jadwal</span>
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="py-3.5 px-4 whitespace-nowrap text-right">
                                <div class="flex items-center justify-end gap-1.5" x-data="{ menuOpen: false, top: 0, left: 0 }" @click.outside="menuOpen = false">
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
                                                
                                                <button type="button" 
                                                        wire:click="openEditModal({{ $item->id }})" 
                                                        x-on:click="menuOpen = false"
                                                        class="flex items-center gap-2 px-3 py-1.5 text-xs font-bold text-primary hover:bg-surface-dim transition w-full text-left cursor-pointer">
                                                    <x-heroicon-o-pencil-square class="w-3.5 h-3.5 text-secondary-dark" />
                                                    <span>Edit</span>
                                                </button>
                                                <button type="button" 
                                                        x-on:click="menuOpen = false; openDelete = true; deleteId = {{ $item->id }}; deleteName = '{{ addslashes($item->nama) }}'" 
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
                                    <x-heroicon-o-academic-cap class="w-8 h-8 text-primary/40" />
                                    <p class="font-bold text-sm text-on-surface">Data Kelas Tidak Ditemukan</p>
                                    <p class="text-xs text-on-surface-variant/70">Belum ada kelas terdaftar atau sesuaikan kata kunci pencarian.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <!-- Pagination Bar -->
        <div class="px-4 py-3 bg-surface border-t border-outline">
            {{ $kelases->links() }}
        </div>
    </div>

    <!-- Modal Form Tambah / Edit Kelas -->
    <x-modal x-model="$wire.showFormModal" maxWidth="md">
        <div class="border-b border-outline pb-3 mb-4 flex items-center justify-between">
            <h3 class="text-base font-extrabold text-primary tracking-tight flex items-center gap-2">
                <span class="w-2.5 h-2.5 bg-secondary rounded-full"></span>
                <span x-text="$wire.isEdit ? 'Ubah Data Kelas' : 'Tambah Kelas Baru'"></span>
            </h3>
            <button type="button" wire:click="closeFormModal" class="text-on-surface-variant/60 hover:text-primary transition cursor-pointer">
                <x-heroicon-o-x-mark class="w-5 h-5" />
            </button>
        </div>

        <form wire:submit="save" class="space-y-4">
            <!-- Nama Kelas -->
            <div>
                <x-input-label for="nama_kelas" value="Nama / Kode Kelas" :required="true" />
                <x-input id="nama_kelas" wire:model="nama" type="text" placeholder="Contoh: 1, 1B, 2E, 6"
                         :error="$errors->has('nama')" required />
                <x-input-error :messages="$errors->get('nama')" class="mt-1.5" />
            </div>

            <!-- Wali Kelas (Guru Select Combobox) -->
            <div>
                <livewire:components.guru-select 
                    wire:model.live="wali_kelas_id" 
                    label="Wali Kelas / Guru Pengampu"
                    :required="false"
                />
                <x-input-error :messages="$errors->get('wali_kelas_id')" class="mt-1.5" />
            </div>

            <!-- Action Buttons -->
            <div class="mt-6 flex justify-end gap-2 pt-3 border-t border-outline">
                <x-button variant="outline"  type="button" wire:click="closeFormModal">
                    Batal
                </x-button>
                <x-button variant="primary"  type="submit" wire:loading.attr="disabled">
                    <x-heroicon-o-check class="w-4 h-4" />
                    <span x-text="$wire.isEdit ? 'Simpan Perubahan' : 'Tambah Kelas'"></span>
                </x-button>
            </div>
        </form>
    </x-modal>

    <!-- Modal Konfirmasi Hapus -->
    <x-modal x-model="openDelete" maxWidth="md">
        <div class="flex items-center gap-3 text-red-700 mb-2">
            <x-heroicon-o-exclamation-triangle class="w-6 h-6 shrink-0" />
            <h3 class="text-base font-extrabold tracking-tight">Hapus Data Kelas</h3>
        </div>

        <p class="text-xs text-on-surface-variant leading-relaxed">
            Apakah kamu yakin ingin menghapus kelas <span class="font-bold text-primary" x-text="deleteName"></span>? Pastikan tidak ada santri yang terdaftar aktif di kelas ini.
        </p>

        <div class="mt-6 flex justify-end gap-2">
            <x-button variant="outline" size="sm" type="button" x-on:click="openDelete = false">
                Batal
            </x-button>
            <x-button variant="danger" size="sm" type="button" x-on:click="$wire.delete(deleteId); openDelete = false">
                Hapus Permanen
            </x-button>
        </div>
    </x-modal>

</div>
