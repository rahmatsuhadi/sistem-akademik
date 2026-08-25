<div>
    <div
        class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs px-5 sm:px-6 py-5 sm:py-6 mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-md bg-primary-fixed/25 text-primary flex items-center justify-center shrink-0">
                <x-heroicon-o-clipboard-document-check class="w-6 h-6" />
            </div>
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-on-surface tracking-tight mt-1.5">Input Presensi</h2>
                <p class="text-sm text-on-surface-variant font-medium mt-0.5">Pilih slot jadwal untuk mengisi presensi
                    santri.</p>
            </div>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="mb-5 flex items-center gap-3 p-4 bg-primary-fixed/20 border border-primary-fixed-dim/50 rounded-md">
            <div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary shrink-0">
                <x-heroicon-o-check class="w-6 h-6" />
            </div>
            <p class="text-sm font-semibold text-on-primary-fixed-variant">{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs p-4 sm:p-5 mb-5">
        <div class="flex flex-col lg:flex-row lg:items-center gap-3">
            <div class="relative flex-1 min-w-55">
                <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-outline">
                    <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                </div>
                <input type="text" wire:model.live.debounce.300ms="search"
                    placeholder="Cari mata pelajaran atau pengajar..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-lg text-sm font-medium border border-outline-variant/60 bg-surface-container-lowest focus:border-primary focus:ring-2 focus:ring-primary-container/30 outline-none transition-all">
            </div>

            <div class="grid grid-cols-2 gap-3 lg:w-auto lg:flex-none">
                <x-select wire:model.live="hari">
                    <option value="">Semua Hari</option>
                    @foreach ($hariOptions as $h)
                        <option value="{{ $h }}">{{ $h }}</option>
                    @endforeach
                </x-select>

                <x-select wire:model.live="kelas">
                    <option value="">Semua Kelas</option>
                    @foreach ($kelasOptions as $k)
                        <option value="{{ $k }}">{{ $k }}</option>
                    @endforeach
                </x-select>

                <div>
                    <x-input type="date" wire:model.live="tanggal" title="Tanggal presensi" />
                </div>
            </div>

            @if ($search || $hari || $kelas)
                <button wire:click="resetFilters"
                    class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-lg text-sm font-semibold text-on-surface-variant bg-surface-container hover:bg-surface-container-high transition">
                    <x-heroicon-o-x-mark class="w-4 h-4" />
                    Reset
                </button>
            @endif
        </div>
    </div>

    <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-outline-variant/20">
                <thead class="bg-surface-container/60">
                    <tr>
                        <th
                            class="px-5 py-3.5 text-left text-xs font-extrabold text-on-surface-variant">
                            Hari / Waktu</th>
                        <th
                            class="px-5 py-3.5 text-left text-xs font-extrabold text-on-surface-variant">
                            Mata Pelajaran</th>
                        <th
                            class="px-5 py-3.5 text-left text-xs font-extrabold text-on-surface-variant hidden md:table-cell">
                            Kelas</th>
                        <th
                            class="px-5 py-3.5 text-left text-xs font-extrabold text-on-surface-variant hidden lg:table-cell">
                            Pengajar</th>
                        <th
                            class="px-5 py-3.5 text-center text-xs font-extrabold text-on-surface-variant">
                            Status</th>
                        <th
                            class="px-5 py-3.5 text-right text-xs font-extrabold text-on-surface-variant">
                            Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/15 bg-surface-container-lowest">
                    @forelse ($jadwals as $jadwal)
                        <tr wire:key="presensi-jadwal-{{ $jadwal->id }}"
                            class="hover:bg-surface-container-low/60 transition-colors group">
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="text-sm font-extrabold text-on-surface">{{ $jadwal->hari }}</div>
                                <div class="text-xs font-semibold text-primary mt-0.5">{{ $jadwal->kbm_ke }}</div>
                                <div class="text-xs font-medium text-outline tabular-nums">
                                    {{ $jadwal->jam_mulai }} – {{ $jadwal->jam_selesai }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="text-sm font-extrabold text-on-surface">{{ $jadwal->mata_pelajaran }}</div>
                                @if (filled($jadwal->buku))
                                    <div class="text-xs font-medium text-on-surface-variant mt-0.5">
                                        {{ $jadwal->buku }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap hidden md:table-cell">
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($jadwal->kelases as $kelasRel)
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-sm bg-surface-container text-xs font-bold text-on-surface-variant">{{ $kelasRel->kelas_kmi }}</span>
                                    @endforeach
                                </div>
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
                                    <span
                                        class="text-sm font-semibold text-on-surface">{{ $jadwal->guru->nama ?? ($jadwal->pengajar_label ?? '-') }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-center">
                                @php
                                    $isFilled = in_array($jadwal->id, $filledJadwalIds, true);
                                @endphp
                                @if ($isFilled)
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-extrabold bg-primary-fixed/30 text-primary">
                                        <x-heroicon-o-check-circle class="w-4 h-4" />
                                        Terpresensi
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-surface-container text-on-surface-variant">
                                        <x-heroicon-o-clock class="w-4 h-4" />
                                        Belum diisi
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-right">
                                <a href="{{ route('presensi.input', $jadwal->id) }}" wire:navigate>
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-sm font-semibold text-on-primary bg-primary border border-transparent hover:bg-primary-container hover:text-on-primary-container transition-all duration-200 active:scale-[0.98]">
                                        <x-heroicon-o-pencil-square class="w-4 h-4" />
                                        Isi
                                    </span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div
                                        class="w-14 h-14 rounded-lg bg-surface-container flex items-center justify-center text-outline">
                                        <x-heroicon-o-clipboard-document-list class="w-6 h-6" />
                                    </div>
                                    <div>
                                        <p class="text-base font-extrabold text-on-surface">Tidak ada jadwal</p>
                                        <p class="text-sm font-medium text-outline mt-1">Tambahkan jadwal atau sesuaikan
                                            filter.</p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
