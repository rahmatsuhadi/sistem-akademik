<?php

namespace App\Livewire\Kelas;

use App\Models\Kelas;
use App\Models\Santri;
use App\Services\KelasService;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class KelasTable extends Component
{
    use WithPagination;

    private KelasService $kelasService;

    #[Url(history: true)]
    public string $search = '';

    #[Url(as: 'limit', history: true)]
    public int $perPage = 10;

    // Modal Form Properties
    public bool $showFormModal = false;

    public bool $isEdit = false;

    public ?int $editingId = null;

    public string $nama = '';

    public ?int $wali_kelas_id = null;

    public function boot(KelasService $service): void
    {
        $this->kelasService = $service;
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'perPage'], true)) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['search']);
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->resetValidation();
        $this->isEdit = false;
        $this->editingId = null;
        $this->nama = '';
        $this->wali_kelas_id = null;
        $this->showFormModal = true;
    }

    public function openEditModal(int $id): void
    {
        $this->resetValidation();
        $kelas = $this->kelasService->find($id);

        if (! $kelas) {
            session()->flash('error', 'Data kelas tidak ditemukan.');

            return;
        }

        $this->isEdit = true;
        $this->editingId = $kelas->id;
        $this->nama = $kelas->nama;
        $this->wali_kelas_id = $kelas->wali_kelas_id;
        $this->showFormModal = true;
    }

    public function closeFormModal(): void
    {
        $this->showFormModal = false;
        $this->resetValidation();
    }

    public function save(): void
    {
        $validated = $this->validate([
            'nama' => ['required', 'string', 'max:50', Rule::unique('kelas', 'nama')->ignore($this->editingId)],
            'wali_kelas_id' => ['nullable', 'exists:guru,id'],
        ], [
            'nama.required' => 'Nama kelas wajib diisi.',
            'nama.unique' => 'Nama kelas ini sudah digunakan.',
            'wali_kelas_id.exists' => 'Wali kelas yang dipilih tidak valid.',
        ]);

        if ($this->isEdit && $this->editingId) {
            $this->kelasService->update($this->editingId, $validated);
            session()->flash('success', "Data kelas '{$this->nama}' berhasil diperbarui.");
        } else {
            $this->kelasService->create($validated);
            session()->flash('success', "Kelas baru '{$this->nama}' berhasil ditambahkan.");
        }

        $this->showFormModal = false;
    }

    public function delete(int $id): void
    {
        $kelas = $this->kelasService->find($id);
        if (! $kelas) {
            session()->flash('error', 'Data kelas tidak ditemukan.');

            return;
        }

        // Cek jika kelas masih memiliki santri aktif
        if ($kelas->santris()->count() > 0) {
            session()->flash('error', "Tidak dapat menghapus kelas '{$kelas->nama}' karena masih memiliki {$kelas->santris()->count()} santri.");

            return;
        }

        $this->kelasService->delete($id);
        session()->flash('success', "Kelas '{$kelas->nama}' berhasil dihapus.");
    }

    public function render()
    {
        $kelases = $this->kelasService->all([
            'search' => $this->search,
        ], $this->perPage);

        $totalKelas = Kelas::count();
        $totalSantri = Santri::whereNotNull('kelas_id')->count();
        $kelasBerwali = Kelas::whereNotNull('wali_kelas_id')->count();

        return view('livewire.kelas.kelas-table', [
            'kelases' => $kelases,
            'totalKelas' => $totalKelas,
            'totalSantri' => $totalSantri,
            'kelasBerwali' => $kelasBerwali,
        ]);
    }
}
