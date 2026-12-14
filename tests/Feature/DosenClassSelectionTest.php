<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\DosenPengampu;
use App\Models\Kelas;
use App\Models\Kelompok;
use App\Models\MataKuliah;
use App\Models\Periode;
use App\Models\Proposal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DosenClassSelectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_dosen_can_access_semester_and_activity_pages(): void
    {
        $dosen = Dosen::create([
            'nama' => 'Dian Hanifudin Subhi',
            'email' => 'dian.dosen@example.com',
            'password' => 'secret123',
            'nidn' => '000111222',
            'is_aktif' => true,
        ]);

        $this->actingAs($dosen, 'dosen')
            ->get(route('dosen.pilih-semester'))
            ->assertOk()
            ->assertSee('Koordinator belum mengaktifkan periode PBL.')
            ->assertDontSee('Minggu 9 / 16')
            ->assertSee('id="dp-logout-form" method="POST" action="'.route('logout').'"', false)
            ->assertSee('type="submit" form="dp-logout-form" class="dp-bottom__back"', false);

        $this->actingAs($dosen, 'dosen')
            ->get(route('dosen.laporan-aktivitas'))
            ->assertRedirect(route('dosen.pilih-kelas'));
        $this->get(route('dosen.kelompok', ['class_id' => 1]))
            ->assertRedirect(route('dosen.pilih-kelas'));
        $this->get(route('dosen.kelompok.show', 1))
            ->assertRedirect(route('dosen.pilih-kelas'));

        $this->actingAs($dosen, 'dosen')
            ->get(route('dosen.notifikasi'))
            ->assertOk();
    }

    public function test_pilih_semester_menampilkan_minggu_akademik_sesuai_kalender(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 13)->setTime(12, 0));
        Periode::create([
            'nama_periode' => 'Ganjil',
            'tahun_akademik' => '2026/2027',
            'tanggal_mulai' => '2026-09-01',
            'tanggal_selesai' => '2027-01-31',
            'is_aktif' => true,
        ]);
        $dosen = Dosen::create([
            'nama' => 'Dosen Kalender',
            'email' => 'dosen.kalender@example.com',
            'password' => 'secret123',
            'nidn' => '000111223',
            'is_aktif' => true,
        ]);

        $this->actingAs($dosen, 'dosen')
            ->get(route('dosen.pilih-semester'))
            ->assertOk()
            ->assertSee('Minggu Akademik')
            ->assertSee('Minggu 15 / 22')
            ->assertDontSee('Progres PBL');
    }

    public function test_dosen_can_select_a_semester_and_land_on_dashboard(): void
    {
        $periode = $this->buatPeriodeAktif();
        $dosen = Dosen::create([
            'nama' => 'Dian Hanifudin Subhi',
            'email' => 'dian.dosen@example.com',
            'password' => 'secret123',
            'nidn' => '000111222',
            'is_aktif' => true,
        ]);

        $response = $this->actingAs($dosen, 'dosen')
            ->withSession(['dosen_active_class_id' => 1])
            ->from(route('dosen.pilih-semester'))
            ->post(route('dosen.set-semester'), ['semester_id' => (string) $periode->id]);

        $response->assertRedirect(route('dosen.dashboard'));
        $response->assertSessionMissing('dosen_active_class_id');

        $this->followRedirects($response)
            ->assertOk()
            ->assertSee('Dashboard');
    }

    public function test_dosen_dashboard_is_available_after_semester_selection_without_class_selection(): void
    {
        $periode = $this->buatPeriodeAktif();
        $dosen = Dosen::create([
            'nama' => 'Dian Hanifudin Subhi',
            'email' => 'dian.dosen@example.com',
            'password' => 'secret123',
            'nidn' => '000111222',
            'is_aktif' => true,
        ]);

        $this->actingAs($dosen, 'dosen')
            ->withSession(['dosen.semester_id' => (string) $periode->id])
            ->get(route('dosen.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('aria-disabled="true" aria-describedby="dosen-pilih-kelas-petunjuk"', false)
            ->assertSee('Pilih kelas untuk membuka Kelompok dan Laporan Aktivitas.');
    }

    private function buatPeriodeAktif(): Periode
    {
        return Periode::create([
            'nama_periode' => 'Semester 5',
            'tahun_akademik' => '2026/2027',
            'tanggal_mulai' => '2026-08-01',
            'tanggal_selesai' => '2026-12-31',
            'is_aktif' => true,
        ]);
    }

    public function test_dosen_can_select_a_class_and_store_it_in_session(): void
    {
        $periode = $this->buatPeriodeAktif();

        $dosen = Dosen::create([
            'nama' => 'Dian Hanifudin Subhi',
            'email' => 'dian.dosen@example.com',
            'password' => 'secret123',
            'nidn' => '000111222',
            'is_aktif' => true,
        ]);

        $matkul = MataKuliah::create([
            'nama_matkul' => 'Proyek PBL',
            'prodi' => 'Sistem Informasi Bisnis',
            'sks' => 3,
            'is_aktif' => true,
        ]);

        $kelasA = Kelas::create([
            'nama_kelas' => 'SIB 3A',
            'prodi' => 'Sistem Informasi Bisnis',
            'periode_id' => $periode->id,
            'is_aktif' => true,
        ]);

        $kelasB = Kelas::create([
            'nama_kelas' => 'SIB 3B',
            'prodi' => 'Sistem Informasi Bisnis',
            'periode_id' => $periode->id,
            'is_aktif' => true,
        ]);

        DosenPengampu::create([
            'dosen_id' => $dosen->id,
            'mata_kuliah_id' => $matkul->id,
            'kelas_id' => $kelasB->id,
        ]);

        Kelompok::create([
            'nama_kelompok' => 'Kelompok 01',
            'dosen_id' => $dosen->id,
            'kelas_id' => $kelasB->id,
            'periode_id' => $periode->id,
            'tanggal_dibuat' => now()->toDateString(),
        ]);

        $kelompokLain = Kelompok::create([
            'nama_kelompok' => 'Kelompok Kelas Lain',
            'kelas_id' => $kelasA->id,
            'periode_id' => $periode->id,
            'tanggal_dibuat' => now()->toDateString(),
        ]);
        $proposalLain = Proposal::create([
            'kelompok_id' => $kelompokLain->id,
            'judul' => 'Proposal Kelas Lain',
            'deskripsi' => 'Proposal dari kelas yang tidak dipilih.',
            'latar_belakang' => 'Latar belakang pengujian.',
            'tujuan' => 'Menguji pemisahan laporan berdasarkan kelas.',
            'metode' => 'Pengujian akses melalui halaman dosen.',
            'status' => 'diajukan',
            'tanggal_pengajuan' => now()->toDateString(),
        ]);

        $this->actingAs($dosen, 'dosen')
            ->withSession(['dosen_active_class_id' => $kelasA->id])
            ->get(route('dosen.laporan-aktivitas'))
            ->assertRedirect(route('dosen.pilih-kelas'))
            ->assertSessionMissing('dosen_active_class_id');

        $this->from(route('dosen.pilih-kelas'))
            ->post(route('dosen.pilih-kelas.select'), ['class_id' => $kelasA->id])
            ->assertRedirect(route('dosen.pilih-kelas'))
            ->assertSessionMissing('dosen_active_class_id');

        $response = $this->actingAs($dosen, 'dosen')
            ->post(route('dosen.pilih-kelas.select'), ['class_id' => $kelasB->id]);

        $response->assertRedirect(route('dosen.laporan-aktivitas'));
        $response->assertSessionHas('dosen_active_class_id', $kelasB->id);
        $this->assertEquals($kelasB->id, session('dosen_active_class_id'));

        $this->actingAs($dosen, 'dosen')
            ->get(route('dosen.kelompok', ['class_id' => $kelasA->id]))
            ->assertOk()
            ->assertSee('Kelompok 01')
            ->assertDontSee('Kelompok Kelas Lain');

        $this->get(route('dosen.laporan-aktivitas'))
            ->assertOk()
            ->assertDontSee('Pilih kelas untuk membuka Kelompok dan Laporan Aktivitas.')
            ->assertDontSee('Proposal Kelas Lain');
        $this->get(route('dosen.laporan-aktivitas.proposal', $proposalLain->id))->assertNotFound();
        $this->get(route('dosen.kelompok.show', $kelompokLain->id))->assertNotFound();
    }
}
