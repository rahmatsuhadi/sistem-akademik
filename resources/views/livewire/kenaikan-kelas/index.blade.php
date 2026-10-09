<div x-data="{ confirmPromotion: false }" class="max-w-6xl mx-auto space-y-6">
    <div class="pb-4 border-b-2 border-primary">
        <h2 class="text-xl font-black text-primary">Kenaikan Kelas & Evaluasi Akhir Tahun</h2>
        <p class="mt-1 text-xs text-on-surface-variant">Kelola promosi kenaikan kelas, tinggal kelas, dan kelulusan santri massal.</p>
    </div>

    @if (session()->has('success'))
        <div class="flex items-center gap-3 p-4 bg-primary-container/10 border border-primary/30 text-on-surface rounded-lg">
            <div class="w-7 h-7 rounded-full bg-primary text-on-primary-container flex items-center justify-center shrink-0">
                <x-heroicon-o-check class="w-4 h-4" />
            </div>
            <p class="text-xs font-bold">{{ session('success') }}</p>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="flex items-center gap-3 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
            <div class="w-7 h-7 rounded-full bg-red-600 text-white flex items-center justify-center shrink-0">
                <x-heroicon-o-exclamation-triangle class="w-4 h-4" />
            </div>
            <p class="text-xs font-bold">{{ session('error') }}</p>
        </div>
    @endif

    <!-- Wizard Steps Indicator -->
    <div class="flex items-center justify-between border border-outline/60 bg-surface-container-lowest p-4 rounded-xl text-xs font-bold">
        <div class="flex items-center gap-2 {{ $step >= 1 ? 'text-primary' : 'text-on-surface-variant/40' }}">
            <span class="w-6 h-6 rounded-full flex items-center justify-center {{ $step >= 1 ? 'bg-primary text-on-primary' : 'bg-surface-container-high' }}">1</span>
            <span>Pilih Rombel & Periode</span>
        </div>
        <div class="w-12 h-0.5 bg-outline/40"></div>
        <div class="flex items-center gap-2 {{ $step >= 2 ? 'text-primary' : 'text-on-surface-variant/40' }}">
            <span class="w-6 h-6 rounded-full flex items-center justify-center {{ $step >= 2 ? 'bg-primary text-on-primary' : 'bg-surface-container-high' }}">2</span>
            <span>Evaluasi Santri</span>
        </div>
        <div class="w-12 h-0.5 bg-outline/40"></div>
        <div class="flex items-center gap-2 {{ $step >= 3 ? 'text-primary' : 'text-on-surface-variant/40' }}">
            <span class="w-6 h-6 rounded-full flex items-center justify-center {{ $step >= 3 ? 'bg-primary text-on-primary' : 'bg-surface-container-high' }}">3</span>
            <span>Pratinjau & Eksekusi</span>
        </div>
    </div>

    <!-- Step 1: Selection Form -->
    @if ($step === 1)
        <div class="bg-surface-container-lowest border border-outline/70 border-l-4 border-l-primary rounded-r-xl rounded-l-sm p-6 space-y-4">
            <h3 class="text-sm font-extrabold text-primary">Tahap 1: Pilih Rombel & Periode Kenaikan Kelas</h3>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="sourceTahunAjaranId" value="Tahun Ajaran Asal" :required="true" />
                    <x-select id="sourceTahunAjaranId" wire:model="sourceTahunAjaranId" class="mt-1">
                        <option value="">-- Pilih Periode Asal --</option>
                        @foreach ($tahunAjarans as $ta)
                            <option value="{{ $ta->id }}">{{ $ta->tahun }} (Semester {{ ucfirst($ta->semester) }}) {{ $ta->is_active ? '★ Aktif' : '' }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error :messages="$errors->get('sourceTahunAjaranId')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="sourceKelasId" value="Kelas / Rombel Asal" :required="true" />
                    <x-select id="sourceKelasId" wire:model="sourceKelasId" class="mt-1">
                        <option value="">-- Pilih Kelas Asal --</option>
                        @foreach ($kelasList as $id => $nama)
                            <option value="{{ $id }}">{{ $nama }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error :messages="$errors->get('sourceKelasId')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="targetTahunAjaranId" value="Tahun Ajaran Tujuan (Baru)" :required="true" />
                    <x-select id="targetTahunAjaranId" wire:model="targetTahunAjaranId" class="mt-1">
                        <option value="">-- Pilih Periode Tujuan --</option>
                        @foreach ($tahunAjarans as $ta)
                            <option value="{{ $ta->id }}">{{ $ta->tahun }} (Semester {{ ucfirst($ta->semester) }})</option>
                        @endforeach
                    </x-select>
                    <x-input-error :messages="$errors->get('targetTahunAjaranId')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="defaultTargetKelasId" value="Kelas Tujuan Default (Untuk Santri Naik)" />
                    <x-select id="defaultTargetKelasId" wire:model="defaultTargetKelasId" class="mt-1" :disabled="$isTingkatAkhir">
                        <option value="">{{ $isTingkatAkhir ? '-- Tidak Perlu Kelas Tujuan (Kelulusan) --' : '-- Pilih Kelas Tujuan Default --' }}</option>
                        @foreach ($kelasList as $id => $nama)
                            <option value="{{ $id }}">{{ $nama }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error :messages="$errors->get('defaultTargetKelasId')" class="mt-1" />
                </div>

                @if ($isTingkatAkhir)
                    <div class="sm:col-span-2 flex items-center gap-3 p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg text-xs">
                        <x-heroicon-o-academic-cap class="w-5 h-5 text-emerald-600 shrink-0" />
                        <div>
                            <p class="font-bold">Kelas Tingkat Akhir Terdeteksi</p>
                            <p class="text-emerald-700">Rombel ini merupakan kelas akhir. Sistem akan secara otomatis memproses santri menjadi <strong>Lulus / Alumni</strong> tanpa memerlukan kelas tujuan baru.</p>
                        </div>
                    </div>
                @endif
            </div>

            <div class="pt-4 flex justify-end">
                <x-button type="button" wire:click="loadSantri">
                    <x-heroicon-o-arrow-right class="w-4 h-4" />
                    Muat Data Santri
                </x-button>
            </div>
        </div>
    @endif

    <!-- Step 2: Santri Rows Customization -->
    @if ($step === 2)
        <div class="space-y-4">
            @if ($isTingkatAkhir)
                <div class="flex items-center gap-3 p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg text-xs">
                    <x-heroicon-o-sparkles class="w-5 h-5 text-emerald-600 shrink-0" />
                    <p>Mode <strong>Kelulusan Santri Akhir</strong> aktif. Seluruh santri otomatis disiapkan berstatus <strong>Lulus</strong>.</p>
                </div>
            @endif
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-extrabold text-primary">Tahap 2: Evaluasi Status Kenaikan Santri ({{ count($santriRows) }} Santri)</h3>
                    <p class="text-xs text-on-surface-variant">Sesuaikan status naik, tinggal, lulus, atau keluar untuk masing-masing santri.</p>
                </div>
                <div class="flex gap-2">
                    <x-button variant="outline" type="button" wire:click="backToStep1">
                        Kembali
                    </x-button>
                    <x-button type="button" wire:click="proceedToPreview">
                        Lanjut ke Pratinjau
                        <x-heroicon-o-arrow-right class="w-4 h-4" />
                    </x-button>
                </div>
            </div>

            <div class="bg-surface-container-lowest border border-outline rounded-sm overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-primary text-on-primary uppercase tracking-wider border-b border-secondary/40">
                            <th class="p-3 font-bold">No</th>
                            <th class="p-3 font-bold">NIS</th>
                            <th class="p-3 font-bold">Nama Santri</th>
                            <th class="p-3 font-bold">Aksi / Status</th>
                            <th class="p-3 font-bold">Kelas Tujuan</th>
                            <th class="p-3 font-bold">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline">
                        @foreach ($santriRows as $idx => $row)
                            <tr class="hover:bg-surface-bright transition">
                                <td class="p-3 text-on-surface-variant font-medium">{{ $loop->iteration }}</td>
                                <td class="p-3 font-mono font-bold text-primary">{{ $row['nis'] }}</td>
                                <td class="p-3 font-bold text-on-surface">{{ $row['nama'] }}</td>
                                <td class="p-3">
                                    <select wire:model.live="santriRows.{{ $idx }}.action" class="border border-outline rounded px-2 py-1 text-xs font-semibold">
                                        <option value="naik">Naik Kelas</option>
                                        <option value="tinggal">Tinggal Kelas</option>
                                        <option value="lulus">Lulus (Alumni)</option>
                                        <option value="keluar">Keluar</option>
                                    </select>
                                </td>
                                <td class="p-3">
                                    @if (in_array($row['action'], ['naik', 'tinggal']))
                                        <select wire:model="santriRows.{{ $idx }}.target_kelas_id" class="border border-outline rounded px-2 py-1 text-xs">
                                            <option value="">-- Pilih Kelas --</option>
                                            @foreach ($kelasList as $id => $nama)
                                                <option value="{{ $id }}">{{ $nama }}</option>
                                            @endforeach
                                        </select>
                                        <x-input-error :messages="$errors->get('santriRows.'.$idx.'.target_kelas_id')" class="mt-1" />
                                    @else
                                        <span class="text-on-surface-variant/60 italic">-</span>
                                    @endif
                                </td>
                                <td class="p-3">
                                    <input type="text" wire:model="santriRows.{{ $idx }}.catatan" placeholder="Catatan opsional..." class="border border-outline rounded px-2 py-1 text-xs w-full" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Step 3: Confirmation and Execution -->
    @if ($step === 3)
        <div class="bg-surface-container-lowest border border-outline/70 border-l-4 border-l-primary rounded-r-xl rounded-l-sm p-6 space-y-6">
            <div>
                <h3 class="text-base font-extrabold text-primary">Tahap 3: Pratinjau & Konfirmasi Eksekusi Massal</h3>
                <p class="text-xs text-on-surface-variant mt-1">Periksa ringkasan sebelum memproses transaksi penempatan kelas secara atomik.</p>
            </div>

            @php
                $countNaik = collect($santriRows)->where('action', 'naik')->count();
                $countTinggal = collect($santriRows)->where('action', 'tinggal')->count();
                $countLulus = collect($santriRows)->where('action', 'lulus')->count();
                $countKeluar = collect($santriRows)->where('action', 'keluar')->count();
            @endphp

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-lg text-center">
                    <p class="text-2xl font-black text-emerald-700">{{ $countNaik }}</p>
                    <p class="text-xs font-bold text-emerald-800 uppercase mt-1">Naik Kelas</p>
                </div>
                <div class="p-4 bg-amber-50 border border-amber-200 rounded-lg text-center">
                    <p class="text-2xl font-black text-amber-700">{{ $countTinggal }}</p>
                    <p class="text-xs font-bold text-amber-800 uppercase mt-1">Tinggal Kelas</p>
                </div>
                <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg text-center">
                    <p class="text-2xl font-black text-blue-700">{{ $countLulus }}</p>
                    <p class="text-xs font-bold text-blue-800 uppercase mt-1">Lulus (Alumni)</p>
                </div>
                <div class="p-4 bg-rose-50 border border-rose-200 rounded-lg text-center">
                    <p class="text-2xl font-black text-rose-700">{{ $countKeluar }}</p>
                    <p class="text-xs font-bold text-rose-800 uppercase mt-1">Keluar</p>
                </div>
            </div>

            <div class="p-4 bg-primary-container/10 border border-primary/20 rounded-lg text-xs text-on-surface flex items-start gap-3">
                <x-heroicon-o-information-circle class="w-5 h-5 text-primary shrink-0 mt-0.5" />
                <p>
                    Setelah dieksekusi, santri yang naik atau tinggal kelas akan otomatis memiliki riwayat penempatan baru di tahun ajaran tujuan. Seluruh riwayat presensi di periode sebelumnya tetap tersimpan utuh dan tidak terhapus.
                </p>
            </div>

            <div class="flex justify-between items-center pt-4 border-t border-outline/40">
                <x-button variant="outline" type="button" wire:click="backToStep2">
                    Kembali ke Evaluasi
                </x-button>
                <x-button type="button" x-on:click="confirmPromotion = true">
                    <x-heroicon-o-check class="w-4 h-4" />
                    Eksekusi Kenaikan Kelas
                </x-button>
            </div>
        </div>
    @endif

    <!-- Modal Konfirmasi Eksekusi Kenaikan Kelas -->
    <x-modal x-model="confirmPromotion" maxWidth="md">
        <div class="flex items-center gap-3 text-secondary mb-2">
            <x-heroicon-o-arrow-trending-up class="w-6 h-6 shrink-0" />
            <h3 class="text-base font-extrabold tracking-tight">Konfirmasi Kenaikan Kelas</h3>
        </div>

        <p class="text-sm text-on-surface-variant leading-relaxed">
            Apakah Anda yakin ingin mengeksekusi kenaikan kelas massal ini? Seluruh keputusan promosi santri akan disimpan ke tahun ajaran tujuan.
        </p>

        <div class="mt-6 flex justify-end gap-2">
            <x-button variant="outline" type="button" x-on:click="confirmPromotion = false">
                Batal
            </x-button>
            <x-button type="button" x-on:click="$wire.executePromotion(); confirmPromotion = false">
                Ya, Eksekusi Sekarang
            </x-button>
        </div>
    </x-modal>
</div>

