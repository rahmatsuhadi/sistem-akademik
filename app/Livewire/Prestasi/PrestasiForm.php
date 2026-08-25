<?php

namespace App\Livewire\Prestasi;

use App\Models\Santri;
use App\Services\PrestasiSantriService;
use Illuminate\Support\Carbon;
use Livewire\Component;
use Livewire\WithFileUploads;

class PrestasiForm extends Component
{
    use WithFileUploads;

    public ?int $prestasiId = null;

    public bool $isEdit = false;

    public int $maxFileSize = 5120; // 5MB

    public array $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];

    public $dokumenUpload;

    public ?string $dokumenLama = null;

    public ?int $redirectSantriId = null;

    public array $form = [
        'santri_id' => '',
        'tanggal' => '',
        'prestasi' => '',
        'keterangan' => '',
    ];

    public function mount(PrestasiSantriService $service, ?int $id = null): void
    {
        $this->prestasiId = $id;
        $this->isEdit = $id !== null;

        $santriIdParam = request()->query('santri_id');
        if ($santriIdParam && Santri::where('id', $santriIdParam)->exists()) {
            $this->redirectSantriId = (int) $santriIdParam;
        }

        if ($id) {
            $prestasi = $service->find($id);
            if (! $prestasi) {
                abort(404);
            }

            $data = $prestasi->toArray();
            if (! empty($data['tanggal'])) {
                $data['tanggal'] = Carbon::parse($data['tanggal'])->format('Y-m-d');
            }

            $this->form = array_merge($this->form, array_intersect_key($data, $this->form));
            $this->dokumenLama = $prestasi->dokumen_file;
        } else {
            $this->form['tanggal'] = date('Y-m-d');
            if ($this->redirectSantriId) {
                $this->form['santri_id'] = $this->redirectSantriId;
            }
        }
    }

    public function rules(): array
    {
        return [
            'form.santri_id' => ['required', 'exists:santri,id'],
            'form.tanggal' => ['required', 'date'],
            'form.prestasi' => ['required', 'string', 'max:255'],
            'form.keterangan' => ['nullable', 'string'],
            'dokumenUpload' => ['nullable', 'file', 'mimes:' . implode(',', $this->allowedExtensions), 'max:' . $this->maxFileSize],
        ];
    }

    public function messages(): array
    {
        return [
            'form.santri_id.required' => 'Santri wajib dipilih.',
            'form.santri_id.exists' => 'Santri yang dipilih tidak valid.',
            'form.tanggal.required' => 'Tanggal perolehan prestasi wajib diisi.',
            'form.prestasi.required' => 'Nama/kategori prestasi wajib diisi.',
            'dokumenUpload.file' => 'Dokumen lampiran harus berupa file yang valid.',
            'dokumenUpload.mimes' => 'Format file yang didukung hanya: PDF, JPG, atau PNG.',
            'dokumenUpload.max' => 'Ukuran dokumen maksimal 5MB.',
        ];
    }

    public function removeDokumenUpload(): void
    {
        $this->dokumenUpload = null;
    }

    public function save(PrestasiSantriService $service): void
    {
        $this->validate();

        $data = array_intersect_key($this->form, array_flip([
            'santri_id', 'tanggal', 'prestasi', 'keterangan',
        ]));

        if ($this->isEdit) {
            $service->update($this->prestasiId, $data, $this->dokumenUpload);
            session()->flash('success', 'Data prestasi santri berhasil diperbarui.');
        } else {
            $service->create($data, $this->dokumenUpload);
            session()->flash('success', 'Prestasi santri baru berhasil dicatat.');
        }

        if ($this->redirectSantriId) {
            $this->redirectRoute('santri.show', ['id' => $this->redirectSantriId], navigate: true);
        } else {
            $this->redirectRoute('prestasi.index', navigate: true);
        }
    }

    public function render()
    {
        $santriOptions = Santri::query()
            ->select('id', 'nama', 'nis', 'kelas_kmi')
            ->orderBy('nama')
            ->get();

        return view('livewire.prestasi.prestasi-form', [
            'santriOptions' => $santriOptions,
        ]);
    }
}
