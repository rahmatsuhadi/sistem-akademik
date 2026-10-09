<div x-data="{ openDelete: false, selectedJadwalId: null }" class="space-y-6">

    <!-- Flash Message Notification -->
    @if (session()->has('message'))
        <div class="flex items-center gap-3 p-4 bg-primary-container/10 border border-primary/30 text-on-surface rounded-lg">
            <div class="w-7 h-7 rounded-full bg-primary text-on-primary-container flex items-center justify-center shrink-0 shadow-xs">
                <x-heroicon-o-check class="w-4 h-4" />
            </div>
            <p class="text-xs font-bold">{{ session('message') }}</p>
        </div>
    @endif

    <!-- Header Section -->
    <div class="space-y-4">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-4 border-b-2 border-primary">
            <div>
                <h3 class="text-xl sm:text-2xl font-black text-primary tracking-tight">Jadwal Pelajaran (KBM)</h3>
                <p class="text-xs text-on-surface-variant/80 mt-1">Daftar alokasi waktu dan pengajar per kelas</p>
            </div>

            <!-- Action Bar Buttons -->
            <div class="flex items-center gap-2 flex-wrap">
                <x-button type="button" wire:click="openCreateModal()">
                    <x-heroicon-o-plus class="w-4 h-4" />
                    Tambah Jadwal
                </x-button>
            </div>
        </div>

        <!-- Filter Toolbar (Manuscript Card Style - High Contrast & Clean Accent) -->
        <div class="bg-white border border-outline/70 border-l-4 border-l-primary rounded-r-xl rounded-l-sm p-4 sm:p-5 space-y-4">
            
            <!-- Top Section: Search Bar & Quick Info -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-primary/70">
                        <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                    </div>
                    
                    <x-input 
                                            type="text" 
                        wire:model.live.debounce.300ms="search" 
                        placeholder="Cari mata pelajaran, buku, atau pengajar..." 
                        class="pl-10"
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

            <!-- Bottom Section: Dropdown Filters Grid with Labels -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-3 border-t border-outline/40">
                <div class="space-y-1">
                    <label class="block font-extrabold uppercase tracking-wider text-primary">Pilih Kelas</label>
                    <x-select wire:model.live="selectedKelasId">
                        @foreach ($kelases as $k)
                            <option value="{{ $k->id }}">
                                {{ str_starts_with($k->nama, 'Kelas') ? $k->nama : 'Kelas ' . $k->nama }}
                            </option>
                        @endforeach
                    </x-select>
                </div>
            </div>

        </div>
    </div>

    <!-- Hari Tabs (Senin - Minggu) -->
    <div class="flex flex-wrap items-center gap-2 border-b border-outline/80 pb-2">
        @foreach ($listHari as $hari)
            <button type="button"
                    wire:click="setHari('{{ $hari }}')"
                    class="px-4.5 py-2.5 text-sm sm:text-base font-extrabold border-b-2 transition-all cursor-pointer rounded-t-md {{ $activeHari === $hari ? 'border-primary text-primary bg-primary/5' : 'border-transparent text-on-surface-variant hover:text-primary hover:border-primary/40 hover:bg-surface-bright' }}">
                {{ $hari }}
            </button>
        @endforeach
    </div>

    <!-- Pure Administrative Table Ledger (Manuscript Hairline Table) -->
    <div class="bg-white border border-outline rounded-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-primary text-on-primary uppercase tracking-wider text-xs border-b border-secondary/40">
                        <th class="py-3.5 px-4 font-bold w-36">Waktu</th>
                        <th class="py-3.5 px-4 font-bold w-36">Jam KBM</th>
                        <th class="py-3.5 px-4 font-bold">Mata Pelajaran</th>
                        <th class="py-3.5 px-4 font-bold">Pengajar</th>
                        <th class="py-3.5 px-4 font-bold">Buku / Kitab</th>
                        <th class="py-3.5 px-4 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($kbms as $index => $kbmItem)
                        @php
                            $jadwal = $kbmItem->jadwals->first();
                        @endphp
                        <tr wire:key="kbm-row-{{ $kbmItem->id }}"
                            class="hover:bg-surface/90 transition {{ $index % 2 === 0 ? 'bg-white' : 'bg-surface-bright' }}">
                            
                            <!-- Waktu -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-on-surface font-mono">
                                    {{ $kbmItem->rentang_waktu }}
                                </div>
                            </td>

                            <!-- Jam KBM / Nama -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-extrabold text-primary text-sm font-mono">
                                    {{ $kbmItem->nama }}
                                </div>
                            </td>

                            <!-- Mata Pelajaran -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if ($jadwal && $jadwal->mata_pelajaran)
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-primary text-sm">
                                            {{ $jadwal->mata_pelajaran }}
                                        </span>
                                        @php
                                            $status = $jadwal->status_waktu;
                                            $badgeColor = match($status) {
                                                'SEDANG BERLANGSUNG' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                                                'SELESAI' => 'bg-gray-100 text-gray-700 border-gray-300',
                                                default => 'bg-blue-100 text-blue-800 border-blue-300',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-extrabold tracking-wider border {{ $badgeColor }}">
                                            {{ $status }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-on-surface-variant/50 text-xs italic">- Kosong -</span>
                                @endif
                            </td>

                            <!-- Pengajar -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if ($jadwal)
                                    <span class="font-semibold text-on-surface text-sm">
                                        {{ $jadwal->pengajar_formatted }}
                                    </span>
                                @else
                                    <span class="text-on-surface-variant/50 text-xs italic">-</span>
                                @endif
                            </td>

                            <!-- Buku -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if ($jadwal && $jadwal->buku)
                                    <span class="text-on-surface-variant text-sm font-medium">
                                        {{ $jadwal->buku }}
                                    </span>
                                @else
                                    <span class="text-on-surface-variant/50 text-xs italic">-</span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="py-3.5 px-4 whitespace-nowrap text-right">
                                @if ($jadwal)
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button 
                                            type="button" 
                                            wire:click="openEditModal({{ $jadwal->id }})" 
                                            class="p-1.5 text-primary hover:bg-primary/10 rounded border border-outline/60 transition cursor-pointer"
                                            title="Edit Jadwal"
                                        >
                                            <x-heroicon-o-pencil-square class="w-4 h-4 text-secondary-dark" />
                                        </button>
                                        <button 
                                            type="button" 
                                            x-on:click="selectedJadwalId = {{ $jadwal->id }}; openDelete = true" 
                                            class="p-1.5 text-red-600 hover:bg-red-50 rounded border border-outline/60 transition cursor-pointer"
                                            title="Hapus Jadwal"
                                        >
                                            <x-heroicon-o-trash class="w-4 h-4 text-red-600" />
                                        </button>
                                    </div>
                                @else
                                    <x-button 
                                        type="button" 
                                        size="sm"
                                        variant="outline"
                                        wire:click="openCreateModal({{ $kbmItem->id }})"
                                    >
                                        <x-heroicon-o-plus class="w-3.5 h-3.5" />
                                        <span>Isi Slot</span>
                                    </x-button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-on-surface-variant/70">
                                <div class="flex flex-col items-center gap-2">
                                    <x-heroicon-o-calendar class="w-8 h-8 text-stone-400" />
                                    <p class="font-bold text-sm text-on-surface">Data KBM Tidak Ditemukan</p>
                                    <p class="text-xs text-on-surface-variant/70">Belum ada master jam KBM yang terdaftar.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Form (Create / Edit) -->
    <x-modal x-model="$wire.showModal" maxWidth="lg">
        <div class="border-b border-outline pb-3 mb-4 flex items-center justify-between">
            <h3 class="text-base font-extrabold text-primary tracking-tight flex items-center gap-2">
                <span class="w-2.5 h-2.5 bg-secondary rounded-full"></span>
                <span>{{ $editingJadwalId ? 'Edit Jadwal Pelajaran' : 'Tambah / Set Jadwal Pelajaran' }}</span>
            </h3>
            <button type="button" wire:click="closeModal" class="text-on-surface-variant/60 hover:text-primary transition cursor-pointer">
                <x-heroicon-o-x-mark class="w-5 h-5" />
            </button>
        </div>

        <!-- Form Body -->
        <form wire:submit.prevent="save" class="space-y-4">
            
            <!-- Hari -->
            <div>
                <x-input-label value="Hari" :required="true" />
                <x-select wire:model="formHari">
                    @foreach ($listHari as $h)
                        <option value="{{ $h }}">{{ $h }}</option>
                    @endforeach
                </x-select>
                <x-input-error :messages="$errors->get('formHari')" />
            </div>

            <!-- Jam KBM / Slot -->
            <div>
                <x-input-label value="Slot Jam KBM" :required="true" />
                <x-select wire:model="formKbmId">
                    <option value="">-- Pilih Slot KBM --</option>
                    @foreach ($allKbms as $kbm)
                        <option value="{{ $kbm->id }}">{{ $kbm->nama }} ({{ $kbm->rentang_waktu }})</option>
                    @endforeach
                </x-select>
                <x-input-error :messages="$errors->get('formKbmId')" />
            </div>

            <!-- Target Kelas (Checkbox / Multi Select) -->
            <div>
                <x-input-label value="Target Kelas" :required="true" />
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 border border-outline rounded-lg p-3.5 bg-surface-bright/40">
                    @foreach ($kelases as $k)
                        <label class="inline-flex items-center gap-2 text-sm font-medium text-on-surface cursor-pointer select-none">
                            <input type="checkbox" wire:model="formKelasIds" value="{{ $k->id }}" class="rounded text-primary focus:ring-primary border-outline w-4 h-4">
                            <span>{{ str_starts_with($k->nama, 'Kelas') ? $k->nama : 'Kelas ' . $k->nama }}</span>
                        </label>
                    @endforeach
                </div>
                <x-input-error :messages="$errors->get('formKelasIds')" />
            </div>

            <!-- Mata Pelajaran -->
            <div>
                <x-input-label value="Mata Pelajaran" :required="true" />
                <x-input type="text" wire:model="formMataPelajaran" placeholder="Fiqih / Nahwu" :error="$errors->has('formMataPelajaran')" />
                <x-input-error :messages="$errors->get('formMataPelajaran')" />
            </div>

            <!-- Buku / Modul -->
            <div>
                <x-input-label value="Buku / Kitab (Opsional)" />
                <x-input type="text" wire:model="formBuku" placeholder="Safinatun Najah" :error="$errors->has('formBuku')" />
                <x-input-error :messages="$errors->get('formBuku')" />
            </div>

            <!-- Pengajar (Guru / Text Label) -->
            <div>
                <x-input-label value="Pengajar" :required="true" />
                <div class="flex items-center gap-5 mb-2.5">
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-on-surface cursor-pointer">
                        <input type="radio" wire:model.live="pengajarType" value="guru" class="text-primary focus:ring-primary w-4 h-4">
                        <span>Pilih Guru Terdaftar</span>
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-on-surface cursor-pointer">
                        <input type="radio" wire:model.live="pengajarType" value="text" class="text-primary focus:ring-primary w-4 h-4">
                        <span>Input Manual Label</span>
                    </label>
                </div>

                @if ($pengajarType === 'guru')
                    <livewire:components.guru-select 
                        wire:model.live="formGuruId" 
                        label="Pilih Guru Terdaftar"
                        :required="false"
                        :key="'guru-select-' . ($editingJadwalId ?? 'new')"
                    />
                    <x-input-error :messages="$errors->get('formGuruId')" />
                @else
                    <x-input type="text" wire:model="formPengajarLabel" placeholder="Ustadz Ahmad" :error="$errors->has('formPengajarLabel')" />
                    <x-input-error :messages="$errors->get('formPengajarLabel')" />
                @endif
            </div>

            <!-- Footer Actions -->
            <div class="pt-4 flex items-center justify-end gap-3 border-t border-outline">
                <x-button variant="outline" type="button" wire:click="closeModal">
                    Batal
                </x-button>
                <x-button type="submit">
                    {{ $editingJadwalId ? 'Simpan Perubahan' : 'Simpan Jadwal' }}
                </x-button>
            </div>
        </form>
    </x-modal>


    <!-- Modal Konfirmasi Hapus Jadwal -->
    <x-modal x-model="openDelete" maxWidth="md">
        <div class="flex items-center gap-3 text-red-700 mb-2">
            <x-heroicon-o-exclamation-triangle class="w-6 h-6 shrink-0" />
            <h3 class="text-base font-extrabold tracking-tight">Hapus Jadwal Pelajaran</h3>
        </div>

        <p class="text-sm text-on-surface-variant leading-relaxed">
            Apakah Anda yakin ingin menghapus jadwal ini? Tindakan ini akan menghapus alokasi jadwal yang dipilih dari sistem.
        </p>

        <div class="mt-6 flex justify-end gap-2">
            <x-button variant="outline" type="button" x-on:click="openDelete = false">
                Batal
            </x-button>
            <x-button variant="danger" type="button" x-on:click="$wire.deleteJadwal(selectedJadwalId); openDelete = false">
                Hapus Jadwal
            </x-button>
        </div>
    </x-modal>
</div>



