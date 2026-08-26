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
                <h3 class="text-xl sm:text-2xl font-black text-primary tracking-tight">Data Guru</h3>
                <p class="text-xs text-on-surface-variant/80 mt-1">Kelola identitas, bagian, dan status kepegawaian guru</p>
            </div>

            <!-- Action Bar Buttons -->
            <div class="flex items-center gap-2 flex-wrap">
                <x-button href="{{ route('guru.create') }}" wire:navigate>
                    <x-heroicon-o-plus class="w-4 h-4" />
                    <span>Tambah Guru Baru</span>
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
                        placeholder="Cari guru berdasarkan nama atau NIP..." 
                        class="w-full pl-10 pr-4 py-3 bg-white border border-outline/80 rounded-lg text-sm font-medium text-primary placeholder:text-on-surface-variant/50 focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all outline-none shadow-2xs"
                    />
                </div>

                @if($search || $bagian || $statusKepegawaian)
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
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1 border-t border-outline/40">
                <!-- Filter Bagian -->
                <div class="space-y-1">
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-secondary-dark">Bagian</label>
                    <x-select wire:model.live="bagian">
                        <option value="">Semua Bagian</option>
                        @foreach ($bagianOptions as $opt)
                            <option value="{{ $opt }}">{{ $opt }}</option>
                        @endforeach
                    </x-select>
                </div>

                <!-- Filter Status Kepegawaian -->
                <div class="space-y-1">
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-secondary-dark">Status Kepegawaian</label>
                    <x-select wire:model.live="statusKepegawaian">
                        <option value="">Semua Status</option>
                        @foreach ($statusOptions as $opt)
                            <option value="{{ $opt }}">{{ $opt }}</option>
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
                        <th class="py-5 px-4 text-xs font-bold">Profil Guru</th>
                        <th class="py-5 px-4 text-xs font-bold hidden md:table-cell">Bagian</th>
                        <th class="py-5 px-4 text-xs font-bold">Status Kepegawaian</th>
                        <th class="py-5 px-4 text-xs font-bold hidden lg:table-cell">Pendidikan & Kontak</th>
                        <th class="py-5 px-4 text-xs font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    
                    @forelse ($gurus as $index => $guru)
                        <tr wire:key="guru-row-{{ $guru['id'] }}" 
                            class="hover:bg-surface/90 transition {{ $index % 2 === 0 ? 'bg-white' : 'bg-surface-bright' }}">
                            
                            <!-- Profil Guru & NIP -->
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    @if(!empty($guru['foto']))
                                        <img src="{{ asset('storage/' . $guru['foto']) }}" class="w-8 h-8 rounded bg-primary-container border border-secondary object-cover" alt="Foto {{ $guru['nama'] }}">
                                    @else
                                        <div class="w-8 h-8 rounded bg-primary-container border border-secondary flex items-center justify-center font-bold text-on-primary-container text-xs shrink-0 shadow-xs">
                                            <span>{{ strtoupper(substr($guru['nama'], 0, 1)) }}</span>
                                        </div>
                                    @endif
                                    <div>
                                        <a href="{{ route('guru.edit', $guru['id']) }}" wire:navigate class="font-bold text-primary text-sm hover:text-secondary-dark transition">
                                            {{ $guru['nama'] }}
                                        </a>
                                        @if(!empty($guru['nip']))
                                        <p class="text-on-surface-variant/70 font-mono text-xs leading-tight">
                                            {{ 'NIP: ' . $guru['nip'] }}
                                        </p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- Bagian -->
                            <td class="py-3.5 px-4 hidden md:table-cell">
                                <span class="px-2.5 py-1 text-xs font-bold text-primary bg-primary/10 border border-primary/20 rounded">
                                    {{ $guru['bagian'] }}
                                </span>
                            </td>

                            <!-- Status Kepegawaian -->
                            <td class="py-3.5 px-4">
                                <span class="  text-sm ">
                                    {{ $guru['status_kepegawaian'] }}
                                </span>
                            </td>

                            <!-- Pendidikan & Kontak -->
                            <td class="py-3.5 px-4 hidden lg:table-cell">
                                <p class="font-bold text-on-surface">{{ $guru['pendidikan'] ?? '-' }}</p>
                                <p class="text-on-surface-variant/70 text-[11px] font-mono">{{ $guru['kontak'] ?? '-' }}</p>
                            </td>

                            <!-- Actions -->
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5" x-data="{ menuOpen: false, top: 0, left: 0 }" @click.outside="menuOpen = false">
                                    <!-- Action Edit -->
                                    <x-button size="sm" variant="outline" class="py-1" title="Edit Data" href="{{ route('guru.edit', $guru['id']) }}" wire:navigate>
                                        Edit
                                    </x-button>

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
                                                        x-on:click="menuOpen = false; openDelete = true; selectedId = {{ $guru['id'] }}; selectedName = '{{ addslashes($guru['nama']) }}'" 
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
                                    <p class="font-bold text-sm text-on-surface">Data Guru Tidak Ditemukan</p>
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
            {{ $gurus->onEachSide(1)->links() }}
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <x-modal x-model="openDelete" maxWidth="md">
        <div class="flex items-center gap-3 text-red-700 mb-2">
            <x-heroicon-o-exclamation-triangle class="w-6 h-6 shrink-0" />
            <h3 class="text-base font-extrabold tracking-tight">Hapus Data Guru</h3>
        </div>

        <p class="text-xs text-on-surface-variant leading-relaxed">
            Apakah kamu yakin ingin menghapus data guru <span class="font-bold text-primary" x-text="selectedName"></span>? Data ini akan dihapus permanen dari sistem.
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
