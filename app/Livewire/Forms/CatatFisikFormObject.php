<?php

namespace App\Livewire\Forms;

use App\Services\PerkembanganFisikService;
use Illuminate\Support\Collection;
use Livewire\Form;

class CatatFisikFormObject extends Form
{
    public array $formData = [];

    public function loadFormData(Collection|array $santriIds, Collection $fisikRecords): void
    {
        foreach ($santriIds as $santriId) {
            if (! isset($this->formData[$santriId])) {
                $record = $fisikRecords->get($santriId);
                $this->formData[$santriId] = [
                    'tinggi_badan' => $record?->tinggi_badan ?? '',
                    'berat_badan' => $record?->berat_badan ?? '',
                ];
            }
        }
    }

    public function resetFormData(): void
    {
        $this->formData = [];
    }

    public function rules(): array
    {
        return [
            'formData.*.tinggi_badan' => 'nullable|numeric|min:' . PerkembanganFisikService::MIN_TB . '|max:' . PerkembanganFisikService::MAX_TB,
            'formData.*.berat_badan' => 'nullable|numeric|min:' . PerkembanganFisikService::MIN_BB . '|max:' . PerkembanganFisikService::MAX_BB,
        ];
    }

    public function messages(): array
    {
        return [
            'formData.*.tinggi_badan.numeric' => 'Tinggi badan harus angka.',
            'formData.*.tinggi_badan.min' => 'Min ' . PerkembanganFisikService::MIN_TB . ' cm.',
            'formData.*.tinggi_badan.max' => 'Maks ' . PerkembanganFisikService::MAX_TB . ' cm.',
            'formData.*.berat_badan.numeric' => 'Berat badan harus angka.',
            'formData.*.berat_badan.min' => 'Min ' . PerkembanganFisikService::MIN_BB . ' kg.',
            'formData.*.berat_badan.max' => 'Maks ' . PerkembanganFisikService::MAX_BB . ' kg.',
        ];
    }
}
