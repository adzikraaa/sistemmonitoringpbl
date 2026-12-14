<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\DosenPengampu;
use App\Models\Kelas;
use App\Models\Koordinator;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Periode;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class DemoPblSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            throw new RuntimeException('DemoPblSeeder hanya boleh dijalankan pada environment local.');
        }

        $password = 'password';
        DB::transaction(function () use ($password): void {
            $periode = Periode::where('is_aktif', true)
                ->orderByDesc('tanggal_mulai')->orderByDesc('id')->firstOrFail();
            $kelas = Kelas::firstOrCreate(
                ['nama_kelas' => Kelas::NAMA_DEMO_PBL, 'periode_id' => $periode->id],
                ['prodi' => 'D4 Sistem Informasi Bisnis', 'is_aktif' => true],
            );
            $koordinator = Koordinator::firstOrCreate(
                ['nidn' => Koordinator::NIDN_DEMO, 'email' => Koordinator::EMAIL_DEMO],
                ['nama' => 'Koordinator Demo PBL', 'password' => $password],
            );
            $akunDemo = [$koordinator];
            $pengampu = [
                '9900000011' => 'Pemrograman Web Lanjut',
                '9900000012' => 'Penjaminan Mutu Perangkat Lunak',
                '9900000013' => 'Manajemen Proyek Sistem Informasi',
            ];
            $dosenWebId = null;
            foreach ($pengampu as $nidn => $namaMatkul) {
                $mataKuliah = MataKuliah::where('nama_matkul', $namaMatkul)->where('is_aktif', true)->firstOrFail();
                $milestoneTersedia = $periode->milestone()
                    ->whereHas('mataKuliah', fn ($query) => $query->whereKey($mataKuliah->id))
                    ->exists();
                if (! $milestoneTersedia) {
                    throw new RuntimeException("Milestone untuk {$namaMatkul} belum tersedia.");
                }
                $dosen = Dosen::firstOrCreate(
                    ['nidn' => $nidn, 'email' => $nidn.'@demo.sim-pbl.test'],
                    ['nama' => 'Dosen Demo '.$namaMatkul, 'password' => $password, 'is_aktif' => true],
                );
                $akunDemo[] = $dosen;
                DosenPengampu::firstOrCreate([
                    'dosen_id' => $dosen->id,
                    'kelas_id' => $kelas->id,
                    'mata_kuliah_id' => $mataKuliah->id,
                ]);
                if ((string) $nidn === '9900000011') {
                    $dosenWebId = $dosen->id;
                }
                $dosen->notifikasi()->firstOrCreate(
                    ['judul' => 'Penugasan pengampu SIB Demo PBL'],
                    [
                        'isi' => "Anda mengampu {$namaMatkul} untuk Kelompok Demo PBL.",
                        'tautan' => route('dosen.kelompok', absolute: false),
                    ],
                );
            }

            $kelompok = $kelas->kelompok()->firstOrCreate(
                ['nama_kelompok' => 'Kelompok Demo PBL', 'periode_id' => $periode->id],
                [
                    'judul_proyek' => 'Kelompok Demo PBL',
                    'dosen_id' => null,
                    'tanggal_dibuat' => now()->toDateString(),
                    'status' => 'Aktif',
                ],
            );
            $riwayatSeederLama = $kelompok->riwayatPenugasan()
                ->where([
                    'dosen_id' => $dosenWebId,
                    'periode_id' => $periode->id,
                    'koordinator_id' => $koordinator->id,
                    'aksi' => 'penugasan_baru',
                    'catatan' => 'Penugasan pembimbing awal Kelompok Demo PBL.',
                ]);
            if ($dosenWebId !== null && (int) $kelompok->dosen_id === $dosenWebId && $riwayatSeederLama->exists()
                && $kelompok->riwayatPenugasan()->count() === 1) {
                $kelompok->update([
                    'dosen_id' => null,
                    'judul_proyek' => $kelompok->judul_proyek ?: $kelompok->nama_kelompok,
                ]);
                $riwayatSeederLama->delete();
            }

            foreach (['02', '03'] as $nomorKelompok) {
                $namaKelompok = 'Kelompok Demo PBL '.$nomorKelompok;
                $kelompokTambahan = $kelas->kelompok()->firstOrCreate(
                    ['nama_kelompok' => $namaKelompok, 'periode_id' => $periode->id],
                    [
                        'judul_proyek' => $namaKelompok,
                        'dosen_id' => null,
                        'tanggal_dibuat' => now()->toDateString(),
                        'status' => 'Aktif',
                    ],
                );
                if ($kelompokTambahan->anggotaKelompok()->exists()) {
                    continue;
                }

                $isKetua = true;
                foreach (range(1, 4) as $nomorAnggota) {
                    $nim = 'DUMMY-PBL-'.$nomorKelompok.'-'.$nomorAnggota;
                    $mahasiswaDummy = $kelas->mahasiswa()->firstOrCreate(
                        ['nim' => $nim, 'email' => strtolower($nim).'@demo.sim-pbl.test'],
                        [
                            'nama' => "Mahasiswa Dummy {$nomorKelompok}-{$nomorAnggota}",
                            'password' => Str::random(48),
                            'is_aktif' => true,
                        ],
                    );
                    if ($mahasiswaDummy->kelompok()->where('kelompok.periode_id', $periode->id)->exists()) {
                        continue;
                    }

                    $kelompokTambahan->anggotaKelompok()->create([
                        'mahasiswa_id' => $mahasiswaDummy->id,
                        'role_label' => $isKetua ? 'Ketua' : 'Anggota',
                        'is_ketua' => $isKetua,
                    ]);
                    $isKetua = false;
                }
            }

            foreach (range(1, 4) as $nomor) {
                $nim = '990000000'.$nomor;
                $mahasiswa = Mahasiswa::firstOrCreate(
                    ['nim' => $nim, 'email' => $nim.'@demo.sim-pbl.test'],
                    ['nama' => 'Mahasiswa Demo '.$nomor, 'password' => $password, 'kelas_id' => $kelas->id, 'is_aktif' => true],
                );
                $akunDemo[] = $mahasiswa;
                $kelompok->anggotaKelompok()->firstOrCreate(
                    ['mahasiswa_id' => $mahasiswa->id],
                    ['role_label' => $nomor === 1 ? 'Ketua' : 'Anggota', 'is_ketua' => $nomor === 1],
                );
                $mahasiswa->notifikasi()->where([
                    'judul' => 'Kelompok Demo PBL siap memulai',
                    'isi' => 'Buka menu Milestone untuk melihat tugas tiga mata kuliah pengampu.',
                    'tautan' => route('mahasiswa.milestone', absolute: false),
                ])->delete();
            }
            $koordinator->notifikasi()->where([
                'judul' => 'Kelompok Demo PBL siap dipantau',
                'isi' => 'Empat mahasiswa terdaftar dan tiga dosen sudah mendapat penugasan.',
            ])->delete();

            foreach ($akunDemo as $akun) {
                if (! Hash::check($password, $akun->getAuthPassword())) {
                    $akun->setRememberToken(null);
                    $akun->update(['password' => $password]);
                }
            }
        });
    }
}
