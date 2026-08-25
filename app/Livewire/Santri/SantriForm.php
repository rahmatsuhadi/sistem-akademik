<?php

namespace App\Livewire\Santri;

use App\Services\SantriService;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class SantriForm extends Component
{
    use WithFileUploads;

    public ?int $santriId = null;

    public bool $isEdit = false;

    public float $cropRatio = 1.0; // 1:1 ratio

    public int $maxFileSize = 2048; // 2MB

    public array $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

    public $fotoUpload;

    public ?string $fotoLama = null;

    public array $form = [
        'nis' => '',
        'nama' => '',
        'tempat_lahir' => '',
        'tanggal_lahir' => '',
        'alamat' => '',
        'nama_orang_tua' => '',
        'nomor_telepon' => '',
        'kelas_kmi' => '',
        'kelas_umum' => '',
        'satuan_pendidikan' => '',
    ];

    public array $kelasKmiOptions = [];

    public array $kelasUmumOptions = [];

    public array $satuanOptions = [];

    public function mount(SantriService $service, ?int $id = null): void
    {
        $this->santriId = $id;
        $this->isEdit = $id !== null;
        $this->kelasKmiOptions = $service::kelasKmi();
        $this->kelasUmumOptions = $service::kelasUmum();
        $this->satuanOptions = $service::satuanPendidikan();

        if ($id) {
            $santri = $service->find($id);
            if (! $santri) {
                abort(404);
            }

            $data = $santri->toArray();
            if (! empty($data['tanggal_lahir'])) {
                $data['tanggal_lahir'] = Carbon::parse($data['tanggal_lahir'])->format('Y-m-d');
            }

            $this->form = array_merge($this->form, array_intersect_key($data, $this->form));
            $this->fotoLama = $santri->foto;
        }
    }

    public function rules(): array
    {
        return [
            'form.nis' => ['nullable', 'string', 'max:50', Rule::unique('santri', 'nis')->ignore($this->santriId)],
            'form.nama' => ['required', 'string', 'max:255'],
            'form.tempat_lahir' => ['required', 'string', 'max:100'],
            'form.tanggal_lahir' => ['required', 'date'],
            'form.alamat' => ['required', 'string'],
            'form.nama_orang_tua' => ['nullable', 'string', 'max:255'],
            'form.nomor_telepon' => ['nullable', 'string', 'max:50'],
            'form.kelas_kmi' => ['required', 'in:1,2,3,4,5,6'],
            'form.kelas_umum' => ['required', 'in:7,8,9,10,11,12,Kuliah'],
            'form.satuan_pendidikan' => ['required', 'string'],
            'fotoUpload' => ['nullable', 'image', 'mimes:' . implode(',', $this->allowedExtensions), 'max:' . $this->maxFileSize],
        ];
    }

    public function save(SantriService $service): void
    {
        $this->validate();

        $data = array_intersect_key($this->form, array_flip([
            'nis', 'nama', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'nama_orang_tua', 'nomor_telepon', 'kelas_kmi', 'kelas_umum', 'satuan_pendidikan',
        ]));

        if (array_key_exists('nis', $data) && trim((string) $data['nis']) === '') {
            $data['nis'] = null;
        }

        if ($this->isEdit) {
            $service->update($this->santriId, $data, $this->fotoUpload);
            session()->flash('success', 'Data santri berhasil diperbarui.');
        } else {
            $service->create($data, $this->fotoUpload);
            session()->flash('success', 'Santri baru berhasil ditambahkan.');
        }

        $this->redirectRoute('santri.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.santri.santri-form');
    }
}