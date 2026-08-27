<div class="space-y-6">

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
            <h3 class="text-xl sm:text-2xl font-black text-primary tracking-tight">Perkembangan Fisik Santri</h3>
            <p class="text-xs text-on-surface-variant/80 mt-1">Pilih kelas KMI untuk melihat atau mencatat data tinggi, berat badan, dan BMI santri</p>
        </div>
    </div>

    <!-- Stats Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <!-- Total Kelas -->
        <div class="bg-white border border-outline/70 rounded-xl p-4 flex items-center justify-between">
            <div>
                <span class="text-[11px] font-mono font-bold uppercase tracking-wider text-secondary-dark">Total Kelas KMI</span>
                <h4 class="text-2xl font-black text-primary mt-0.5 font-mono">{{ $totalKelas }}</h4>
            </div>
            <div class="w-10 h-10 rounded-lg bg-primary/10 text-primary border border-primary/20 flex items-center justify-center shrink-0">
                <x-heroicon-o-academic-cap class="w-5 h-5 text-secondary-dark" />
            </div>
        </div>

        <!-- Total Santri -->
        <div class="bg-white border border-outline/70 rounded-xl p-4 flex items-center justify-between">
            <div>
                <span class="text-[11px] font-mono font-bold uppercase tracking-wider text-secondary-dark">Total Santri Terdaftar</span>
                <h4 class="text-2xl font-black text-primary mt-0.5 font-mono">{{ $totalSantri }}</h4>
            </div>
            <div class="w-10 h-10 rounded-lg bg-secondary/10 text-secondary-dark border border-secondary/30 flex items-center justify-center shrink-0">
                <x-heroicon-o-user-group class="w-5 h-5" />
            </div>
        </div>
    </div>

    <!-- Filter Toolbar -->
    <div class="bg-white border border-outline/70 border-l-4 border-l-primary rounded-r-xl rounded-l-sm p-4 sm:p-5 space-y-4">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-primary/70">
                    <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                </div>
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="search" 
                    placeholder="Cari nama kelas atau nama wali kelas..." 
                    class="w-full pl-10 pr-4 py-2.5 bg-surface-bright/50 border border-outline/80 rounded-lg text-sm font-medium text-primary placeholder:text-on-surface-variant/50 focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary transition-all outline-none"
                />
            </div>

            @if ($search)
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
    </div>

    <!-- Administrative Table Ledger -->
    <div class="bg-white border border-outline rounded-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-primary text-on-primary uppercase tracking-wider text-xs border-b border-secondary/40">
                        <th class="py-3.5 px-4 font-bold">Nama Kelas</th>
                        <th class="py-3.5 px-4 font-bold">Wali Kelas</th>
                        <th class="py-3.5 px-4 font-bold text-center">Jumlah Santri</th>
                        <th class="py-3.5 px-4 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($kelases as $index => $item)
                        <tr wire:key="kelas-row-{{ $item->id }}" 
                            class="hover:bg-surface/90 transition {{ $index % 2 === 0 ? 'bg-white' : 'bg-surface-bright' }}">
                            
                            <!-- Nama Kelas -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">                                    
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
                                            <span class="font-bold text-primary text-sm">
                                                {{ $item->waliKelas->nama }}
                                            </span>
                                            @if ($item->waliKelas->nip)
                                                <p class="text-xs font-mono text-secondary-dark">
                                                    NIP: {{ $item->waliKelas->nip }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <span class="text-on-surface-variant text-sm italic">
                                        Belum Ditentukan
                                    </span>
                                @endif
                            </td>

                            <!-- Jumlah Santri -->
                            <td class="py-3.5 px-4 whitespace-nowrap text-center">
                                <span class="font-semibold text-sm text-on-surface">
                                    {{ $item->santris_count }} Santri
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="py-3.5 px-4 whitespace-nowrap text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if (Route::has('perkembangan-fisik.lihat'))
                                        <a href="{{ route('perkembangan-fisik.lihat', $item->id) }}" 
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-primary bg-primary/10 hover:bg-primary/20 border border-primary/30 rounded transition cursor-pointer">
                                            <x-heroicon-o-eye class="w-3.5 h-3.5" />
                                            <span>Lihat</span>
                                        </a>
                                    @endif
                                    @if (Route::has('perkembangan-fisik.catat'))
                                        <a href="{{ route('perkembangan-fisik.catat', $item->id) }}" 
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-white bg-primary hover:bg-primary-dark rounded transition cursor-pointer">
                                            <x-heroicon-o-pencil-square class="w-3.5 h-3.5" />
                                            <span>Catat</span>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-on-surface-variant/70">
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
</div>
