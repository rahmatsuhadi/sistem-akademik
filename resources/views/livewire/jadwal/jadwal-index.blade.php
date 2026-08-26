<div x-data="{ openDelete: false, deleteId: null, deleteName: '' }">

    {{-- Header --}}
    <div
        class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs px-5 sm:px-6 py-5 sm:py-6 mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-md bg-primary-fixed/25 text-primary flex items-center justify-center shrink-0">
                <x-heroicon-o-calendar class="w-6 h-6" />
            </div>
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-on-surface tracking-tight mt-1.5">Jadwal Pelajaran
                </h2>
                <p class="text-sm text-on-surface-variant font-medium mt-0.5">Kelola slot KBM, mata pelajaran, dan
                    pengajar per kelas per hari.</p>
            </div>
        </div>
        <x-button wire:click="openCreate" wire:loading.attr="disabled">
            <x-heroicon-o-plus class="w-4 h-4" />
            Tambah Jadwal
        </x-button>
    </div>

    {{-- Flash --}}
    @if (session()->has('success'))
        <div class="mb-5 flex items-center gap-3 p-4 bg-primary-fixed/20 border border-primary-fixed-dim/50 rounded-md"
            x-data="{ show: true }" x-cloak x-show="show" x-transition>
            <div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary shrink-0">
                <x-heroicon-o-check class="w-6 h-6" />
            </div>
            <p class="text-sm font-semibold text-on-primary-fixed-variant">{{ session('success') }}</p>
            <button class="ml-auto text-on-surface-variant hover:text-on-surface" x-on:click="show = false">&times;</button>
        </div>
    @endif

    {{-- Stats Strip --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-5">
        <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs px-4 py-3.5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-outline">Total Jadwal</p>
            <p class="text-xl font-extrabold text-on-surface mt-0.5 tabular-nums">{{ $filledCount }}</p>
        </div>
        <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs px-4 py-3.5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-outline">Hari Aktif</p>
            <p class="text-xl font-extrabold text-primary mt-0.5">{{ $hari ?: 'Semua' }}</p>
        </div>
        <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs px-4 py-3.5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-outline">Kelas</p>
            <p class="text-xl font-extrabold text-on-surface mt-0.5">{{ count($kelasOptions) }}</p>
        </div>
        <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs px-4 py-3.5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-outline">Slot / Hari</p>
            <p class="text-xl font-extrabold text-on-surface mt-0.5 tabular-nums">{{ count($optionsKbm) }}</p>
        </div>
    </div>

    {{-- Filter & View Toggle --}}
    <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs p-4 sm:p-5 mb-5">
        <div class="flex flex-col lg:flex-row lg:items-center gap-3">
            {{-- Search --}}
            <div class="relative flex-1 min-w-55">
                <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-outline">
                    <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                </div>
                <input type="text" wire:model.live.debounce.300ms="search"
                    placeholder="Cari mata pelajaran, buku, atau pengajar..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-lg text-sm font-medium border border-outline-variant/60 bg-surface-container-lowest focus:border-primary focus:ring-2 focus:ring-primary-container/30 outline-none transition-all">
            </div>

            <div class="grid grid-cols-2 gap-3 lg:w-auto lg:flex lg:items-center lg:gap-3">
                {{-- Hari --}}
                <x-select wire:model.live="hari" class="lg:w-40">
                    <option value="">Semua Hari</option>
                    @foreach ($hariOptions as $h)
                        <option value="{{ $h }}">{{ $h }}</option>
                    @endforeach
                </x-select>

                {{-- Kelas --}}
                <x-select wire:model.live="kelas" class="lg:w-40">
                    @foreach ($kelasOptions as $k)
                        <option value="{{ $k }}">{{ $k }}</option>
                    @endforeach
                </x-select>
            </div>

            <div class="flex items-center gap-2">
                {{-- View Toggle --}}
                <div class="inline-flex rounded-lg border border-outline-variant/40 overflow-hidden">
                    <button wire:click="$set('view', 'grid')"
                        class="px-3 py-2 text-sm font-semibold transition-all {{ $view === 'grid' ? 'bg-primary text-on-primary' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-high' }}">
                        <x-heroicon-o-squares-2x2 class="w-4 h-4" />
                    </button>
                    <button wire:click="$set('view', 'list')"
                        class="px-3 py-2 text-sm font-semibold transition-all {{ $view === 'list' ? 'bg-primary text-on-primary' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-high' }}">
                        <x-heroicon-o-list-bullet class="w-4 h-4" />
                    </button>
                </div>

                @if ($search || $kelas !== ($kelasOptions[0] ?? '') || ($hari && $hari !== ($hariOptions[0] ?? '')))
                    <button wire:click="resetFilters"
                        class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-lg text-sm font-semibold text-on-surface-variant bg-surface-container hover:bg-surface-container-high transition">
                        <x-heroicon-o-x-mark class="w-4 h-4" />
                        Reset
                    </button>
                @endif
            </div>
        </div>
    </div>

    {{-- ==================== GRID VIEW ==================== --}}
    @if ($view === 'grid')
        {{-- Hari Tabs --}}
        <div class="flex items-center gap-1.5 mb-5 overflow-x-auto pb-1 scrollbar-none">
            @foreach ($hariOptions as $h)
                <button wire:click="$set('hari', '{{ $h }}')"
                    class="px-4 py-2 rounded-lg text-sm font-bold whitespace-nowrap transition-all duration-200 {{ $hari === $h ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-lowest text-on-surface-variant border border-outline-variant/30 hover:bg-surface-container-high hover:border-outline-variant/50' }}">
                    {{ $h }}
                </button>
            @endforeach
        </div>

        {{-- Session Blocks --}}
        @foreach ($gridBySession as $session => $cells)
            @if ($session === '_filled')
                @continue
            @endif
            <div class="mb-5">
                {{-- Session Header --}}
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex items-center gap-2">
                        @php
                            $sessionIcons = [
                                'Pagi' => 'heroicon-o-sun',
                                'Siang' => 'heroicon-o-cloud',
                                'Sore' => 'heroicon-o-moon',
                                'Malam' => 'heroicon-o-star',
                            ];
                            $sessionColors = [
                                'Pagi' => 'text-secondary bg-secondary-fixed/25',
                                'Siang' => 'text-primary bg-primary-fixed/25',
                                'Sore' => 'text-tertiary bg-tertiary-fixed/25',
                                'Malam' => 'text-on-surface-variant bg-surface-container',
                            ];
                        @endphp
                        <div
                            class="w-8 h-8 rounded-md flex items-center justify-center shrink-0 {{ $sessionColors[$session] ?? 'text-outline bg-surface-container' }}">
                            <x-dynamic-component :component="$sessionIcons[$session] ?? 'heroicon-o-clock'"
                                class="w-4 h-4" />
                        </div>
                        <h3 class="text-base font-extrabold text-on-surface tracking-tight">Sesi {{ $session }}
                        </h3>
                    </div>
                    <div class="flex-1 h-px bg-outline-variant/20"></div>
                </div>

                {{-- Slot Cards --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
                    @foreach ($cells as $kbmLabel => $cell)
                        <div
                            class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs overflow-hidden group">
                            {{-- Slot Header --}}
                            <div
                                class="px-4 py-2.5 bg-surface-container/50 border-b border-outline-variant/10 flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-extrabold text-on-surface">{{ $kbmLabel }}</p>
                                    @if ($cell['jam_mulai'] && $cell['jam_selesai'])
                                        <p class="text-[11px] font-semibold text-outline tabular-nums mt-0.5">
                                            {{ $cell['jam_mulai'] }} – {{ $cell['jam_selesai'] }}
                                        </p>
                                    @endif
                                </div>
                                @if ($cell['items']->count())
                                    <span
                                        class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-primary-fixed/30 text-[10px] font-extrabold text-primary">
                                        {{ $cell['items']->count() }}
                                    </span>
                                @endif
                            </div>

                            {{-- Items --}}
                            <div class="p-3 space-y-2 min-h-[4rem]">
                                @forelse ($cell['items'] as $jadwal)
                                    <div wire:key="grid-jadwal-{{ $jadwal->id }}"
                                        class="p-2.5 rounded-md bg-surface-container-low/50 border border-outline-variant/10 hover:bg-surface-container-low hover:border-outline-variant/25 transition-all group/item cursor-default">
                                        <div class="flex items-start justify-between gap-2">
                                            <div class="min-w-0 flex-1">
                                                <p class="text-sm font-extrabold text-on-surface truncate">
                                                    {{ $jadwal->mata_pelajaran }}
                                                </p>
                                                @if (filled($jadwal->buku))
                                                    <p class="text-[11px] font-medium text-outline truncate mt-0.5">
                                                        {{ $jadwal->buku }}
                                                    </p>
                                                @endif
                                                <div class="flex items-center gap-1.5 mt-1.5">
                                                    @if ($jadwal->guru)
                                                        <x-avatar :name="$jadwal->guru->nama" />
                                                    @endif
                                                    <span class="text-xs font-semibold text-on-surface-variant truncate">
                                                        {{ $jadwal->guru->nama ?? ($jadwal->pengajar_label ?? '-') }}
                                                    </span>
                                                </div>
                                                <div class="flex flex-wrap gap-1 mt-1.5">
                                                    @foreach ($jadwal->kelases as $kelasRel)
                                                        <span
                                                            class="inline-flex items-center px-1.5 py-0.5 rounded-sm bg-surface-container text-[10px] font-bold text-on-surface-variant">
                                                            {{ $kelasRel->kelas?->nama }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            </div>
                                            {{-- Actions --}}
                                            <div
                                                class="flex items-center gap-0.5 opacity-0 group-hover/item:opacity-100 transition-opacity shrink-0">
                                                <button wire:click="edit({{ $jadwal->id }})"
                                                    class="p-1.5 rounded-md text-on-surface-variant hover:text-primary hover:bg-primary-fixed/15 transition"
                                                    title="Edit">
                                                    <x-heroicon-o-pencil-square class="w-3.5 h-3.5" />
                                                </button>
                                                <button
                                                    x-on:click="openDelete = true; deleteId = {{ $jadwal->id }}; deleteName = '{{ addslashes($jadwal->mata_pelajaran) }}'"
                                                    class="p-1.5 rounded-md text-on-surface-variant hover:text-error hover:bg-error-container/30 transition"
                                                    title="Hapus">
                                                    <x-heroicon-o-trash class="w-3.5 h-3.5" />
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="flex items-center justify-center h-full py-3">
                                        <p class="text-xs font-medium text-outline/60 italic">Belum ada jadwal</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    @endif

    {{-- ==================== LIST VIEW ==================== --}}
    @if ($view === 'list')
        <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-outline-variant/20">
                    <thead class="bg-surface-container/60">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-extrabold text-on-surface-variant">
                                KBM / Waktu
                            </th>
                            <th class="px-5 py-3.5 text-left text-xs font-extrabold text-on-surface-variant">
                                Mata Pelajaran
                            </th>
                            <th class="px-5 py-3.5 text-left text-xs font-extrabold text-on-surface-variant">
                                Pengajar
                            </th>
                            <th class="px-5 py-3.5 text-right text-xs font-extrabold text-on-surface-variant">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/15 bg-surface-container-lowest">
                        @forelse ($list as $jadwal)
                            <tr wire:key="list-jadwal-{{ $jadwal->id }}"
                                class="hover:bg-surface-container-low/60 transition-colors group">
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="text-sm font-extrabold text-on-surface">{{ $jadwal->kbm_ke }}</div>
                                    @if ($jadwal->jam_mulai && $jadwal->jam_selesai)
                                        <div class="text-xs font-medium text-outline tabular-nums mt-0.5">
                                            {{ $jadwal->jam_mulai }} – {{ $jadwal->jam_selesai }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <div class="text-sm font-extrabold text-on-surface">
                                        {{ $jadwal->mata_pelajaran }}
                                    </div>
                                    @if (filled($jadwal->buku))
                                        <div class="text-xs font-medium text-on-surface-variant mt-0.5">
                                            {{ $jadwal->buku }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        @if ($jadwal->guru)
                                            <x-avatar :name="$jadwal->guru->nama" />
                                        @else
                                            <div
                                                class="w-7 h-7 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant">
                                                <x-heroicon-o-user class="w-4 h-4" />
                                            </div>
                                        @endif
                                        <span class="text-sm font-semibold text-on-surface">
                                            {{ $jadwal->guru->nama ?? ($jadwal->pengajar_label ?? '-') }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-right">
                                    <div
                                        class="flex items-center justify-end gap-1 opacity-70 group-hover:opacity-100 transition-opacity">
                                        <x-button variant="ghost" size="sm"
                                             wire:click="edit({{ $jadwal->id }})" title="Edit">
                                            <x-heroicon-o-pencil-square class="w-4 h-4" />
                                        </x-button>
                                        <x-button variant="ghost" size="sm"
                                            x-on:click="openDelete = true; deleteId = {{ $jadwal->id }}; deleteName = '{{ addslashes($jadwal->mata_pelajaran) }}'"
                                            title="Hapus">
                                            <x-heroicon-o-trash class="w-4 h-4" />
                                        </x-button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-16 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <div
                                            class="w-14 h-14 rounded-lg bg-surface-container flex items-center justify-center text-outline">
                                            <x-heroicon-o-calendar class="w-6 h-6" />
                                        </div>
                                        <div>
                                            <p class="text-base font-extrabold text-on-surface">Tidak ada jadwal</p>
                                            <p class="text-sm font-medium text-outline mt-1">Tambahkan jadwal baru atau
                                                sesuaikan filter.</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($list instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator && $list->hasPages())
                <div class="px-5 py-4 border-t border-outline-variant/15">
                    {{ $list->onEachSide(1)->links() }}
                </div>
            @endif
        </div>
    @endif

    {{-- ==================== CREATE / EDIT MODAL ==================== --}}
    <div x-data="{ show: $wire.entangle('showForm') }" x-show="show" x-cloak
        x-on:keydown.escape.window="show = false"
        class="fixed inset-0 overflow-y-auto px-4 py-6 sm:px-0 z-50" style="display: none;">
        <div x-show="show" class="fixed inset-0 transform transition-all" x-on:click="show = false"
            x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <div class="absolute inset-0 bg-on-surface/40"></div>
        </div>
        <div x-show="show"
            class="relative z-10 mb-6 bg-surface-container-lowest rounded-lg overflow-hidden shadow-xl transform transition-all sm:w-full sm:max-w-2xl sm:mx-auto"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
        <form wire:submit="save" class="p-0">
            {{-- Modal Header --}}
            <div class="px-6 py-5 border-b border-outline-variant/15">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-md flex items-center justify-center shrink-0 {{ $editingId ? 'bg-secondary-fixed/25 text-secondary' : 'bg-primary-fixed/25 text-primary' }}">
                            @if ($editingId)
                                <x-heroicon-o-pencil-square class="w-5 h-5" />
                            @else
                                <x-heroicon-o-plus class="w-5 h-5" />
                            @endif
                        </div>
                        <div>
                            <h3 class="text-lg font-extrabold text-on-surface tracking-tight">
                                {{ $editingId ? 'Edit Jadwal' : 'Tambah Jadwal Baru' }}
                            </h3>
                            <p class="text-xs font-medium text-outline mt-0.5">
                                {{ $editingId ? 'Perbarui data jadwal pelajaran.' : 'Isi formulir untuk menambahkan jadwal baru.' }}
                            </p>
                        </div>
                    </div>
                    <button type="button" x-on:click="show = false"
                        class="p-2 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition">
                        <x-heroicon-o-x-mark class="w-5 h-5" />
                    </button>
                </div>
            </div>

            {{-- Modal Body --}}
            <div class="px-6 py-5 space-y-5 max-h-[65vh] overflow-y-auto">
                {{-- Row: Hari + Slot KBM --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <x-input-label value="Hari" :required="true" />
                        <x-select wire:model.live="form.hari" :error="$errors->has('form.hari')">
                            <option value="">Pilih Hari</option>
                            @foreach ($optionsHari as $h)
                                <option value="{{ $h }}">{{ $h }}</option>
                            @endforeach
                        </x-select>
                        <x-input-error :messages="$errors->get('form.hari')" />
                    </div>
                    <div>
                        <x-input-label value="Slot KBM" :required="true" />
                        <x-select wire:model.live="form.kbm_ke" :error="$errors->has('form.kbm_ke')">
                            <option value="">Pilih Slot</option>
                            @foreach ($optionsKbm as $label => $slot)
                                <option value="{{ $label }}">{{ $label }}
                                    ({{ $slot['jam_mulai'] }}-{{ $slot['jam_selesai'] }})</option>
                            @endforeach
                        </x-select>
                        <x-input-error :messages="$errors->get('form.kbm_ke')" />
                    </div>
                </div>

                {{-- Row: Jam Override --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <x-input-label value="Jam Mulai" />
                        <x-input type="time" wire:model="form.jam_mulai" :error="$errors->has('form.jam_mulai')" />
                        <x-input-error :messages="$errors->get('form.jam_mulai')" />
                    </div>
                    <div>
                        <x-input-label value="Jam Selesai" />
                        <x-input type="time" wire:model="form.jam_selesai"
                            :error="$errors->has('form.jam_selesai')" />
                        <x-input-error :messages="$errors->get('form.jam_selesai')" />
                    </div>
                </div>

                {{-- Mata Pelajaran --}}
                <div>
                    <x-input-label value="Mata Pelajaran" :required="true" />
                    <x-input type="text" wire:model="form.mata_pelajaran" placeholder="Contoh: Nahwu, Shorof, Fiqih..."
                        :error="$errors->has('form.mata_pelajaran')" />
                    <x-input-error :messages="$errors->get('form.mata_pelajaran')" />
                </div>

                {{-- Buku --}}
                <div>
                    <x-input-label value="Buku / Kitab" />
                    <x-input type="text" wire:model="form.buku" placeholder="Opsional: nama buku atau kitab rujukan"
                        :error="$errors->has('form.buku')" />
                    <x-input-error :messages="$errors->get('form.buku')" />
                </div>

                {{-- Pengajar --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <x-input-label value="Guru (dari data)" />
                        <x-select wire:model="form.guru_id" :error="$errors->has('form.guru_id')">
                            <option value="">-- Pilih Guru --</option>
                            @foreach ($semuaGuru as $guru)
                                <option value="{{ $guru['id'] }}">{{ $guru['nama'] }}</option>
                            @endforeach
                        </x-select>
                        <x-input-error :messages="$errors->get('form.guru_id')" />
                    </div>
                    <div>
                        <x-input-label value="Atau Label Pengajar" />
                        <x-input type="text" wire:model="form.pengajar_label"
                            placeholder="Nama pengajar manual" :error="$errors->has('form.pengajar_label')" />
                        <x-input-error :messages="$errors->get('form.pengajar_label')" />
                    </div>
                </div>

                {{-- Kelas Selection --}}
                <div>
                    <x-input-label value="Kelas yang Diajar" :required="true" />
                    <p class="text-xs font-medium text-outline mb-2.5">Pilih satu atau lebih kelas.</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($optionsKelas as $k)
                            <button type="button" wire:click="toggleKelas('{{ $k }}')"
                                class="px-3.5 py-2 rounded-lg text-sm font-bold border transition-all duration-200
                                {{ in_array($k, $kelases, true)
                                    ? 'bg-primary text-on-primary border-transparent shadow-sm'
                                    : 'bg-surface-container-lowest text-on-surface-variant border-outline-variant/40 hover:border-outline hover:bg-surface-container-high' }}">
                                {{ $k }}
                            </button>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('kelases')" />
                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="px-6 py-4 border-t border-outline-variant/15 flex items-center justify-end gap-2 bg-surface-container-low/30">
                <x-button variant="ghost" type="button" x-on:click="show = false">
                    Batal
                </x-button>
                <x-button type="submit" wire:loading.attr="disabled"
                    variant="{{ $editingId ? 'secondary' : 'primary' }}">
                    <span wire:loading.remove wire:target="save">
                        @if ($editingId)
                            <x-heroicon-o-check class="w-4 h-4" />
                        @else
                            <x-heroicon-o-plus class="w-4 h-4" />
                        @endif
                    </span>
                    <span wire:loading wire:target="save">
                        <svg class="animate-spin w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                    </span>
                    {{ $editingId ? 'Simpan Perubahan' : 'Tambah Jadwal' }}
                </x-button>
            </div>
        </form>
        </div>
    </div>

    {{-- ==================== DELETE CONFIRMATION ==================== --}}
    <template x-teleport="body">
        <div x-show="openDelete" x-cloak x-on:keydown.escape.window="openDelete = false"
            class="fixed inset-0 z-50 flex items-center justify-center p-4">

            <div x-show="openDelete" x-transition:enter="ease-out duration-200"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" class="absolute inset-0 bg-on-surface/40"
                x-on:click="openDelete = false"></div>

            <div x-show="openDelete" x-transition:enter="ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="relative w-full max-w-sm bg-surface-container-lowest rounded-xl shadow-xl p-5">

                <div class="flex items-start gap-3">
                    <div
                        class="w-10 h-10 rounded-full bg-error-container flex items-center justify-center text-error shrink-0">
                        <x-heroicon-o-exclamation-triangle class="w-5 h-5" />
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-on-surface tracking-tight">Hapus jadwal</h3>
                        <p class="mt-1.5 text-sm text-on-surface-variant leading-relaxed">
                            Jadwal <span class="font-bold text-on-surface" x-text="deleteName"></span> akan dihapus
                            permanen beserta data kelas terkait. Aksi ini tidak bisa dibatalkan.
                        </p>
                    </div>
                </div>

                <div class="mt-5 flex justify-end gap-2">
                    <x-button variant="ghost" x-on:click="openDelete = false">Batal</x-button>
                    <x-button variant="danger" x-on:click="$wire.delete(deleteId); openDelete = false"
                        wire:loading.attr="disabled">
                        <x-heroicon-o-trash class="w-4 h-4" />
                        Hapus
                    </x-button>
                </div>
            </div>
        </div>
    </template>
</div>
