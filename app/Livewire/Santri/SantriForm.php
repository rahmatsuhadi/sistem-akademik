<?php

namespace App\Livewire\Santri;

use App\Services\KelasService;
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
        'kelas_id' => '',
        'kelas_umum' => '',
        'satuan_pendidikan' => '',
    ];

    public array $kelasKmiOptions = [];

    public array $kelasUmumOptions = [];

    public array $satuanOptions = [];

    public function mount(SantriService $service, KelasService $kelasService, ?int $id = null): void
    {
        $this->santriId = $id;
        $this->isEdit = $id !== null;
        $this->kelasKmiOptions = $kelasService->listForSelect();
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
            'form.kelas_id' => ['required', 'exists:kelas,id'],
            'form.kelas_umum' => ['required', 'in:7,8,9,10,11,12,Kuliah'],
            'form.satuan_pendidikan' => ['required', 'string'],
            'fotoUpload' => ['nullable', 'image', 'mimes:' . implode(',', $this->allowedExtensions), 'max:' . $this->maxFileSize],
        ];
    }

    public function messages(): array
    {
        return [
            'form.nis.unique' => 'NIS sudah terdaftar.',
            'form.nis.max' => 'NIS maksimal 50 karakter.',
            'form.nama.required' => 'Nama lengkap wajib diisi.',
            'form.nama.max' => 'Nama lengkap maksimal 255 karakter.',
            'form.tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'form.tempat_lahir.max' => 'Tempat lahir maksimal 100 karakter.',
            'form.tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'form.tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
            'form.alamat.required' => 'Alamat wajib diisi.',
            'form.kelas_id.required' => 'Kelas KMI wajib dipilih.',
            'form.kelas_id.exists' => 'Pilihan kelas KMI tidak valid.',
            'form.kelas_umum.required' => 'Kelas umum wajib dipilih.',
            'form.kelas_umum.in' => 'Pilihan kelas umum tidak valid.',
            'form.satuan_pendidikan.required' => 'Satuan pendidikan wajib dipilih.',
            'fotoUpload.image' => 'File foto harus berupa gambar.',
            'fotoUpload.mimes' => 'Format foto yang didukung hanya: JPG, JPEG, PNG, atau WEBP.',
            'fotoUpload.max' => 'Ukuran foto maksimal 2MB.',
        ];
    }

    public function save(SantriService $service): void
    {
        $this->validate();

        $data = array_intersect_key($this->form, array_flip([
            'nis', 'nama', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'nama_orang_tua', 'nomor_telepon', 'kelas_id', 'kelas_umum', 'satuan_pendidikan',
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