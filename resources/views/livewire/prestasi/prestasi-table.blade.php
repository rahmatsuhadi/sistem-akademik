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
                <h3 class="text-xl sm:text-2xl font-black text-primary tracking-tight">Data Prestasi Santri</h3>
                <p class="text-xs text-on-surface-variant/80 mt-1">Kelola rekam jejak capaian dan kejuaraan santri</p>
            </div>

            <!-- Action Bar Buttons -->
            <div class="flex items-center gap-2 flex-wrap">
                <x-button href="{{ route('prestasi.create') }}" wire:navigate>
                    <x-heroicon-o-plus class="w-4 h-4" />
                    <span>Tambah Prestasi</span>
                </x-button>
            </div>
        </div>

        <!-- Filter Toolbar (Emerald Manuscript Style) -->
        <div class="bg-surface-bright border border-outline/70 rounded-xl p-4 sm:p-5 shadow-xs space-y-4">
            
            <!-- Top Section: Search Bar & Reset -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-secondary-dark">
                        <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                    </div>
                    <input 
                        type="text" 
                        wire:model.live.debounce.300ms="search" 
                        placeholder="Cari prestasi, keterangan, atau nama santri..." 
                        class="w-full pl-10 pr-4 py-3 bg-white border border-outline/80 rounded-lg text-sm font-medium text-primary placeholder:text-on-surface-variant/50 focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all outline-none shadow-2xs"
                    />
                </div>

                @if($search || $kelasKmi)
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

            <!-- Bottom Section: Dropdown Filters Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1 border-t border-outline/40">
                <div class="space-y-1">
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-secondary-dark">Kelas KMI</label>
                    <x-select wire:model.live="kelasKmi">
                        <option value="">Semua Kelas KMI</option>
                        @foreach ($kelasKmiOptions as $k)
                            <option value="{{ $k }}">KMI {{ $k }}</option>
                        @endforeach
                    </x-select>
                </div>
            </div>

        </div>

    </div>

    <!-- Administrative Table Ledger (Manuscript Hairline Table) -->
    <div class="bg-white border border-outline rounded-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-primary text-on-primary uppercase tracking-widest text-[10px] border-b border-secondary/40">
                        <th class="py-5 px-4 text-xs font-bold">Judul Prestasi</th>
                        <th class="py-5 px-4 text-xs font-bold">Tanggal</th>
                        <th class="py-5 px-4 text-xs font-bold">Nama Santri</th>
                        <th class="py-5 px-4 text-xs font-bold hidden sm:table-cell">Kelas KMI</th>
                        <th class="py-5 px-4 text-xs font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    
                    @forelse ($prestasis as $index => $item)
                        <tr wire:key="prestasi-row-{{ $item->id }}" 
                            class="hover:bg-surface/90 transition {{ $index % 2 === 0 ? 'bg-white' : 'bg-surface-bright' }}">
                            
                            <!-- Prestasi -->
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded bg-secondary/10 border border-secondary/30 text-secondary-dark flex items-center justify-center shrink-0">
                                        <x-heroicon-o-trophy class="w-4 h-4" />
                                    </div>
                                    <div>
                                        <a href="{{ route('prestasi.show', $item->id) }}" wire:navigate class="font-bold text-primary text-sm hover:text-secondary-dark transition line-clamp-1">
                                            {{ $item->prestasi }}
                                        </a>
                                        @if ($item->keterangan)
                                            <p class="text-on-surface-variant/70 text-[11px] line-clamp-1 max-w-xs">{{ $item->keterangan }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- Tanggal -->
                            <td class="py-3.5 px-4 whitespace-nowrap font-bold text-on-surface">
                                {{ is_object($item->tanggal) ? $item->tanggal->translatedFormat('d M Y') : \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}
                            </td>

                            <!-- Santri -->
                            <td class="py-3.5 px-4">
                                @if ($item->santri)
                                    <a href="{{ route('santri.show', $item->santri->id) }}" wire:navigate class="font-bold text-primary hover:underline">
                                        {{ $item->santri->nama }}
                                    </a>
                                    @if ($item->santri->nis)
                                        <p class="text-on-surface-variant/70 text-[11px] font-mono">NIS: {{ $item->santri->nis }}</p>
                                    @endif
                                @else
                                    <span class="text-on-surface-variant/60 italic">Santri tidak ditemukan</span>
                                @endif
                            </td>

                            <!-- Kelas KMI -->
                            <td class="py-3.5 px-4 hidden sm:table-cell">
                                @if ($item->santri)
                                    <span class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-primary/10 text-primary border border-primary/20">
                                        KMI {{ $item->santri->kelas?->nama ?? '-' }}
                                    </span>
                                @else
                                    <span class="text-on-surface-variant/60">-</span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5" x-data="{ menuOpen: false, top: 0, left: 0 }" @click.outside="menuOpen = false">
                                    <!-- Detail -->
                                    <x-button size="sm" variant="outline" class="py-1" title="Detail" href="{{ route('prestasi.show', $item->id) }}" wire:navigate>Detail</x-button>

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
                                                
                                                <a href="{{ route('prestasi.edit', $item->id) }}" wire:navigate 
                                                   class="flex items-center gap-2 px-3 py-1.5 text-xs font-bold text-primary hover:bg-surface-dim transition">
                                                    <x-heroicon-o-pencil-square class="w-3.5 h-3.5 text-secondary-dark" />
                                                    <span>Edit</span>
                                                </a>
                                                <button type="button" 
                                                        x-on:click="menuOpen = false; openDelete = true; selectedId = {{ $item->id }}; selectedName = '{{ addslashes($item->prestasi) }}'" 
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
                                    <x-heroicon-o-trophy class="w-8 h-8 text-secondary/40" />
                                    <p class="font-bold text-sm text-on-surface">Data Prestasi Tidak Ditemukan</p>
                                    <p class="text-xs text-on-surface-variant/70">Silakan tambahkan data prestasi baru atau reset filter pencarian.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <!-- Pagination Bar -->
        <div class="px-4 py-3 bg-surface border-t border-outline">
            {{ $prestasis->onEachSide(1)->links() }}
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <x-modal x-model="openDelete" maxWidth="md">
        <div class="flex items-center gap-3 text-red-700 mb-2">
            <x-heroicon-o-exclamation-triangle class="w-6 h-6 shrink-0" />
            <h3 class="text-base font-extrabold tracking-tight">Hapus Data Prestasi</h3>
        </div>

        <p class="text-xs text-on-surface-variant leading-relaxed">
            Apakah kamu yakin ingin menghapus data prestasi <span class="font-bold text-primary" x-text="selectedName"></span>? Data ini akan dihapus permanen dari sistem.
        </p>

        <div class="mt-6 flex justify-end gap-2">
            <x-button variant="outline" size="sm" type="button" x-on:click="openDelete = false">
                Batal
            </x-button>
            <x-button variant="danger" size="sm" type="button" x-on:click="$wire.delete(selectedId); openDelete = false">
                Hapus Permanen
            </x-button>
        </div>
    </x-modal>

</div>
