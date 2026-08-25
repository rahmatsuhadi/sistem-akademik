<?php

namespace App\Http\Controllers;

use App\Models\PelanggaranGuru;
use App\Models\PelanggaranSantri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class PelanggaranDokumenController extends Controller
{
    /**
     * Tampilkan atau unduh dokumen pelanggaran santri.
     */
    public function showSantri(Request $request, int $id): Response
    {
        $pelanggaran = PelanggaranSantri::findOrFail($id);

        return $this->serveFile($pelanggaran->dokumen_file, $request->boolean('download'));
    }

    /**
     * Tampilkan via access token.
     */
    public function showSantriPublic(Request $request, string $token): Response
    {
        $pelanggaran = PelanggaranSantri::where('access_token', $token)->firstOrFail();

        if (! $pelanggaran->dokumen_file) {
            abort(404, 'Dokumen bukti pelanggaran tidak ditemukan.');
        }

        return $this->serveFile($pelanggaran->dokumen_file, $request->boolean('download'));
    }

    /**
     * Tampilkan atau unduh dokumen pelanggaran guru.
     */
    public function showGuru(Request $request, int $id): Response
    {
        $pelanggaran = PelanggaranGuru::findOrFail($id);

        if (! $pelanggaran->dokumen_file) {
            abort(404, 'Dokumen bukti pelanggaran tidak ditemukan.');
        }

        return $this->serveFile($pelanggaran->dokumen_file, $request->boolean('download'));
    }

    protected function serveFile(string $filePath, bool $download): Response
    {
        if (! Storage::disk('local')->exists($filePath)) {
            abort(404, 'File dokumen tidak ditemukan pada penyimpanan server.');
        }

        $fullPath = Storage::disk('local')->path($filePath);
        $mimeType = Storage::disk('local')->mimeType($filePath) ?: 'application/octet-stream';

        $headers = [
            'Content-Type' => $mimeType,
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'",
            'X-Frame-Options' => 'SAMEORIGIN',
        ];

        if ($download) {
            return response()->download($fullPath, basename($filePath), $headers);
        }

        return response()->file($fullPath, $headers);
    }
}
