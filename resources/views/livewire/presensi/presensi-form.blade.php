<div>
    {{-- Header Kartu Konteks Jadwal --}}
    <div
        class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs px-5 sm:px-6 py-5 sm:py-6 mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div
                class="w-12 h-12 rounded-md bg-primary-fixed/25 text-primary flex items-center justify-center shrink-0">
                <x-heroicon-o-clipboard-document-check class="w-6 h-6" />
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-xl sm:text-2xl font-extrabold text-on-surface tracking-tight mt-1.5">
                        Presensi — {{ $jadwal->mata_pelajaran }}</h2>
                    @if ($sudahTerpresensi)
                        <span
                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-extrabold bg-primary-fixed/30 text-primary">
                            <x-heroicon-o-check-circle class="w-4 h-4" />
                            Sudah terpresensi
                        </span>
                    @else
                        <span
                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-bold bg-surface-container text-on-surface-variant">
                            <x-heroicon-o-clock class="w-4 h-4" />
                            Belum diisi
                        </span>
                    @endif
                </div>
                <p class="text-sm text-on-surface-variant font-medium mt-0.5">
                    {{ $jadwal->hari }}, {{ $jadwal->kbm_ke }} ({{ $jadwal->jam_mulai }} – {{ $jadwal->jam_selesai }})
                </p>
                <p class="flex items-center gap-1.5 text-sm font-semibold text-on-surface mt-1.5">
                    <span class="w-7 h-7 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant shrink-0">
                        <x-heroicon-o-user class="w-4 h-4" />
                    </span>
                    Pengampu:
                    <span class="text-primary">{{ $jadwal->guru->nama ?? ($jadwal->pengajar_label ?? '-') }}</span>
                </p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-1.5">
            @foreach ($kelasJadwal as $k)
                <span
                    class="inline-flex items-center px-2.5 py-1 rounded-sm bg-primary-fixed/30 text-on-primary-fixed-variant text-xs font-bold">
                    {{ $k }}
                </span>
            @endforeach
        </div>
    </div>

    @if (session()->has('success'))
        <div class="mb-5 flex items-center gap-3 p-4 bg-primary-fixed/20 border border-primary-fixed-dim/50 rounded-md"
            x-data x-cloak x-show="true" x-transition>
            <div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary shrink-0">
                <x-heroicon-o-check class="w-6 h-6" />
            </div>
            <p class="text-sm font-semibold text-on-primary-fixed-variant">{{ session('success') }}</p>
            <button class="ml-auto text-on-surface-variant hover:text-on-surface" x-on:click="$root.remove()">&times;</button>
        </div>
    @endif

    <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs p-4 sm:p-5 mb-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <x-input-label for="tanggal" value="Tanggal" :required="true" />
                <x-input id="tanggal" wire:model="tanggal" type="date" :error="$errors->has('tanggal')" />
                <x-input-error :messages="$errors->get('tanggal')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="guruId" value="Guru Pengajar" :required="true" />
                <x-select id="guruId" wire:model="guruId" :error="$errors->has('guruId')">
                    <option value="">-- Pilih Guru yang Mengajar --</option>
                    @foreach ($semuaGuru as $id => $nama)
                        <option value="{{ $id }}">{{ $nama }}</option>
                    @endforeach
                </x-select>
                <p class="text-xs font-medium text-on-surface-variant/80 mt-1.5">Pilih guru yang mengambil alih kelas
                    ini (termasuk badal / pengganti).</p>
                <x-input-error :messages="$errors->get('guruId')" class="mt-2" />
            </div>
        </div>
    </div>

    <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-outline-variant/15 flex items-center justify-between gap-3 flex-wrap">
            <div class="flex items-center gap-2">
                <h3 class="text-base font-extrabold text-on-surface tracking-tight">Daftar Santri</h3>
                <span class="inline-flex items-center px-2 py-0.5 rounded-sm bg-surface-container text-xs font-bold text-on-surface-variant">
                    {{ count($statuses) }} santri
                </span>
            </div>
            <div class="flex items-center gap-1.5 text-xs font-semibold text-outline">
                <span class="inline-flex items-center gap-1">
                    <span class="w-3 h-3 rounded-full bg-attendance-h inline-block"></span> Hadir
                </span>
                <span class="inline-flex items-center gap-1">
                    <span class="w-3 h-3 rounded-full bg-attendance-a inline-block"></span> Alpa
                </span>
                <span class="inline-flex items-center gap-1">
                    <span class="w-3 h-3 rounded-full bg-attendance-s inline-block"></span> Sakit
                </span>
                <span class="inline-flex items-center gap-1">
                    <span class="w-3 h-3 rounded-full bg-attendance-i inline-block"></span> Ijin
                </span>
                <span class="inline-flex items-center gap-1">
                    <span class="w-3 h-3 rounded-full bg-attendance-t inline-block"></span> Tugas
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-outline-variant/20">
                <thead class="bg-surface-container/60">
                    <tr>
                        <th
                            class="px-5 py-3.5 text-left text-xs font-extrabold text-on-surface-variant w-12">
                            No</th>
                        <th
                            class="px-5 py-3.5 text-left text-xs font-extrabold text-on-surface-variant">
                            Santri</th>
                        <th
                            class="px-5 py-3.5 text-center text-xs font-extrabold text-on-surface-variant">
                            Status Presensi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/15 bg-surface-container-lowest">
                    @forelse ($santris as $index => $santri)
                        <tr wire:key="presensi-row-{{ $santri->id }}"
                            class="hover:bg-surface-container-low/60 transition-colors">
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="text-sm font-bold text-outline tabular-nums">{{ $index + 1 }}</span>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    @if (!empty($santri->foto))
                                        <img src="{{ asset('storage/' . $santri->foto) }}"
                                            class="w-8 h-8 rounded-full object-cover" alt="Foto {{ $santri->nama }}">
                                    @else
                                        <x-avatar :name="$santri->nama" />
                                    @endif
                                    <div>
                                        <div class="text-sm font-extrabold text-on-surface">{{ $santri->nama }}</div>
                                        @if (!empty($santri->nis))
                                            <div class="text-xs font-semibold text-secondary">NIS: {{ $santri->nis }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-center gap-1.5">
                                    @foreach ($optionsStatus as $kode => $label)
                                        @php
                                            $active = $statuses[$santri->id] === $kode;
                                            $palette = [
                                                'H' => 'bg-attendance-h text-on-primary border-attendance-h',
                                                'A' => 'bg-attendance-a text-on-primary border-attendance-a',
                                                'S' => 'bg-attendance-s text-on-primary border-attendance-s',
                                                'I' => 'bg-attendance-i text-on-primary border-attendance-i',
                                                'T' => 'bg-attendance-t text-on-primary border-attendance-t',
                                            ];
                                        @endphp
                                        <button type="button" wire:key="status-{{ $santri->id }}-{{ $kode }}"
                                            wire:click="$set('statuses.{{ $santri->id }}', '{{ $kode }}')"
                                            title="{{ $label }}"
                                            class="inline-flex items-center justify-center w-10 h-10 rounded-lg border text-sm font-extrabold transition-all duration-200 active:scale-[0.95] cursor-pointer
                                            {{ $active
                                                ? $palette[$kode]
                                                : 'bg-surface-container-lowest border-outline-variant/60 text-on-surface-variant hover:border-outline hover:bg-surface-container' }}">
                                            {{ $kode }}
                                        </button>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div
                                        class="w-14 h-14 rounded-lg bg-surface-container flex items-center justify-center text-outline">
                                        <x-heroicon-o-users class="w-6 h-6" />
                                    </div>
                                    <div>
                                        <p class="text-base font-extrabold text-on-surface">Tidak ada santri</p>
                                        <p class="text-sm font-medium text-outline mt-1">Belum ada santri terdaftar pada
                                            kelas ini.</p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 sm:px-6 py-4 border-t border-outline-variant/15 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="text-xs font-semibold text-outline">Status default semua santri adalah <span
                    class="text-attendance-h font-extrabold">Hadir (H)</span>. Ubah sesuai kondisi.</p>
            <div class="flex items-center gap-3 w-full sm:w-auto">
                <a href="{{ route('presensi.index') }}" wire:navigate
                    class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold rounded-lg text-on-surface-variant border-transparent hover:bg-surface-container-high transition">
                    Batal
                </a>
                <button wire:click="save" wire:loading.attr="disabled" wire:target="save"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-semibold rounded-xl text-on-primary bg-primary border border-transparent hover:bg-primary-container hover:text-on-primary-container transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-primary/40 focus:ring-offset-1 active:scale-[0.98]">
                    <span wire:loading.remove wire:target="save">Simpan Presensi</span>
                    <span wire:loading wire:target="save">Menyimpan...</span>
                </button>
            </div>
        </div>
    </div>
</div>
