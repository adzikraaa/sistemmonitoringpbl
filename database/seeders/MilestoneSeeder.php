<?php

namespace Database\Seeders;

use App\Models\Milestone;
use App\Models\Periode;
use Illuminate\Database\Seeder;

class MilestoneSeeder extends Seeder
{
    public function run(): void
    {
        $periode = Periode::where('is_aktif', true)->firstOrFail();

        $milestones = [
            [
                'kode' => 'M1',
                'judul' => 'Inisiasi Proyek & Proposal',
                'deskripsi' => 'Pengajuan proposal, pemodelan lingkup masalah, dan persetujuan dosen pembimbing.',
                'urutan' => 1,
                'deadline' => '2026-04-25',
            ],
            [
                'kode' => 'M2',
                'judul' => 'Desain Arsitektur & Basis Data',
                'deskripsi' => 'Perencanaan UI/UX Figma, skema relasi database (ERD), Use Case, dan inisiasi modul backend.',
                'urutan' => 2,
                'deadline' => '2026-05-30',
            ],
            [
                'kode' => 'M3',
                'judul' => 'Implementasi Modul & Fitur Inti',
                'deskripsi' => 'Pengembangan controller, Blade views, middleware RBAC, dan integrasi fitur monitoring.',
                'urutan' => 3,
                'deadline' => '2026-06-10',
            ],
            [
                'kode' => 'M4',
                'judul' => 'Pengujian Sistem & Quality Assurance',
                'deskripsi' => 'Eksekusi pengujian fungsional (Blackbox Testing), pencatatan bug report, dan usability testing.',
                'urutan' => 4,
                'deadline' => '2026-06-18',
            ],
            [
                'kode' => 'M5',
                'judul' => 'Laporan Akhir & Gelar Karya (Expo)',
                'deskripsi' => 'Penyusunan naskah laporan Bab 1-5, poster pameran, video demo produk, dan pendaftaran sidang.',
                'urutan' => 5,
                'deadline' => '2026-06-28',
            ],
        ];

        foreach ($milestones as $milestoneData) {
            Milestone::updateOrCreate(
                ['periode_id' => $periode->id, 'urutan' => $milestoneData['urutan']],
                array_merge($milestoneData, ['periode_id' => $periode->id])
            );
        }
    }
}
