<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\DosenPengampu;
use App\Models\Kelas;
use App\Models\Kelompok;
use App\Models\Koordinator;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Milestone;
use App\Models\Periode;
use Illuminate\Database\Seeder;
use RuntimeException;

class E2eTestSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('e2e')) {
            throw new RuntimeException('E2eTestSeeder hanya boleh dijalankan pada environment e2e.');
        }

        $periode = Periode::create([
            'nama_periode' => 'Ganjil 2026/2027',
            'tahun_akademik' => '2026/2027',
            'tanggal_mulai' => '2026-09-01',
            'tanggal_selesai' => '2027-01-31',
            'is_aktif' => true,
        ]);

        $kelas = Kelas::create([
            'nama_kelas' => 'SIB 3A',
            'periode_id' => $periode->id,
            'is_aktif' => true,
        ]);

        $koordinatorNidn = env('E2E_KOORDINATOR_NIDN', '0099000001');
        $koordinatorPassword = env('E2E_KOORDINATOR_PASSWORD', 'e2e-koordinator-password');

        Koordinator::create([
            'nama' => 'Koordinator E2E',
            'email' => 'koordinator.e2e@sim-pbl.test',
            'password' => $koordinatorPassword,
            'nidn' => $koordinatorNidn,
        ]);

        $dosenNidn = env('E2E_DOSEN_NIDN', '0099000002');
        $dosenPassword = env('E2E_DOSEN_PASSWORD', 'e2e-dosen-password');

        $dosen = Dosen::create([
            'nama' => 'Dosen Pengampu E2E',
            'email' => 'dosen.e2e@sim-pbl.test',
            'password' => $dosenPassword,
            'nidn' => $dosenNidn,
            'is_aktif' => true,
        ]);

        $mataKuliah = MataKuliah::create([
            'kode' => 'PBL-E2E-01',
            'nama_matkul' => 'Pemrograman Web Lanjut',
            'slug' => 'pemrograman-web-lanjut',
            'sks' => 3,
            'is_aktif' => true,
        ]);

        DosenPengampu::create([
            'dosen_id' => $dosen->id,
            'kelas_id' => $kelas->id,
            'mata_kuliah_id' => $mataKuliah->id,
        ]);

        Milestone::create([
            'periode_id' => $periode->id,
            'kode' => 'M01',
            'judul' => 'Milestone Satu',
            'deskripsi' => 'Tahap awal pengujian E2E.',
            'urutan' => 1,
            'tanggal_mulai' => '2026-09-10',
            'deadline' => '2026-10-25',
        ]);

        $mahasiswaNim = env('E2E_MAHASISWA_NIM', '244107060044');
        $mahasiswaPassword = env('E2E_MAHASISWA_PASSWORD', 'e2e-mahasiswa-password');

        $mahasiswa = Mahasiswa::create([
            'nama' => 'Mahasiswa '.$mahasiswaNim,
            'nim' => $mahasiswaNim,
            'email' => $mahasiswaNim.'@e2e.sim-pbl.test',
            'password' => $mahasiswaPassword,
            'kelas_id' => $kelas->id,
            'is_aktif' => true,
        ]);

        $kelompok = Kelompok::create([
            'nama_kelompok' => 'Kelompok E2E 01',
            'judul_proyek' => 'Proyek Monitoring E2E',
            'dosen_id' => $dosen->id,
            'kelas_id' => $kelas->id,
            'periode_id' => $periode->id,
            'status' => 'Aktif',
            'tanggal_dibuat' => now()->toDateString(),
        ]);

        $kelompok->anggotaKelompok()->create([
            'mahasiswa_id' => $mahasiswa->id,
            'role_label' => 'Ketua',
            'is_ketua' => true,
        ]);
    }
}
