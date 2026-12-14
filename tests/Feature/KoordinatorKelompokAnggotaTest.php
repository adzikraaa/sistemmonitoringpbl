<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\Kelompok;
use App\Models\Koordinator;
use App\Models\Mahasiswa;
use App\Models\Periode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KoordinatorKelompokAnggotaTest extends TestCase
{
    use RefreshDatabase;

    public function test_coordinator_root_redirects_to_dashboard(): void
    {
        $koordinator = Koordinator::create([
            'nama' => 'Koordinator Root',
            'email' => 'koordinator.root@test.com',
            'password' => 'password123',
            'nidn' => '000111225',
        ]);

        $response = $this->actingAs($koordinator, 'koordinator')->get('/koordinator');

        $response->assertRedirect(route('koordinator.dashboard'));
    }

    public function test_coordinator_can_add_member_to_kelompok(): void
    {
        $koordinator = Koordinator::create([
            'nama' => 'Koordinator Test',
            'email' => 'koordinator@test.com',
            'password' => 'password123',
            'nidn' => '000111222',
        ]);

        $kelas = Kelas::create([
            'nama_kelas' => 'SIB 3C',
            'status' => 'Aktif',
        ]);

        $periode = Periode::create([
            'nama_periode' => 'Ganjil 2026/2027',
            'tahun_akademik' => '2026/2027',
            'tanggal_mulai' => '2026-09-01',
            'tanggal_selesai' => '2026-12-31',
            'is_aktif' => true,
        ]);

        $dosen = Dosen::create([
            'nama' => 'Dr. Dosen Test',
            'nidn' => '0034567890',
            'email' => 'dosen@test.com',
            'password' => 'password123',
            'is_aktif' => true,
        ]);

        $kelompok = Kelompok::create([
            'nama_kelompok' => 'Kelompok Test',
            'judul_proyek' => 'Proyek Test',
            'kelas_id' => $kelas->id,
            'periode_id' => $periode->id,
            'dosen_id' => $dosen->id,
            'tanggal_dibuat' => now()->toDateString(),
        ]);

        $mahasiswa = Mahasiswa::create([
            'nama' => 'Mahasiswa Baru',
            'email' => 'mahasiswa@test.com',
            'password' => 'password123',
            'nim' => '2025001',
            'kelas_id' => $kelas->id,
        ]);

        $response = $this->actingAs($koordinator, 'koordinator')->post(route('koordinator.kelompok.anggota.store', $kelompok->id), [
            'mahasiswa_id' => $mahasiswa->id,
            'role_label' => 'Anggota',
        ]);

        $response->assertRedirect(route('koordinator.kelompok.show', $kelompok->id));
        $this->assertDatabaseHas('anggota_kelompok', [
            'kelompok_id' => $kelompok->id,
            'mahasiswa_id' => $mahasiswa->id,
            'role_label' => 'Anggota',
        ]);
    }

    public function test_pencarian_anggota_memuat_mahasiswa_dan_menggunakan_event_klik_luar_yang_stabil(): void
    {
        $koordinator = Koordinator::create([
            'nama' => 'Koordinator Pencarian',
            'email' => 'koordinator.search@test.com',
            'password' => 'password123',
            'nidn' => '000111229',
        ]);
        $periode = Periode::create([
            'nama_periode' => 'Ganjil',
            'tahun_akademik' => '2026/2027',
            'tanggal_mulai' => '2026-09-01',
            'tanggal_selesai' => '2027-01-31',
            'is_aktif' => true,
        ]);
        $kelas = Kelas::create(['nama_kelas' => 'SIB 3F', 'periode_id' => $periode->id, 'is_aktif' => true]);
        Mahasiswa::create([
            'nama' => 'Mahasiswa Dapat Dicari',
            'email' => 'mahasiswa.search@test.com',
            'password' => 'password123',
            'nim' => '2025099',
            'kelas_id' => $kelas->id,
            'is_aktif' => true,
        ]);

        $response = $this->actingAs($koordinator, 'koordinator')
            ->get(route('koordinator.kelompok.index'));

        $response->assertOk();
        $response->assertSee('Mahasiswa Dapat Dicari');
        $response->assertSee("document.addEventListener('pointerdown'", false);
        $response->assertSee('aria-controls="kelompokMahasiswaResults"', false);
    }

    public function test_coordinator_can_update_kelompok_status_and_persist_it(): void
    {
        $koordinator = Koordinator::create([
            'nama' => 'Koordinator Test',
            'email' => 'koordinator.status@test.com',
            'password' => 'password123',
            'nidn' => '000111223',
        ]);

        $kelas = Kelas::create([
            'nama_kelas' => 'SIB 3D',
            'status' => 'Aktif',
        ]);

        $periode = Periode::create([
            'nama_periode' => 'Ganjil 2026/2027',
            'tahun_akademik' => '2026/2027',
            'tanggal_mulai' => '2026-09-01',
            'tanggal_selesai' => '2026-12-31',
            'is_aktif' => true,
        ]);

        $kelompok = Kelompok::create([
            'nama_kelompok' => 'Kelompok Status',
            'judul_proyek' => 'Proyek Status',
            'kelas_id' => $kelas->id,
            'periode_id' => $periode->id,
            'tanggal_dibuat' => now()->toDateString(),
            'status' => 'Aktif',
        ]);
        $mahasiswa = Mahasiswa::create([
            'nama' => 'Mahasiswa Kelompok Status',
            'nim' => '9900000001',
            'email' => '9900000001@demo.sim-pbl.test',
            'password' => 'password123',
            'kelas_id' => $kelas->id,
        ]);
        $kelompok->mahasiswa()->attach($mahasiswa->id, ['is_ketua' => true]);

        $response = $this->actingAs($koordinator, 'koordinator')->patch(route('koordinator.kelompok.update-status', $kelompok->id), [
            'status' => 'Nonaktif',
        ]);

        $response->assertRedirect(route('koordinator.kelompok.index'));
        $this->assertDatabaseHas('kelompok', [
            'id' => $kelompok->id,
            'status' => 'Nonaktif',
        ]);

        $invalidResponse = $this->actingAs($koordinator, 'koordinator')
            ->from(route('koordinator.kelompok.index'))
            ->patch(route('koordinator.kelompok.update-status', $kelompok->id), [
                'status' => 'Ditangguhkan',
            ]);

        $invalidResponse->assertRedirect(route('koordinator.kelompok.index'));
        $invalidResponse->assertSessionHasErrors('status');

        $this->actingAs($mahasiswa, 'mahasiswa')->get(route('mahasiswa.dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['kelompok' => 'Kelompok Anda telah dinonaktifkan oleh koordinator.']);
        $this->assertGuest('mahasiswa');

        $this->app->instance('env', 'local');
        $this->withSession(['_token' => 'csrf-kelompok-status'])
            ->post(route('login'), [
                '_token' => 'csrf-kelompok-status',
                'identifier' => 'mhs1',
                'password' => 'password123',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('kelompok');
        $this->assertGuest('mahasiswa');
    }

    public function test_coordinator_can_delete_kelompok(): void
    {
        $koordinator = Koordinator::create([
            'nama' => 'Koordinator Delete',
            'email' => 'koordinator.delete@test.com',
            'password' => 'password123',
            'nidn' => '000111224',
        ]);

        $kelas = Kelas::create([
            'nama_kelas' => 'SIB 3E',
            'status' => 'Aktif',
        ]);

        $periode = Periode::create([
            'nama_periode' => 'Ganjil 2026/2027',
            'tahun_akademik' => '2026/2027',
            'tanggal_mulai' => '2026-09-01',
            'tanggal_selesai' => '2026-12-31',
            'is_aktif' => true,
        ]);

        $kelompok = Kelompok::create([
            'nama_kelompok' => 'Kelompok Delete',
            'judul_proyek' => 'Proyek Delete',
            'kelas_id' => $kelas->id,
            'periode_id' => $periode->id,
            'status' => 'Aktif',
            'tanggal_dibuat' => now()->toDateString(),
        ]);

        $response = $this->actingAs($koordinator, 'koordinator')->delete(route('koordinator.kelompok.destroy', $kelompok->id));

        $response->assertRedirect(route('koordinator.kelompok.index'));
        $this->assertDatabaseMissing('kelompok', [
            'id' => $kelompok->id,
        ]);
    }
}
