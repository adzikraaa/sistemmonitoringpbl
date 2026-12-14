<?php

namespace App\Services;

use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\Kelompok;
use App\Models\Koordinator;
use App\Models\Notifikasi;

class CoordinatorActivityNotificationService
{
    public function kirim(Dosen $dosen, string $judul, string $isi, Kelompok $kelompok): void
    {
        $now = now();
        $recipientType = (new Koordinator)->getMorphClass();
        $tautan = route('koordinator.kelompok.show', $kelompok);
        $kegiatanDemo = $kelompok->kelas?->nama_kelas === Kelas::NAMA_DEMO_PBL
            && $kelompok->periode?->is_aktif;
        $penerima = Koordinator::query()->get(['id', 'nidn', 'email'])
            ->filter(fn (Koordinator $koordinator): bool => $kegiatanDemo || ! $koordinator->adalahAkunDemo());

        $rows = $penerima->map(fn (Koordinator $koordinator): array => [
            'penerima_type' => $recipientType,
            'penerima_id' => $koordinator->id,
            'judul' => $judul,
            'isi' => $dosen->nama.' — '.$isi,
            'tautan' => $tautan,
            'dibaca_pada' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        foreach ($rows->chunk(500) as $chunk) {
            Notifikasi::query()->insert($chunk->all());
        }
    }
}
