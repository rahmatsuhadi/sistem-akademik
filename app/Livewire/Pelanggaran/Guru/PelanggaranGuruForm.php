<?php

namespace App\Livewire\Pelanggaran\Guru;

use App\Models\Guru;
use App\Services\PelanggaranGuruService;
use Illuminate\Support\Carbon;
use Livewire\Component;
use Livewire\WithFileUploads;

class PelanggaranGuruForm extends Component
{
    use WithFileUploads;

    public ?int $pelanggaranId = null;

    public bool $isEdit = false;

    public int $maxFileSize = 5120; // 5MB

    public array $allowedExtensions = ['jpg', 'jpeg', 'png'];

    public $dokumenUpload;

    public ?string $dokumenLama = null;

    public ?int $redirectGuruId = null;

    public array $form = [
        'guru_id' => '',
        'tanggal' => '',
        'pelanggaran' => '',
        'keterangan' => '',
    ];

    public function mount(PelanggaranGuruService $service, ?int $id = null): void
    {
        $this->pelanggaranId = $id;
        $this->isEdit = $id !== null;

        $guruIdParam = request()->query('guru_id');
        if ($guruIdParam && Guru::where('id', $guruIdParam)->exists()) {
            $this->redirectGuruId = (int) $guruIdParam;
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
            if ($this->redirectGuruId) {
                $this->form['guru_id'] = $this->redirectGuruId;
            }
        }
    }

    public function rules(): array
    {
        return [
            'form.guru_id' => ['required', 'exists:guru,id'],
            'form.tanggal' => ['required', 'date'],
            'form.pelanggaran' => ['required', 'string', 'max:255'],
            'form.keterangan' => ['nullable', 'string'],
            'dokumenUpload' => ['nullable', 'image', 'mimes:' . implode(',', $this->allowedExtensions), 'max:' . $this->maxFileSize],
        ];
    }

    public function messages(): array
    {
        return [
            'form.guru_id.required' => 'Guru/Ustadz wajib dipilih.',
            'form.guru_id.exists' => 'Guru yang dipilih tidak valid.',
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

    public function save(PelanggaranGuruService $service): void
    {
        $this->validate();

        $data = array_intersect_key($this->form, array_flip([
            'guru_id', 'tanggal', 'pelanggaran', 'keterangan',
        ]));

        if ($this->isEdit) {
            $service->update($this->pelanggaranId, $data, $this->dokumenUpload);
            session()->flash('success', 'Data pelanggaran guru berhasil diperbarui.');
        } else {
            $service->create($data, $this->dokumenUpload);
            session()->flash('success', 'Data pelanggaran guru baru berhasil dicatat.');
        }

        $this->redirectRoute('pelanggaran-guru.index', navigate: true);
    }

    public function render()
    {
        $guruOptions = Guru::query()
            ->select('id', 'nama', 'nip', 'bagian')
            ->orderBy('nama')
            ->get();

        return view('livewire.pelanggaran.guru.pelanggaran-guru-form', [
            'guruOptions' => $guruOptions,
        ]);
    }
}
