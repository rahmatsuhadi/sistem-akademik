<?php

namespace App\Livewire\Pelanggaran\Santri;

use App\Models\Santri;
use App\Services\PelanggaranSantriService;
use Illuminate\Support\Carbon;
use Livewire\Component;
use Livewire\WithFileUploads;

class PelanggaranSantriForm extends Component
{
    use WithFileUploads;

    public ?int $pelanggaranId = null;

    public bool $isEdit = false;

    public int $maxFileSize = 5120; // 5MB

    public array $allowedExtensions = ['jpg', 'jpeg', 'png'];

    public $dokumenUpload;

    public ?string $dokumenLama = null;

    public ?int $redirectSantriId = null;

    public array $form = [
        'santri_id' => '',
        'tanggal' => '',
        'pelanggaran' => '',
        'keterangan' => '',
    ];

    public function mount(PelanggaranSantriService $service, ?int $id = null): void
    {
        $this->pelanggaranId = $id;
        $this->isEdit = $id !== null;

        $santriIdParam = request()->query('santri_id');
        if ($santriIdParam && Santri::where('id', $santriIdParam)->exists()) {
            $this->redirectSantriId = (int) $santriIdParam;
        }

        if ($id) {
            $pelanggaran = $service->find($id);
            if (! $pelanggaran) {
                abort(404);
            }

            $data = $pelanggaran->toArray();
            if (! empty($data['tanggal'])) {
                $data['tanggal'] = Carbon::parse($data['tanggal'])->format('Y-m-d');
            }

            $this->form = array_merge($this->form, array_intersect_key($data, $this->form));
            $this->dokumenLama = $pelanggaran->dokumen_file;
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
            'form.pelanggaran' => ['required', 'string', 'max:255'],
            'form.keterangan' => ['nullable', 'string'],
            'dokumenUpload' => ['nullable', 'image', 'mimes:' . implode(',', $this->allowedExtensions), 'max:' . $this->maxFileSize],
        ];
    }

    public function messages(): array
    {
        return [
            'form.santri_id.required' => 'Santri wajib dipilih.',
            'form.santri_id.exists' => 'Santri yang dipilih tidak valid.',
            'form.tanggal.required' => 'Tanggal pelanggaran wajib diisi.',
            'form.pelanggaran.required' => 'Nama/jenis pelanggaran wajib diisi.',
            'dokumenUpload.image' => 'File lampiran harus berupa gambar.',
            'dokumenUpload.mimes' => 'Format file yang didukung hanya JPG atau PNG.',
            'dokumenUpload.max' => 'Ukuran file gambar maksimal 5MB.',
        ];
    }

    public function removeDokumenUpload(): void
    {
        $this->dokumenUpload = null;
    }

    public function save(PelanggaranSantriService $service): void
    {
        $this->validate();

        $data = array_intersect_key($this->form, array_flip([
            'santri_id', 'tanggal', 'pelanggaran', 'keterangan',
        ]));

        if ($this->isEdit) {
            $service->update($this->pelanggaranId, $data, $this->dokumenUpload);
            session()->flash('success', 'Data pelanggaran santri berhasil diperbarui.');
        } else {
            $service->create($data, $this->dokumenUpload);
            session()->flash('success', 'Data pelanggaran santri baru berhasil dicatat.');
        }

        if ($this->redirectSantriId) {
            $this->redirectRoute('santri.show', ['id' => $this->redirectSantriId], navigate: true);
        } else {
            $this->redirectRoute('pelanggaran-santri.index', navigate: true);
        }
    }

    public function render()
    {
        $santriOptions = Santri::query()
            ->select('id', 'nama', 'nis', 'kelas_kmi')
            ->orderBy('nama')
            ->get();

        return view('livewire.pelanggaran.santri.pelanggaran-santri-form', [
            'santriOptions' => $santriOptions,
        ]);
    }
}
