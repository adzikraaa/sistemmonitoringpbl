<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\MataKuliah;
use App\Models\Periode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KelompokMahasiswaTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_kelompok_menampilkan_nama_dan_pengampu_kelas(): void
    {
        $periode = Periode::create([
            'nama_periode' => 'Genap 2026/2027',
            'tahun_akademik' => '2026/2027',
            'tanggal_mulai' => '2027-01-24',
            'tanggal_selesai' => '2027-07-24',
            'is_aktif' => true,
        ]);
        $kelas = $periode->kelas()->create(['nama_kelas' => 'SIB 3A']);
        $dosen = Dosen::create([
            'nama' => 'Dosen Pengampu Uji', 'nidn' => '3900000001', 'email' => 'dosen@example.test', 'password' => 'secret123',
        ]);
        $mataKuliah = MataKuliah::create(['nama_matkul' => 'Pemrograman Web Lanjut']);
        $kelas->dosenPengampu()->create(['dosen_id' => $dosen->id, 'mata_kuliah_id' => $mataKuliah->id]);
        $kelompok = $kelas->kelompok()->create([
            'nama_kelompok' => 'Kelompok Aplikasi Kampus',
            'periode_id' => $periode->id,
            'tanggal_dibuat' => '2027-01-24',
        ]);
        $mahasiswa = $kelas->mahasiswa()->create([
            'nama' => 'Anggota Uji', 'nim' => '2900000001', 'email' => 'anggota@example.test', 'password' => 'secret123',
        ]);
        $kelompok->mahasiswa()->attach($mahasiswa, ['role_label' => 'Ketua', 'is_ketua' => true]);

        $this->withoutVite()->actingAs($mahasiswa, 'mahasiswa')
            ->get(route('mahasiswa.kelompok'))
            ->assertOk()
            ->assertSee('Kelompok Aplikasi Kampus')
            ->assertSee('DOSEN PENGAMPU')
            ->assertSee('Dosen Pengampu Uji')
            ->assertSee('Ketua')
            ->assertDontSee('MILESTONE PERIODE')
            ->assertDontSee('Progress keseluruhan');

        $kelompok->mahasiswa()->detach($mahasiswa);
        $this->get(route('mahasiswa.kelompok'))
            ->assertOk()
            ->assertSee('Belum ada kelompok')
            ->assertDontSee('Dosen Pengampu Uji');
    }
}
