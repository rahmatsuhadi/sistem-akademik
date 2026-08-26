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
                <h3 class="text-xl sm:text-2xl font-black text-primary tracking-tight">Data Pelanggaran Guru</h3>
                <p class="text-xs text-on-surface-variant/80 mt-1">Kelola catatan dan evaluasi kedisiplinan guru dan staf</p>
            </div>

            <!-- Action Bar Buttons -->
            <div class="flex items-center gap-2 flex-wrap">
                <x-button href="{{ route('pelanggaran-guru.create') }}" wire:navigate>
                    <x-heroicon-o-plus class="w-4 h-4" />
                    <span>Catat Pelanggaran</span>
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
                        placeholder="Cari jenis pelanggaran, nama guru, NIP, atau keterangan..." 
                        class="w-full pl-10 pr-4 py-3 bg-white border border-outline/80 rounded-lg text-sm font-medium text-primary placeholder:text-on-surface-variant/50 focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all outline-none shadow-2xs"
                    />
                </div>

                @if($search || $bagian)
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
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-secondary-dark">Bagian</label>
                    <x-select wire:model.live="bagian">
                        <option value="">Semua Bagian</option>
                        @foreach ($bagianOptions as $b)
                            <option value="{{ $b }}">{{ $b }}</option>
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
                        <th class="py-5 px-4 text-xs font-bold">Bentuk Pelanggaran</th>
                        <th class="py-5 px-4 text-xs font-bold">Tanggal</th>
                        <th class="py-5 px-4 text-xs font-bold">Nama Guru & NIP</th>
                        <th class="py-5 px-4 text-xs font-bold hidden md:table-cell">Bagian</th>
                        <th class="py-5 px-4 text-xs font-bold text-center">Foto Bukti</th>
                        <th class="py-5 px-4 text-xs font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    
                    @forelse ($pelanggarans as $index => $item)
                        <tr wire:key="pelanggaran-guru-row-{{ $item->id }}" 
                            class="hover:bg-surface/90 transition {{ $index % 2 === 0 ? 'bg-white' : 'bg-surface-bright' }}">
                            
                            <!-- Pelanggaran -->
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded bg-red-100 text-red-700 flex items-center justify-center shrink-0">
                                        <x-heroicon-o-shield-exclamation class="w-4 h-4" />
                                    </div>
                                    <div>
                                        <a href="{{ route('pelanggaran-guru.show', $item->id) }}" wire:navigate class="font-bold text-primary text-sm hover:text-secondary-dark transition line-clamp-1">
                                            {{ $item->pelanggaran }}
                                        </a>
                                    </div>
                                </div>
                            </td>

                            <!-- Tanggal -->
                            <td class="py-3.5 px-4 whitespace-nowrap font-bold text-on-surface">
                                {{ is_object($item->tanggal) ? $item->tanggal->translatedFormat('d M Y') : \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}
                            </td>

                            <!-- Guru & NIP -->
                            <td class="py-3.5 px-4">
                                @if ($item->guru)
                                    <a href="{{ route('guru.edit', $item->guru->id) }}" wire:navigate class="font-bold text-primary hover:underline">
                                        {{ $item->guru->nama }}
                                    </a>
                                    @if ($item->guru->nip)
                                        <p class="text-on-surface-variant/70 text-[11px] font-mono">NIP: {{ $item->guru->nip }}</p>
                                    @endif
                                @else
                                    <span class="text-on-surface-variant/60 italic">Guru tidak ditemukan</span>
                                @endif
                            </td>

                            <!-- Bagian -->
                            <td class="py-3.5 px-4 hidden md:table-cell">
                                <span class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-primary/10 text-primary border border-primary/20">
                                    {{ $item->guru->bagian ?? '-' }}
                                </span>
                            </td>

                            <!-- Foto Bukti -->
                            <td class="py-3.5 px-4 text-center">
                                @if ($item->dokumen_file)
                                    <a href="{{ route('pelanggaran-guru.dokumen', $item->id) }}" target="_blank"
                                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded text-xs font-bold bg-secondary/10 border border-secondary/30 text-secondary-dark hover:bg-secondary/20 transition">
                                        <x-heroicon-o-photo class="w-3.5 h-3.5" />
                                        <span>Lihat Foto</span>
                                    </a>
                                @else
                                    <span class="text-on-surface-variant/60">-</span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5" x-data="{ menuOpen: false, top: 0, left: 0 }" @click.outside="menuOpen = false">
                                    <!-- Detail -->
                                    <x-button size="sm" variant="outline" class="py-1" title="Detail" href="{{ route('pelanggaran-guru.show', $item->id) }}" wire:navigate>Detail</x-button>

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
                                                
                                                <a href="{{ route('pelanggaran-guru.edit', $item->id) }}" wire:navigate 
                                                   class="flex items-center gap-2 px-3 py-1.5 text-xs font-bold text-primary hover:bg-surface-dim transition">
                                                    <x-heroicon-o-pencil-square class="w-3.5 h-3.5 text-secondary-dark" />
                                                    <span>Edit</span>
                                                </a>
                                                <button type="button" 
                                                        x-on:click="menuOpen = false; openDelete = true; selectedId = {{ $item->id }}; selectedName = '{{ addslashes($item->pelanggaran) }}'" 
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
                            <td colspan="6" class="py-12 text-center text-on-surface-variant/70">
                                <div class="flex flex-col items-center gap-2">
                                    <x-heroicon-o-check-badge class="w-8 h-8 text-primary/40" />
                                    <p class="font-bold text-sm text-on-surface">Data Pelanggaran Guru Tidak Ditemukan</p>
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
            @if (is_a($pelanggarans, \Illuminate\Pagination\AbstractPaginator::class))
                {{ $pelanggarans->links() }}
            @else
                <div class="flex items-center justify-between text-xs font-semibold text-on-surface-variant/70">
                    <span>Menampilkan {{ method_exists($pelanggarans, 'count') ? $pelanggarans->count() : count($pelanggarans) }} data pelanggaran</span>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <x-modal x-model="openDelete" maxWidth="md">
        <div class="flex items-center gap-3 text-red-700 mb-2">
            <x-heroicon-o-exclamation-triangle class="w-6 h-6 shrink-0" />
            <h3 class="text-base font-extrabold tracking-tight">Hapus Data Pelanggaran Guru</h3>
        </div>

        <p class="text-xs text-on-surface-variant leading-relaxed">
            Apakah kamu yakin ingin menghapus data pelanggaran <span class="font-bold text-primary" x-text="selectedName"></span>? Data ini akan dihapus permanen dari sistem.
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
