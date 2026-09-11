<?php

namespace App\Livewire\Kelas;

use App\Services\KelasService;
use App\Services\MutasiKelasService;
use Livewire\Attributes\On;
use Livewire\Component;

class MutasiKelasModal extends Component
{
    public bool $showModal = false;

    public array $santriIds = [];

    public array $santriNames = [];

    public ?int $targetKelasId = null;

    public string $tanggalEfektif = '';

    public ?string $alasan = null;

    protected function rules(): array
    {
        return [
            'santriIds' => 'required|array|min:1',
            'santriIds.*' => 'required|integer|exists:santri,id',
            'targetKelasId' => 'required|integer|exists:kelas,id',
            'tanggalEfektif' => 'required|date',
            'alasan' => 'nullable|string|max:500',
        ];
    }

    protected array $messages = [
        'targetKelasId.required' => 'Kelas tujuan wajib dipilih.',
        'tanggalEfektif.required' => 'Tanggal efektif wajib diisi.',
    ];

    #[On('open-mutasi-modal')]
    public function open(array $santriIds, array $santriNames = []): void
    {
        $this->resetValidation();
        $this->santriIds = array_map('intval', $santriIds);
        $this->santriNames = $santriNames;
        $this->targetKelasId = null;
        $this->alasan = null;
        $this->tanggalEfektif = now()->toDateString();
        $this->showModal = true;
    }

    public function close(): void
    {
        $this->showModal = false;
        $this->reset(['santriIds', 'santriNames', 'targetKelasId', 'alasan', 'tanggalEfektif']);
    }

    public function submitMutasi(MutasiKelasService $service): void
    {
        $this->validate();

        $count = $service->pindahKelasBatch(
            $this->santriIds,
            (int) $this->targetKelasId,
            $this->tanggalEfektif,
            $this->alasan
        );

        $this->close();
        $this->dispatch('santri-mutated');
        session()->flash('success', "Berhasil memindahkan {$count} santri.");
    }

    public function render(KelasService $kelasService)
    {
        return view('livewire.kelas.mutasi-kelas-modal', [
            'kelasList' => $kelasService->listForSelect(),
        ]);
    }
}
