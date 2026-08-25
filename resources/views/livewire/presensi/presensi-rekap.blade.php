<div>
    <div
        class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs px-5 sm:px-6 py-5 sm:py-6 mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-md bg-primary-fixed/25 text-primary flex items-center justify-center shrink-0">
                <x-heroicon-o-document-chart-bar class="w-6 h-6" />
            </div>
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-on-surface tracking-tight mt-1.5">Rekap Presensi</h2>
                <p class="text-sm text-on-surface-variant font-medium mt-0.5">Pantau kehadiran santri per kelas, per hari,
                    atau per rentang tanggal.</p>
            </div>
        </div>
    </div>

    <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs p-4 sm:p-5 mb-5">
        <div class="flex flex-col lg:flex-row lg:items-center gap-3">
            <div class="relative flex-1 min-w-55">
                <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-outline">
                    <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                </div>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama santri..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-lg text-sm font-medium border border-outline-variant/60 bg-surface-container-lowest focus:border-primary focus:ring-2 focus:ring-primary-container/30 outline-none transition-all">
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 lg:w-auto lg:flex-none">
                <x-input type="date" wire:model="tanggalMulai" title="Dari tanggal" />
                <x-input type="date" wire:model="tanggalSelesai" title="Sampai tanggal" />
                <x-select wire:model.live="kelas">
                    <option value="">Semua Kelas</option>
                    @foreach ($kelasOptions as $k)
                        <option value="{{ $k }}">{{ $k }}</option>
                    @endforeach
                </x-select>
                @if ($search || $kelas || $tanggalMulai || $tanggalSelesai)
                    <button wire:click="resetFilters"
                        class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-lg text-sm font-semibold text-on-surface-variant bg-surface-container hover:bg-surface-container-high transition">
                        <x-heroicon-o-x-mark class="w-4 h-4" />
                        Reset
                    </button>
                @endif
            </div>
        </div>
    </div>

    {{-- Ringkasan Total Per Status --}}
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 sm:gap-4 mb-6">
        @foreach ($statusLabels as $kode => $label)
            @php
                $colors = [
                    'H' => ['bg' => 'bg-attendance-h', 'text' => 'text-attendance-h', 'soft' => 'bg-attendance-h/10'],
                    'A' => ['bg' => 'bg-attendance-a', 'text' => 'text-attendance-a', 'soft' => 'bg-attendance-a/10'],
                    'S' => ['bg' => 'bg-attendance-s', 'text' => 'text-attendance-s', 'soft' => 'bg-attendance-s/10'],
                    'I' => ['bg' => 'bg-attendance-i', 'text' => 'text-attendance-i', 'soft' => 'bg-attendance-i/10'],
                    'T' => ['bg' => 'bg-attendance-t', 'text' => 'text-attendance-t', 'soft' => 'bg-attendance-t/10'],
                ];
            @endphp
            <div
                class="bg-surface-container-lowest p-4 rounded-md border border-outline-variant/10 shadow-xs flex items-center gap-3">
                <span
                    class="inline-flex items-center justify-center w-10 h-10 rounded-lg {{ $colors[$kode]['soft'] }} {{ $colors[$kode]['text'] }} text-base font-extrabold shrink-0">
                    {{ $kode }}
                </span>
                <div>
                    <div class="text-2xl font-extrabold text-on-surface leading-none tabular-nums">
                        {{ $totals[$kode] ?? 0 }}</div>
                    <div class="text-xs font-semibold text-on-surface-variant mt-1">{{ $label }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-outline-variant/20">
                <thead class="bg-surface-container/60">
                    <tr>
                        <th
                            class="px-5 py-3.5 text-left text-xs font-extrabold text-on-surface-variant">
                            Tanggal</th>
                        <th
                            class="px-5 py-3.5 text-left text-xs font-extrabold text-on-surface-variant">
                            Mata Pelajaran</th>
                        <th
                            class="px-5 py-3.5 text-left text-xs font-extrabold text-on-surface-variant hidden md:table-cell">
                            Santri</th>
                        <th
                            class="px-5 py-3.5 text-left text-xs font-extrabold text-on-surface-variant hidden lg:table-cell">
                            Pengajar</th>
                        <th
                            class="px-5 py-3.5 text-center text-xs font-extrabold text-on-surface-variant">
                            Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/15 bg-surface-container-lowest">
                    @forelse ($rekap as $item)
                        <tr wire:key="rekap-row-{{ $item->id }}"
                            class="hover:bg-surface-container-low/60 transition-colors">
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-on-surface">{{ $item->tanggal->format('d M Y') }}</div>
                                <div class="text-xs font-semibold text-primary mt-0.5">{{ $item->jadwal->kbm_ke }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="text-sm font-extrabold text-on-surface">{{ $item->jadwal->mata_pelajaran }}
                                </div>
                                @if ($item->jadwal->kelases->isNotEmpty())
                                    <div class="flex flex-wrap gap-1 mt-1">
                                        @foreach ($item->jadwal->kelases as $kelasRel)
                                            <span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded-sm bg-surface-container text-xs font-bold text-on-surface-variant">{{ $kelasRel->kelas_kmi }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap hidden md:table-cell">
                                <div class="flex items-center gap-2.5">
                                    <x-avatar :name="$item->santri->nama" />
                                    <div>
                                        <div class="text-sm font-bold text-on-surface">{{ $item->santri->nama }}</div>
                                        @if (!empty($item->santri->nis))
                                            <div class="text-xs font-medium text-outline">NIS: {{ $item->santri->nis }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap hidden lg:table-cell">
                                <span class="text-sm font-semibold text-on-surface">
                                    {{ $item->guru->nama ?? ($item->jadwal->guru->nama ?? ($item->jadwal->pengajar_label ?? '-')) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-center">
                                @php
                                    $badge = [
                                        'H' => 'bg-attendance-h/10 text-attendance-h',
                                        'A' => 'bg-attendance-a/10 text-attendance-a',
                                        'S' => 'bg-attendance-s/10 text-attendance-s',
                                        'I' => 'bg-attendance-i/10 text-attendance-i',
                                        'T' => 'bg-attendance-t/10 text-attendance-t',
                                    ];
                                @endphp
                                <span
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-extrabold {{ $badge[$item->status] }}">
                                    {{ $statusLabels[$item->status] ?? $item->status }}
                                    <span class="opacity-70 font-bold">{{ $item->status }}</span>
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div
                                        class="w-14 h-14 rounded-lg bg-surface-container flex items-center justify-center text-outline">
                                        <x-heroicon-o-document-chart-bar class="w-6 h-6" />
                                    </div>
                                    <div>
                                        <p class="text-base font-extrabold text-on-surface">Belum ada data presensi</p>
                                        <p class="text-sm font-medium text-outline mt-1">Input presensi terlebih dahulu
                                            atau sesuaikan filter.</p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($rekap->isNotEmpty())
            <div class="px-5 py-3 border-t border-outline-variant/15 flex items-center justify-between gap-3 flex-wrap">
                <span class="text-xs font-semibold text-outline tabular-nums">{{ $rekap->count() }} record</span>
            </div>
        @endif
    </div>
</div>
