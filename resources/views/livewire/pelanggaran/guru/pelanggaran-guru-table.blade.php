<div x-data="{ openDelete: false, selectedId: null, selectedName: '' }">
    {{-- Header --}}
    <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs px-5 sm:px-6 py-5 sm:py-6 mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-sm bg-error-container/40 text-error flex items-center justify-center shrink-0">
                <x-heroicon-o-shield-exclamation class="w-6 h-6" />
            </div>
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-on-surface tracking-tight mt-1.5">Data Pelanggaran Guru</h2>
                <p class="text-sm text-on-surface-variant font-medium mt-0.5">Kelola catatan dan evaluasi kedisiplinan guru dan staf.</p>
            </div>
        </div>
        <a href="{{ route('pelanggaran-guru.create') }}" wire:navigate>
            <x-button>
                <x-heroicon-o-plus class="w-4 h-4" />
                Catat Pelanggaran
            </x-button>
        </a>
    </div>

    @if (session()->has('success'))
        <div class="mb-5 flex items-center gap-3 p-4 bg-primary-fixed/20 border border-primary-fixed-dim/50 rounded-md">
            <div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary shrink-0">
                <x-heroicon-o-check class="w-6 h-6" />
            </div>
            <p class="text-sm font-semibold text-on-primary-fixed-variant">{{ session('success') }}</p>
        </div>
    @endif

    {{-- Filter Bar --}}
    <div class="bg-surface-container-lowest rounded-sm border border-outline-variant/10 shadow-xs p-4 sm:p-5 mb-5">
        <div class="flex flex-col sm:flex-row sm:items-center gap-3">
            <div class="relative flex-1 min-w-55">
                <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-outline">
                    <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                </div>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari jenis pelanggaran, nama guru, NIP, atau keterangan..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-lg text-sm font-medium border border-outline-variant/60 bg-surface-container-lowest focus:border-primary focus:ring-2 focus:ring-primary-container/30 outline-none transition-all">
            </div>

            <div class="w-full sm:w-48">
                <x-select wire:model.live="bagian">
                    <option value="">Semua Bagian</option>
                    @foreach ($bagianOptions as $b)
                        <option value="{{ $b }}">{{ $b }}</option>
                    @endforeach
                </x-select>
            </div>

            @if ($search || $bagian)
                <button wire:click="resetFilters"
                    class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-lg text-sm font-semibold text-on-surface-variant bg-surface-container hover:bg-surface-container-high transition">
                    <x-heroicon-o-x-mark class="w-4 h-4" />
                    Reset
                </button>
            @endif
        </div>
    </div>

    {{-- Table --}}
    <div class="bg-surface-container-lowest rounded-sm border border-outline-variant/10 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-outline-variant/20">
                <thead class="bg-surface-container/60">
                    <tr>
                        <th class="px-5 py-3.5 text-left text-xs font-extrabold text-on-surface-variant">
                            Pelanggaran
                        </th>
                        <th class="px-5 py-3.5 text-left text-xs font-extrabold text-on-surface-variant">
                            Tanggal
                        </th>
                        <th class="px-5 py-3.5 text-left text-xs font-extrabold text-on-surface-variant">
                            Nama Guru
                        </th>
                        <th class="px-5 py-3.5 text-left text-xs font-extrabold text-on-surface-variant">
                            Bagian
                        </th>
                        <th class="px-5 py-3.5 text-left text-xs font-extrabold text-on-surface-variant">
                            Dicatat
                        </th>
                        <th class="px-5 py-3.5 text-center text-xs font-extrabold text-on-surface-variant">
                            Dokumen / Foto
                        </th>
                        <th class="px-5 py-3.5 text-right text-xs font-extrabold text-on-surface-variant">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/15 bg-surface-container-lowest">
                    @forelse ($pelanggarans as $item)
                        <tr wire:key="pelanggaran-guru-row-{{ $item->id }}" class="hover:bg-surface-container-low/60 transition-colors group">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-md bg-error-container/30 text-error flex items-center justify-center shrink-0">
                                        <x-heroicon-o-shield-exclamation class="w-5 h-5" />
                                    </div>
                                    <div>
                                        <a href="{{ route('pelanggaran-guru.show', $item->id) }}" wire:navigate class="text-sm font-extrabold text-on-surface hover:text-primary transition line-clamp-1">
                                            {{ $item->pelanggaran }}
                                        </a>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="text-sm font-semibold text-on-surface">
                                    {{ is_object($item->tanggal) ? $item->tanggal->translatedFormat('d M Y') : \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}
                                </div>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if ($item->guru)
                                    <div class="flex items-center gap-2.5">
                                        <div>
                                            <span class="text-sm font-bold text-on-surface">
                                                {{ $item->guru->nama }}
                                            </span>
                                            <div class="flex items-center gap-2 mt-0.5">
                                                @if ($item->guru->nip)
                                                    <span class="text-[11px] font-semibold text-outline">NIP: {{ $item->guru->nip }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-xs font-semibold text-outline italic">Guru tidak ditemukan</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="text-xs font-medium text-on-surface-variant line-clamp-2 max-w-xs">
                                    {{ $item->guru->bagian ?? '-' }}
                                </div>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if ($item->creator)
                                    <div class="text-xs font-bold text-on-surface">{{ $item->creator->name }}</div>
                                @else
                                    <span class="text-xs text-outline italic">-</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-center">
                                @if ($item->dokumen_file)
                                    <a href="{{ route('pelanggaran-guru.dokumen', $item->id) }}" target="_blank"
                                       class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-secondary-container/40 text-secondary hover:bg-secondary-container transition">
                                        <x-heroicon-o-photo class="w-4 h-4" />
                                        <span>Lihat Foto</span>
                                    </a>
                                @else
                                    <span class="text-xs text-outline font-medium">-</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-right">
                                <div class="flex items-center justify-end gap-1 opacity-70 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('pelanggaran-guru.show', $item->id) }}" wire:navigate>
                                        <x-button variant="ghost" title="Detail" aria-label="Detail {{ $item->pelanggaran }}">
                                            <x-heroicon-o-eye class="w-4 h-4 text-primary" />
                                        </x-button>
                                    </a>
                                    <a href="{{ route('pelanggaran-guru.edit', $item->id) }}" wire:navigate>
                                        <x-button variant="ghost" title="Edit" aria-label="Edit {{ $item->pelanggaran }}">
                                            <x-heroicon-o-pencil-square class="w-4 h-4" />
                                        </x-button>
                                    </a>
                                    <x-button variant="ghost"
                                        x-on:click="openDelete = true; selectedId = {{ $item->id }}; selectedName = '{{ addslashes($item->pelanggaran) }}'"
                                        title="Hapus" aria-label="Hapus {{ $item->pelanggaran }}">
                                        <x-heroicon-o-trash class="w-4 h-4 text-error" />
                                    </x-button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-14 h-14 rounded-lg bg-surface-container flex items-center justify-center text-outline">
                                        <x-heroicon-o-check-badge class="w-6 h-6" />
                                    </div>
                                    <div>
                                        <p class="text-base font-extrabold text-on-surface">Tidak ada data pelanggaran guru</p>
                                        <p class="text-sm font-medium text-outline mt-1">Belum ada catatan pelanggaran atau sesuaikan filter pencarian.</p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3 border-t border-outline-variant/15">
            @if (is_a($pelanggarans, \Illuminate\Pagination\AbstractPaginator::class))
                {{ $pelanggarans->links() }}
            @else
                <div class="flex items-center justify-between text-xs font-semibold text-outline">
                    <span>Menampilkan {{ method_exists($pelanggarans, 'count') ? $pelanggarans->count() : count($pelanggarans) }} data pelanggaran</span>
                </div>
            @endif
        </div>
    </div>

    {{-- Delete Modal Alert --}}
    <template x-teleport="body">
        <div x-show="openDelete" x-cloak x-on:keydown.escape.window="openDelete = false"
            class="fixed inset-0 z-50 flex items-center justify-center p-4">

            <div x-show="openDelete"
                x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="absolute inset-0 bg-on-surface/40" x-on:click="openDelete = false"></div>

            <div x-show="openDelete"
                x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                class="relative w-full max-w-sm bg-surface-container-lowest rounded-xl shadow-xl p-5">

                <h3 class="text-base font-extrabold text-on-surface tracking-tight">Hapus Data Pelanggaran</h3>
                <p class="mt-2 text-sm text-on-surface-variant leading-relaxed">
                    Data pelanggaran <span class="font-bold text-on-surface" x-text="selectedName"></span> akan dihapus permanen beserta lampiran fotonya. Aksi ini tidak bisa dibatalkan.
                </p>

                <div class="mt-5 flex justify-end gap-2">
                    <x-button variant="ghost" x-on:click="openDelete = false">Batal</x-button>
                    <x-button variant="danger"
                        x-on:click="$wire.delete(selectedId); openDelete = false"
                        wire:loading.attr="disabled">
                        Hapus
                    </x-button>
                </div>
            </div>
        </div>
    </template>
</div>
