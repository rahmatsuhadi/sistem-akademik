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
    public function upload($file, string $directory = 'uploads', ?string $oldFilePath = null, ?string $filename = null, string $disk = 'public'): string
    {
        // Hapus file lama jika ada
        if ($oldFilePath) {
            $this->delete($oldFilePath, $disk);
        }

        // Simpan dengan nama custom jika diberikan
        if ($filename) {
            $extension = $file->getClientOriginalExtension();
            return $file->storeAs($directory, $filename . '.' . $extension, $disk);
        }

        // Simpan file baru di disk dengan nama random (default)
        return $file->store($directory, $disk);
    }

    /**
     * Hapus file dari storage.
     *
     * @param string $filePath
     * @param string $disk
     * @return bool
     */
    public function delete(string $filePath, string $disk = 'public'): bool
    {
        if (Storage::disk($disk)->exists($filePath)) {
            return Storage::disk($disk)->delete($filePath);
        }

        return false;
    }
}
