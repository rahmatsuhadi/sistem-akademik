<div>
    <x-modal x-model="$wire.showModal" maxWidth="md">
        <div class="border-b border-outline pb-3 mb-4 flex items-center justify-between">
            <h3 class="text-base font-extrabold text-primary tracking-tight flex items-center gap-2">
                <span class="w-2.5 h-2.5 bg-secondary rounded-full"></span>
                <span>Mutasi Pindah Rombel Kelas</span>
            </h3>
            <button type="button" wire:click="close" class="text-on-surface-variant/60 hover:text-primary transition cursor-pointer">
                <x-heroicon-o-x-mark class="w-5 h-5" />
            </button>
        </div>

        <form wire:submit="submitMutasi" class="space-y-4">
            <!-- Info Santri -->
            <div class="p-3 bg-surface-container-high/40 rounded-lg border border-outline/60 text-xs">
                <p class="font-bold text-primary mb-1">Santri yang Dipindahkan ({{ count($santriIds) }} santri):</p>
                @if (! empty($santriNames))
                    <p class="text-on-surface-variant">{{ implode(', ', $santriNames) }}</p>
                @else
                    <p class="text-on-surface-variant">{{ count($santriIds) }} santri dipilih</p>
                @endif
            </div>

            <!-- Kelas Tujuan -->
            <div>
                <x-input-label for="targetKelasId" value="Kelas / Rombel Tujuan" :required="true" />
                <x-select id="targetKelasId" wire:model="targetKelasId" class="mt-1" required>
                    <option value="">-- Pilih Kelas Tujuan --</option>
                    @foreach ($kelasList as $kId => $kNama)
                        <option value="{{ $kId }}">{{ $kNama }}</option>
                    @endforeach
                </x-select>
                <x-input-error :messages="$errors->get('targetKelasId')" class="mt-1.5" />
            </div>

            <!-- Tanggal Efektif -->
            <div>
                <x-input-label for="tanggalEfektif" value="Tanggal Efektif Mutasi" :required="true" />
                <x-input id="tanggalEfektif" type="date" wire:model="tanggalEfektif" class="mt-1" required />
                <x-input-error :messages="$errors->get('tanggalEfektif')" class="mt-1.5" />
                <p class="text-2xs text-on-surface-variant/70 mt-1">Presensi sebelum tanggal efektif tetap tercatat di kelas sebelumnya.</p>
            </div>

            <!-- Alasan -->
            <div>
                <x-input-label for="alasan" value="Alasan Mutasi (Opsional)" />
                <textarea id="alasan" wire:model="alasan" rows="2" placeholder="Catatan alasan pemindahan..." class="w-full mt-1 border-outline rounded-lg text-sm focus:border-primary focus:ring-primary"></textarea>
                <x-input-error :messages="$errors->get('alasan')" class="mt-1.5" />
            </div>

            <!-- Action Buttons -->
            <div class="mt-6 flex justify-end gap-2 pt-3 border-t border-outline">
                <x-button variant="outline" type="button" wire:click="close">
                    Batal
                </x-button>
                <x-button type="submit">
                    Proses Mutasi
                </x-button>
            </div>
        </form>
    </x-modal>
</div>
