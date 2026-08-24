<?php

namespace App\Livewire\Guru;

use App\Services\GuruService;
use Livewire\Component;
use Livewire\WithFileUploads;

class GuruForm extends Component
{
    use WithFileUploads;

    public ?int $guruId = null;

    public bool $isEdit = false;

    public float $cropRatio = 3/4; // 1:1 default ratio
    
    // Konfigurasi file upload
    public int $maxFileSize = 2048; // dalam kilobyte (2MB)
    public array $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

    public $fotoUpload; // untuk menampung file upload baru
    public ?string $fotoLama = null; // untuk menampilkan foto existing

    public array $form = [
        'nip' => '',
        'nama' => '',
        'tempat_lahir' => '',
        'tanggal_lahir' => '',
        'alamat' => '',
        'kontak' => '',
        'pendidikan' => '',
        'status_kepegawaian' => '',
        'status_pernikahan' => '',
        'bagian' => '',
    ];

    public array $statusKepegawaianOptions = [];

    public array $statusPernikahanOptions = [];

    public array $bagianOptions = [];

    public function mount(?int $id = null): void
    {
        $service = app(GuruService::class);
        $this->guruId = $id;
        $this->isEdit = $id !== null;
        $this->statusKepegawaianOptions = $service::statusKepegawaian();
        $this->statusPernikahanOptions = $service::statusPernikahan();
        $this->bagianOptions = $service::bagian();

        if ($id) {
            $guru = $service->find($id);
            if (!$guru) {
                abort(404);
            }
            $this->form = array_merge($this->form, array_intersect_key($guru->toArray(), $this->form));
            $this->fotoLama = $guru->foto;
        }
    }

    public function rules(): array
    {
        return [
            'form.nip' => ['nullable', 'string', 'max:50'],
            'form.nama' => ['required', 'string', 'max:255'],
            'form.tempat_lahir' => ['required', 'string', 'max:100'],
            'form.tanggal_lahir' => ['required', 'date'],
            'form.alamat' => ['required', 'string'],
            'form.kontak' => ['required', 'string', 'max:20'],
            'form.pendidikan' => ['required', 'string', 'max:255'],
            'form.status_kepegawaian' => ['required', 'in:Pengabdian,Kontrak,Tetap'],
            'form.status_pernikahan' => ['required', 'in:Lajang,Menikah,Duda,Janda'],
            'form.bagian' => ['required', 'string'],
            'fotoUpload' => ['nullable', 'image', 'mimes:' . implode(',', $this->allowedExtensions), 'max:' . $this->maxFileSize], // validasi file foto dinamis
        ];
    }

    public function save(): void
    {
        $this->validate();

        $service = app(GuruService::class);

        if ($this->isEdit) {
            $service->update($this->guruId, $this->form, $this->fotoUpload);
            session()->flash('success', 'Data guru berhasil diperbarui.');
        } else {
            $service->create($this->form, $this->fotoUpload);
            session()->flash('success', 'Guru baru berhasil ditambahkan.');
        }

        $this->redirectRoute('guru.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.guru.guru-form');
    }
}