<?php

namespace App\Http\Controllers;

use App\Models\PrestasiSantri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class PrestasiDokumenController extends Controller
{
    /**
     * Tampilkan atau unduh dokumen prestasi santri secara aman.
     */
    public function show(Request $request, int $id): Response
    {
        $prestasi = PrestasiSantri::findOrFail($id);

        if (! $prestasi->dokumen_file) {
            abort(404, 'Dokumen prestasi tidak ditemukan.');
        }

        $filePath = $prestasi->dokumen_file;

        // Cek file pada disk local (private)
        if (! Storage::disk('local')->exists($filePath)) {
                abort(404, 'File dokumen tidak ditemukan pada penyimpanan server.');
        }

        $fullPath = Storage::disk("local")->path($filePath);
        $mimeType = Storage::disk("local")->mimeType($filePath) ?: 'application/octet-stream';
        $download = $request->boolean('download');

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

    /**
     * Acces dokumen via access token.
     */
    public function showPublic(Request $request, string $token): Response
    {
        $prestasi = PrestasiSantri::where('access_token', $token)->firstOrFail();

        if (! $prestasi->dokumen_file) {
            abort(404, 'Dokumen prestasi tidak ditemukan.');
        }

        $filePath = $prestasi->dokumen_file;

        if (! Storage::disk('local')->exists($filePath)) {
            abort(404, 'File dokumen tidak ditemukan pada penyimpanan server.');
        }

        $fullPath = Storage::disk('local')->path($filePath);
        $mimeType = Storage::disk('local')->mimeType($filePath) ?: 'application/octet-stream';
        $download = $request->boolean('download');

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
