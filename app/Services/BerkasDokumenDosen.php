<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BerkasDokumenDosen
{
    public function tampilkan(string $disk, string $path, string $nama, bool $pratinjau): StreamedResponse
    {
        $storage = Storage::disk($disk);
        if ($pratinjau) {
            $tipe = $storage->mimeType($path);
            if (in_array($tipe, ['application/pdf', 'image/png', 'image/jpeg'], true)) {
                return $storage->response($path, $nama, [
                    'Content-Type' => $tipe,
                    'X-Content-Type-Options' => 'nosniff',
                ], 'inline');
            }
        }

        return $storage->download($path, $nama);
    }
}
