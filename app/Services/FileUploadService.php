<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class FileUploadService
{
    /**
     * Handle the file upload.
     *
     * @param UploadedFile|TemporaryUploadedFile $file
     * @param string $directory
     * @param string|null $oldFilePath
     * @param string|null $filename
     * @return string The path to the stored file.
     */
    public function upload($file, string $directory = 'uploads', ?string $oldFilePath = null, ?string $filename = null): string
    {
        // Hapus file lama jika ada
        if ($oldFilePath) {
            $this->delete($oldFilePath);
        }

        // Simpan dengan nama custom jika diberikan
        if ($filename) {
            $extension = $file->getClientOriginalExtension();
            return $file->storeAs($directory, $filename . '.' . $extension, 'public');
        }

        // Simpan file baru di disk 'public' dengan nama random (default)
        return $file->store($directory, 'public');
    }

    /**
     * Hapus file dari storage.
     *
     * @param string $filePath
     * @return bool
     */
    public function delete(string $filePath): bool
    {
        if (Storage::disk('public')->exists($filePath)) {
            return Storage::disk('public')->delete($filePath);
        }

        return false;
    }
}
