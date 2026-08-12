<div x-data="{ openForm: @entangle('showForm').live, openDelete: false, selectedId: null, deletingKbm: '', deletingTitle: '' }">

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
        <x-button @click="openForm = true; $wire.openCreate()" wire:loading.attr="disabled">
            <x-heroicon-o-plus class="w-4 h-4" />
            Tambah Jadwal
        </x-button>
    </div>

    @if (session()->has('success'))
        <div class="mb-5 flex items-center gap-3 p-4 bg-primary-fixed/20 border border-primary-fixed-dim/50 rounded-md"
            x-data x-cloak x-show="true" x-transition>
            <div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary shrink-0">
                <x-heroicon-o-check class="w-6 h-6" />
            </div>
            <p class="text-sm font-semibold text-on-primary-fixed-variant">{{ session('success') }}</p>
            <button class="ml-auto text-on-surface-variant hover:text-on-surface"
                x-on:click="$root.remove()">&times;</button>
        </div>
    @endif

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
        <div
            class="bg-surface-container-lowest p-4 rounded-md border border-outline-variant/10 shadow-xs flex items-center gap-3">
            <div
                class="w-10 h-10 rounded-md bg-surface-container flex items-center justify-center text-primary shrink-0">
                <x-heroicon-o-calendar class="w-5 h-5" />
            </div>
            <div>
                <div class="text-2xl font-extrabold text-on-surface leading-none">{{ $filledCount }}</div>
                <div class="text-[11px] font-semibold text-on-surface-variant mt-1">Slot terisi</div>
            </div>
        </div>
        <div
            class="bg-surface-container-lowest p-4 rounded-md border border-outline-variant/10 shadow-xs flex items-center gap-3">
            <div
                class="w-10 h-10 rounded-md bg-primary-fixed/40 flex items-center justify-center text-primary shrink-0">
                <x-heroicon-o-users class="w-5 h-5" />
            </div>
            <div>
                <div class="text-2xl font-extrabold text-primary leading-none">{{ count($kelasOptions) }}</div>
                <div class="text-[11px] font-semibold text-on-surface-variant mt-1">Kelas KMI</div>
            </div>
        </div>
        <div
            class="bg-surface-container-lowest p-4 rounded-md border border-outline-variant/10 shadow-xs flex items-center gap-3">
            <div
                class="w-10 h-10 rounded-md bg-secondary-fixed/40 flex items-center justify-center text-secondary shrink-0">
                <x-heroicon-o-clock class="w-5 h-5" />
            </div>
            <div>
                <div class="text-2xl font-extrabold text-on-surface leading-none">{{ count($optionsKbm) }}</div>
                <div class="text-[11px] font-semibold text-on-surface-variant mt-1">Slot KBM / hari</div>
            </div>
        </div>
        <div
            class="bg-surface-container-lowest p-4 rounded-md border border-outline-variant/10 shadow-xs flex items-center gap-3">
            <div
                class="w-10 h-10 rounded-md bg-tertiary-fixed/40 flex items-center justify-center text-tertiary shrink-0">
                <x-heroicon-o-academic-cap class="w-5 h-5" />
            </div>
            <div>
                <div class="text-2xl font-extrabold text-tertiary leading-none">{{ count($semuaGuru) }}</div>
                <div class="text-[11px] font-semibold text-on-surface-variant mt-1">Pengajar tersedia</div>
            </div>
        </div>
    </div>

    <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs p-4 sm:p-5 mb-5">
        <div class="flex flex-col gap-4">
            <div class="flex flex-wrap items-center gap-2">
                @foreach ($hariOptions as $day)
                    <button wire:click="$set('hari', '{{ $day }}')" wire:loading.attr="disabled"
                        class="inline-flex items-center px-3.5 py-2 rounded-sm text-sm font-bold transition-all duration-200 {{ $this->hari === $day ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container text-on-surface-variant hover:bg-surface-container-high' }}">
                        {{ $day }}
                    </button>
                @endforeach
            </div>

            <div class="flex flex-col lg:flex-row lg:items-center gap-3">
                <div class="relative flex-1 min-w-55">
                    <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-outline">
                        <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                    </div>
                    <input type="text" wire:model.live.debounce.300ms="search"
                        placeholder="Cari mata pelajaran, buku, atau pengajar..."
                        class="w-full pl-10 pr-4 py-2.5 rounded-lg text-sm font-medium border border-outline-variant/60 bg-surface-container-lowest focus:border-primary focus:ring-2 focus:ring-primary-container/30 outline-none transition-all">
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 lg:w-auto lg:flex-none">
                    <x-select wire:model.live="kelas">
                        <option value="">Semua Kelas</option>
                        @foreach ($kelasOptions as $k)
                            <option value="{{ $k }}">{{ $k }}</option>
                        @endforeach
                    </x-select>

                    @if ($search || $kelas)
                        <button wire:click="resetFilters"
                            class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-lg text-sm font-semibold text-on-surface-variant bg-surface-container hover:bg-surface-container-high transition">
                            <x-heroicon-o-x-mark class="w-4 h-4" />
                            Reset
                        </button>
                    @endif

                    <!-- Toggle Grid / List -->
                    <div class="inline-flex items-center rounded-sm bg-surface-container p-1 lg:col-span-1">
                        <button wire:click="$set('view', 'grid')"
                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-md text-sm font-bold transition-all {{ $view === 'grid' ? 'bg-surface-container-lowest text-primary shadow-sm' : 'text-on-surface-variant' }}">
                            <x-heroicon-o-squares-2x2 class="w-4 h-4" />
                            <span class="hidden sm:inline">Matriks</span>
                        </button>
                        <button wire:click="$set('view', 'list')"
                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-md text-sm font-bold transition-all {{ $view === 'list' ? 'bg-surface-container-lowest text-primary shadow-sm' : 'text-on-surface-variant' }}">
                            <x-heroicon-o-list-bullet class="w-4 h-4" />
                            <span class="hidden sm:inline">List</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (session()->has('error'))
        <div class="mb-5 flex items-center gap-3 p-4 bg-error-container border border-error/30 rounded-md">
            <div class="w-8 h-8 rounded-full bg-error flex items-center justify-center text-on-error shrink-0">
                <x-heroicon-o-exclamation-triangle class="w-6 h-6" />
            </div>
            <p class="text-sm font-semibold text-on-error-container">{{ session('error') }}</p>
        </div>
    @endif

    @if ($view === 'grid')
        <div class="space-y-6">
            @php
                $sessionsMeta = collect($gridBySession)->except('_filled');
                $sessions = ['Pagi', 'Siang', 'Sore', 'Malam'];
                $sessionStyle = [
                    'Pagi' => ['chip' => 'bg-primary-fixed/40 text-primary', 'bar' => 'bg-primary/80'],
                    'Siang' => ['chip' => 'bg-tertiary-fixed/50 text-tertiary', 'bar' => 'bg-tertiary/80'],
                    'Sore' => ['chip' => 'bg-secondary-fixed/50 text-secondary', 'bar' => 'bg-secondary/80'],
                    'Malam' => [
                        'chip' => 'bg-surface-container-high text-on-surface-variant',
                        'bar' => 'bg-outline/80',
                    ],
                ];
            @endphp

            @foreach ($sessions as $session)
                @continue(!isset($gridBySession[$session]))
                @php
                    $cells = $gridBySession[$session];
                    $sessionCount = collect($cells)->sum(fn($c) => $c['items']->count());
                    $style = $sessionStyle[$session];
                @endphp
                <section>
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-1 h-6 rounded-full {{ $style['bar'] }}"></div>
                        <h3 class="text-base font-extrabold text-on-surface tracking-tight">{{ $session }}</h3>
                        <span
                            class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-bold {{ $style['chip'] }}">
                            {{ $sessionCount }} slot
                        </span>
                        <div class="flex-1 border-t border-outline-variant/20"></div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4">
                        @foreach ($cells as $kbm => $cell)
                            <div
                                class="rounded-md border border-outline-variant/20 bg-surface-container-lowest overflow-hidden flex flex-col">
                                <div
                                    class="px-3.5 py-2.5 bg-surface-container/60 border-b border-outline-variant/15 flex items-center justify-between gap-2">
                                    <span
                                        class="text-sm font-extrabold text-on-surface tracking-wide">{{ $kbm }}</span>
                                    <span class="text-xs font-semibold text-outline tabular-nums">
                                        {{ $cell['jam_mulai'] }} – {{ $cell['jam_selesai'] }}
                                    </span>
                                </div>

                                <div class="p-3 flex-1 flex flex-col gap-2.5">
                                    @forelse ($cell['items'] as $item)
                                        <div
                                            class="rounded-md border border-primary-fixed-dim bg-primary-fixed/20 px-3 py-2.5 group relative">
                                            <div class="flex items-start justify-between gap-2">
                                                <div class="min-w-0">
                                                    <p
                                                        class="text-sm font-extrabold text-on-surface leading-snug truncate">
                                                        {{ $item->mata_pelajaran }}</p>
                                                    <p
                                                        class="text-[11px] font-semibold text-on-surface-variant mt-0.5 truncate">
                                                        {{ $item->pengajar ?? ($item->guru->nama ?? ($item->pengajar_label ?? '-')) }}
                                                    </p>
                                                </div>
                                                <div
                                                    class="flex items-center gap-1 shrink-0 opacity-0 group-hover:opacity-100 transition-opacity">
                                                    <button wire:click="edit({{ $item->id }})"
                                                        @click="openForm = true"
                                                        class="p-1.5 rounded-md text-on-surface-variant hover:text-primary hover:bg-primary-fixed/30 transition"
                                                        title="Edit">
                                                        <x-heroicon-o-pencil-square class="w-4 h-4" />
                                                    </button>
                                                    <button
                                                        @click="openDelete = true; selectedId = {{ $item->id }}; deletingKbm = '{{ $kbm }}'; deletingTitle = '{{ addslashes($item->mata_pelajaran) }}'"
                                                        class="p-1.5 rounded-md text-on-surface-variant hover:text-error hover:bg-error-container/40 transition"
                                                        title="Hapus">
                                                        <x-heroicon-o-trash class="w-4 h-4" />
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="flex flex-wrap gap-1 mt-2">
                                                @foreach ($item->kelases as $kelasRel)
                                                    <span
                                                        class="inline-flex items-center px-2 py-0.5 rounded-sm bg-surface-container-lowest border border-outline-variant/30 text-[10px] font-bold text-on-surface-variant">
                                                        {{ $kelasRel->kelas_kmi }}
                                                    </span>
                                                @endforeach
                                                @if (filled($item->buku))
                                                    <span
                                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-sm bg-surface-container text-xs font-semibold text-on-surface-variant">
                                                        <x-heroicon-o-book-open class="w-4 h-4" />
                                                        {{ $item->buku }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @empty
                                        <div
                                            class="flex-1 flex flex-col items-center justify-center gap-1.5 py-4 rounded-md border border-dashed border-outline-variant/40 bg-surface-container-low/40 text-on-surface-variant/70">
                                            <x-heroicon-o-plus class="w-4 h-4" />
                                            <span class="text-sm font-semibold">Kosong</span>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    @else
        <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-outline-variant/20">
                    <thead class="bg-surface-container/60">
                        <tr>
                            <th
                                class="px-5 py-3.5 text-left text-[11px] font-extrabold text-on-surface-variant uppercase tracking-wider">
                                Hari / KBM</th>
                            <th
                                class="px-5 py-3.5 text-left text-[11px] font-extrabold text-on-surface-variant uppercase tracking-wider">
                                Mata Pelajaran</th>
                            <th
                                class="px-5 py-3.5 text-left text-[11px] font-extrabold text-on-surface-variant uppercase tracking-wider hidden md:table-cell">
                                Kelas</th>
                            <th
                                class="px-5 py-3.5 text-left text-[11px] font-extrabold text-on-surface-variant uppercase tracking-wider hidden lg:table-cell">
                                Pengajar</th>
                            <th
                                class="px-5 py-3.5 text-right text-[11px] font-extrabold text-on-surface-variant uppercase tracking-wider">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/15 bg-surface-container-lowest">
                        @forelse ($list as $item)
                            <tr wire:key="jadwal-row-{{ $item->id }}"
                                class="hover:bg-surface-container-low/60 transition-colors group">
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="text-sm font-extrabold text-on-surface">{{ $item->hari }}</div>
                                    <div class="text-xs font-semibold text-primary mt-0.5">{{ $item->kbm_ke }}</div>
                                    <div class="text-[11px] font-medium text-outline tabular-nums">
                                        {{ $item->jam_mulai }} – {{ $item->jam_selesai }}</div>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="text-sm font-extrabold text-on-surface">{{ $item->mata_pelajaran }}
                                    </div>
                                    @if (filled($item->buku))
                                        <div class="text-xs font-medium text-on-surface-variant mt-0.5">
                                            {{ $item->buku }}</div>
                                    @endif
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap hidden md:table-cell">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach ($item->kelases as $kelasRel)
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded-sm bg-surface-container text-[11px] font-bold text-on-surface-variant">{{ $kelasRel->kelas_kmi }}</span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap hidden lg:table-cell">
                                    <div class="flex items-center gap-2">
                                        @if ($item->guru)
                                            <x-avatar :name="$item->guru->nama" />
                                        @else
                                            <div
                                                class="w-7 h-7 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant">
                                                <x-heroicon-o-user class="w-4 h-4" />
                                            </div>
                                        @endif
                                        <span
                                            class="text-sm font-semibold text-on-surface">{{ $item->pengajar ?? ($item->guru->nama ?? ($item->pengajar_label ?? '-')) }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-right">
                                    <div
                                        class="flex items-center justify-end gap-1 opacity-70 group-hover:opacity-100 transition-opacity">
                                        <button wire:click="edit({{ $item->id }})" @click="openForm = true">
                                            <span
                                                class="inline-flex items-center justify-center p-2 rounded-lg text-on-surface-variant hover:text-primary hover:bg-primary-fixed/30 transition"
                                                title="Edit">
                                                <x-heroicon-o-pencil-square class="w-4 h-4" />
                                            </span>
                                        </button>
                                        <button
                                            @click="openDelete = true; selectedId = {{ $item->id }}; deletingKbm = '{{ $item->kbm_ke }}'; deletingTitle = '{{ addslashes($item->mata_pelajaran) }}'"
                                            class="inline-flex items-center justify-center p-2 rounded-lg text-on-surface-variant hover:text-error hover:bg-error-container/40 transition"
                                            title="Hapus">
                                            <x-heroicon-o-trash class="w-4 h-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-16 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <div
                                            class="w-14 h-14 rounded-lg bg-surface-container flex items-center justify-center text-outline">
                                            <x-heroicon-o-calendar class="w-6 h-6" />
                                        </div>
                                        <div>
                                            <p class="text-base font-extrabold text-on-surface">Jadwal tidak ditemukan
                                            </p>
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
            @if ($list->hasPages())
                <div class="px-5 py-3 border-t border-outline-variant/15">
                    {{ $list->links() }}
                </div>
            @endif
        </div>
    @endif

    <template x-teleport="body">
        <div x-show="openForm" x-cloak x-on:keydown.escape.window="openForm = false"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto">
            <div x-show="openForm" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-150"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="absolute inset-0 bg-on-surface/40" x-on:click="openForm = false"></div>

            <div x-show="openForm" x-transition:enter="ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="relative w-full max-w-2xl bg-surface-container-lowest rounded-xl shadow-xl my-8">

                <div
                    class="flex items-start justify-between gap-4 border-b border-outline-variant/15 px-5 sm:px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-11 h-11 rounded-md bg-primary-fixed/25 text-primary flex items-center justify-center shrink-0">
                            <x-heroicon-o-calendar class="w-6 h-6" />
                        </div>
                        <div>
                            <h3 class="text-lg font-extrabold text-on-surface tracking-tight"
                                x-text="$wire.editingId ? 'Edit Jadwal' : 'Tambah Jadwal'"></h3>
                            <p class="text-xs font-medium text-on-surface-variant mt-0.5">Atur slot KBM, mapel, kelas,
                                dan pengajar.</p>
                        </div>
                    </div>
                    <button x-on:click="openForm = false" type="button"
                        class="text-outline hover:text-on-surface p-1 rounded-lg hover:bg-surface-container transition">
                        <x-heroicon-o-x-mark class="w-5 h-5" />
                    </button>
                </div>

                <form wire:submit="save" class="p-5 sm:p-6 space-y-5 overflow-y-auto max-h-[70vh]">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="hari" value="Hari" :required="true" />
                            <x-select id="hari" wire:model="form.hari" :error="$errors->has('form.hari')">
                                @foreach ($optionsHari as $h)
                                    <option value="{{ $h }}">{{ $h }}</option>
                                @endforeach
                            </x-select>
                            <x-input-error :messages="$errors->get('form.hari')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="kbm" value="KBM Ke" :required="true" />
                            <x-select id="kbm" wire:model="form.kbm_ke" :error="$errors->has('form.kbm_ke')">
                                @foreach ($optionsKbm as $kbm => $slot)
                                    <option value="{{ $kbm }}">{{ $kbm }} ·
                                        {{ $slot['jam_mulai'] }} – {{ $slot['jam_selesai'] }}</option>
                                @endforeach
                            </x-select>
                            <x-input-error :messages="$errors->get('form.kbm_ke')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="jam_mulai" value="Jam Mulai" />
                            <x-input id="jam_mulai" wire:model="form.jam_mulai" type="time" :error="$errors->has('form.jam_mulai')" />
                            <x-input-error :messages="$errors->get('form.jam_mulai')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="jam_selesai" value="Jam Selesai" />
                            <x-input id="jam_selesai" wire:model="form.jam_selesai" type="time"
                                :error="$errors->has('form.jam_selesai')" />
                            <x-input-error :messages="$errors->get('form.jam_selesai')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="mata_pelajaran" value="Mata Pelajaran" :required="true" />
                            <x-input id="mata_pelajaran" wire:model="form.mata_pelajaran" type="text"
                                placeholder="cth. Matematika / IPA" :error="$errors->has('form.mata_pelajaran')" />
                            <x-input-error :messages="$errors->get('form.mata_pelajaran')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="buku" value="Buku Pegangan" />
                            <x-input id="buku" wire:model="form.buku" type="text"
                                placeholder="cth. Buku Matematika Kelas 2" :error="$errors->has('form.buku')" />
                            <x-input-error :messages="$errors->get('form.buku')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-input-label value="Kelas (bisa lebih dari satu)" :required="true" />
                        <div class="flex flex-wrap gap-2">
                            @foreach ($optionsKelas as $k)
                                <button type="button" wire:key="kelas-{{ $k }}"
                                    wire:click="toggleKelas('{{ $k }}')"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border text-xs font-bold cursor-pointer select-none transition-all
                                    {{ in_array($k, $kelases) ? 'bg-primary text-on-primary border-primary shadow-sm' : 'bg-surface-container-lowest border-outline-variant/60 text-on-surface-variant hover:border-primary/60' }}">
                                    @if (in_array($k, $kelases))
                                        <x-heroicon-o-check class="w-3.5 h-3.5 shrink-0" />
                                    @endif
                                    {{ $k }}
                                </button>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('kelases')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label value="Pengajar" />
                        <x-select wire:model="form.guru_id" :error="$errors->has('form.guru_id')">
                            <option value="">-- Pilih Guru Terdaftar --</option>
                            @foreach ($semuaGuru as $id => $nama)
                                <option value="{{ $id }}">{{ $nama }}</option>
                            @endforeach
                        </x-select>
                        <x-input-error :messages="$errors->get('form.guru_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="pengajar_label" value="Pengajar Custom (opsional)" />
                        <x-input id="pengajar_label" wire:model="form.pengajar_label" type="text"
                            placeholder="cth. WALI KELAS / AYAH / wali santri" :error="$errors->has('form.pengajar_label')" />
                        <p class="text-[11px] font-medium text-on-surface-variant/80 mt-1.5">Gunakan bila pengajar
                            bukan guru terdaftar.</p>
                        <x-input-error :messages="$errors->get('form.pengajar_label')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end gap-3 border-t border-outline-variant/15 pt-4">
                        <button x-on:click="openForm = false" type="button"
                            class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold rounded-lg text-on-surface-variant border-transparent hover:bg-surface-container-high transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-semibold rounded-xl text-on-primary bg-primary border border-transparent hover:bg-primary-container hover:text-on-primary-container transition-all duration-200 shadow-sm focus:outline-none focus:ring-2 focus:ring-primary/40 focus:ring-offset-1 active:scale-[0.98]"
                            wire:loading.attr="disabled" wire:target="save">
                            <span wire:loading.remove wire:target="save">Simpan Jadwal</span>
                            <span wire:loading wire:target="save">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>

    <template x-teleport="body">
        <div x-show="openDelete" x-cloak x-on:keydown.escape.window="openDelete = false"
            class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div x-show="openDelete" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-150"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="absolute inset-0 bg-on-surface/40" x-on:click="openDelete = false"></div>

            <div x-show="openDelete" x-transition:enter="ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="relative w-full max-w-sm bg-surface-container-lowest rounded-xl shadow-xl p-5">
                <h3 class="text-base font-extrabold text-on-surface tracking-tight">Hapus jadwal</h3>
                <p class="mt-2 text-sm text-on-surface-variant leading-relaxed">
                    <span class="font-bold text-on-surface" x-text="deletingTitle"></span>
                    pada slot <span class="font-bold text-on-surface" x-text="deletingKbm"></span> akan dihapus
                    permanen. Aksi ini tidak bisa dibatalkan.
                </p>
                <div class="mt-5 flex justify-end gap-2">
                    <x-button variant="ghost" x-on:click="openDelete = false">Batal</x-button>
                    <x-button variant="danger" x-on:click="$wire.delete(selectedId); openDelete = false"
                        wire:loading.attr="disabled">
                        Hapus
                    </x-button>
                </div>
            </div>
        </div>
    </template>
</div>
