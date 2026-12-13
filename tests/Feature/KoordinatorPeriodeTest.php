<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\Kelompok;
use App\Models\Koordinator;
use App\Models\Mahasiswa;
use App\Models\Milestone;
use App\Models\Periode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KoordinatorPeriodeTest extends TestCase
{
    use RefreshDatabase;

    public function test_ganti_periode_menyembunyikan_data_lama_sampai_periode_asalnya_diaktifkan_kembali(): void
    {
        $koordinator = $this->buatKoordinator();
        $periodeLama = $this->buatPeriode('Ganjil', '2025/2026', true);
        $periodeBaru = $this->buatPeriode('Genap', '2026/2027', false);
        $kelas = Kelas::create([
            'nama_kelas' => 'SIB Periode Lama', 'periode_id' => $periodeLama->id, 'is_aktif' => true,
        ]);
        $dosen = Dosen::create([
            'nama' => 'Dosen Periode', 'email' => 'dosen-periode@test.com', 'nidn' => '900000011',
            'password' => 'password123', 'is_aktif' => true,
        ]);
        $mahasiswa = Mahasiswa::create([
            'nama' => 'Mahasiswa Periode', 'email' => 'mahasiswa-periode@test.com', 'nim' => '202500001',
            'password' => 'password123', 'kelas_id' => $kelas->id, 'is_aktif' => true,
        ]);
        $kelompok = Kelompok::create([
            'nama_kelompok' => 'Kelompok Periode Lama', 'kelas_id' => $kelas->id, 'periode_id' => $periodeLama->id,
            'dosen_id' => $dosen->id, 'tanggal_dibuat' => '2025-09-01',
        ]);
        $kelompok->mahasiswa()->attach($mahasiswa->id, ['is_ketua' => true, 'role_label' => 'Ketua']);
        $milestone = Milestone::create([
            'periode_id' => $periodeLama->id, 'judul' => 'Milestone Periode Lama', 'kode' => 'M01', 'urutan' => 1,
        ]);

        $this->actingAs($mahasiswa, 'mahasiswa')->get(route('mahasiswa.pilih-semester'))
            ->assertOk()->assertSee('Kelompok Periode Lama')->assertSee('SIB Periode Lama');

        $this->actingAs($koordinator, 'koordinator')->post(route('koordinator.periode.activate', $periodeBaru))
            ->assertRedirect(route('koordinator.periode.index'));
        $this->get(route('koordinator.dashboard'))->assertOk()->assertViewHas('totalKelompok', 0);
        $this->get(route('koordinator.kelompok.index'))->assertOk()->assertDontSee('Kelompok Periode Lama');
        $this->get(route('koordinator.kelompok.show', $kelompok))->assertNotFound();
        $this->get(route('koordinator.master-data.kelas'))->assertOk()->assertDontSee('SIB Periode Lama');
        $this->get(route('koordinator.penugasan-dosen.index'))->assertOk()->assertDontSee('SIB Periode Lama');
        $this->get(route('koordinator.milestone-global.index'))->assertOk()->assertDontSee('Milestone Periode Lama');

        $this->actingAs($dosen, 'dosen')->withSession([
            'dosen.semester_id' => (string) $periodeLama->id, 'dosen_active_class_id' => $kelas->id,
        ])->get(route('dosen.dashboard'))
            ->assertRedirect(route('dosen.pilih-semester'))
            ->assertSessionMissing('dosen_active_class_id');

        $this->actingAs($mahasiswa, 'mahasiswa')->get(route('mahasiswa.pilih-semester'))
            ->assertOk()->assertSee('Genap 2026/2027')
            ->assertSee('Anda belum tergabung dalam kelompok pada periode ini.')
            ->assertDontSee('Kelompok Periode Lama')->assertDontSee('SIB Periode Lama');

        $this->assertSame($periodeLama->id, $kelompok->refresh()->periode_id);
        $this->assertSame($periodeLama->id, $milestone->refresh()->periode_id);

        $this->actingAs($koordinator, 'koordinator')->post(route('koordinator.periode.activate', $periodeLama))
            ->assertRedirect(route('koordinator.periode.index'));
        $this->get(route('koordinator.kelompok.index'))->assertOk()->assertSee('Kelompok Periode Lama');
        $this->get(route('koordinator.milestone-global.index'))->assertOk()->assertSee('Milestone Periode Lama');
    }

    public function test_periode_baru_dari_riwayat_dapat_diaktifkan(): void
    {
        $koordinator = $this->buatKoordinator();
        $periodeLama = $this->buatPeriode('Ganjil', '2025/2026', true);

        $this->actingAs($koordinator, 'koordinator')
            ->post(route('koordinator.periode.store'), [
                'nama_periode' => 'Genap',
                'tahun_akademik' => '2026/2027',
                'tanggal_mulai' => '2027-02-01',
                'tanggal_selesai' => '2027-07-31',
            ])
            ->assertRedirect(route('koordinator.periode.index'));

        $periodeBaru = Periode::query()->where('tahun_akademik', '2026/2027')->firstOrFail();
        $this->assertFalse($periodeBaru->is_aktif);

        $response = $this->actingAs($koordinator, 'koordinator')
            ->post(route('koordinator.periode.activate', $periodeBaru));

        $response->assertRedirect(route('koordinator.periode.index'));
        $response->assertSessionHas('success');
        $this->assertTrue($periodeBaru->fresh()->is_aktif);
        $this->assertFalse($periodeLama->fresh()->is_aktif);
        $this->assertSame(1, Periode::query()->where('is_aktif', true)->count());
    }

    public function test_periode_aktif_dapat_dinonaktifkan(): void
    {
        $koordinator = $this->buatKoordinator();
        $periode = $this->buatPeriode('Ganjil', '2026/2027', true);

        $response = $this->actingAs($koordinator, 'koordinator')
            ->post(route('koordinator.periode.deactivate', $periode));

        $response->assertRedirect(route('koordinator.periode.index'));
        $this->assertFalse($periode->fresh()->is_aktif);
    }

    public function test_halaman_tidak_menampilkan_kartu_acuan_dan_angka_fallback(): void
    {
        $koordinator = $this->buatKoordinator();
        $this->buatPeriode('Ganjil', '2026/2027', true);

        $response = $this->actingAs($koordinator, 'koordinator')
            ->get(route('koordinator.periode.index'));

        $response->assertOk();
        $response->assertDontSee('Satu periode, satu acuan');
        $response->assertDontSee('72 mahasiswa');
        $response->assertDontSee('Tidak ada periode aktif yang tumpang tindih');
    }

    public function test_nama_semester_lama_tidak_menggandakan_tahun_akademik(): void
    {
        $koordinator = $this->buatKoordinator();
        Periode::create([
            'nama_periode' => 'Ganjil 2026/2027',
            'tahun_akademik' => '2026/2027',
            'tanggal_mulai' => '2026-09-01',
            'tanggal_selesai' => '2027-01-31',
            'is_aktif' => true,
        ]);

        $response = $this->actingAs($koordinator, 'koordinator')
            ->get(route('koordinator.periode.index'));

        $response->assertOk();
        $response->assertSee('Ganjil 2026/2027');
        $response->assertDontSee('Ganjil 2026/2027 2026/2027');
        $response->assertSee('<option value="Ganjil" selected>Ganjil</option>', false);
    }

    public function test_form_aktifkan_periode_mengirim_method_post_tanpa_method_spoofing(): void
    {
        $koordinator = $this->buatKoordinator();
        $this->buatPeriode('Ganjil', '2025/2026', true);
        $periodeNonaktif = $this->buatPeriode('Genap', '2026/2027', false);

        $response = $this->actingAs($koordinator, 'koordinator')
            ->get(route('koordinator.periode.index'));

        $response->assertOk();
        $response->assertSeeInOrder([
            route('koordinator.periode.activate', $periodeNonaktif),
            'Aktifkan',
        ], false);
        $response->assertDontSee('name="_method" value="PATCH"', false);
    }

    public function test_menu_utama_master_data_mengarah_ke_mata_kuliah(): void
    {
        $koordinator = $this->buatKoordinator();

        $response = $this->actingAs($koordinator, 'koordinator')
            ->get(route('koordinator.periode.index'));

        $response->assertOk();
        $response->assertSeeInOrder([
            'href="'.route('koordinator.master-data.mata-kuliah').'"',
            '<span>Master Data</span>',
        ], false);
    }

    public function test_menolak_tambah_periode_dengan_tanggal_tumpang_tindih(): void
    {
        $koordinator = $this->buatKoordinator();
        $this->buatPeriode('Ganjil', '2026/2027', true); // 2026-09-01 s.d. 2027-01-31

        $response = $this->actingAs($koordinator, 'koordinator')
            ->from(route('koordinator.periode.index'))
            ->post(route('koordinator.periode.store'), [
                'nama_periode' => 'Genap',
                'tahun_akademik' => '2026/2027',
                'tanggal_mulai' => '2027-01-15',
                'tanggal_selesai' => '2027-06-30',
            ]);

        $response->assertRedirect(route('koordinator.periode.index'));
        $response->assertSessionHasErrors(['tanggal_mulai']);
        $this->assertSame(1, Periode::query()->count());
    }

    public function test_menolak_ubah_periode_jika_tanggal_tumpang_tindih_dengan_periode_lain(): void
    {
        $koordinator = $this->buatKoordinator();
        $this->buatPeriode('Ganjil', '2025/2026', false); // 2025-09-01 s.d. 2026-01-31
        $periodeAktif = $this->buatPeriode('Ganjil', '2026/2027', true); // 2026-09-01 s.d. 2027-01-31

        $response = $this->actingAs($koordinator, 'koordinator')
            ->from(route('koordinator.periode.index'))
            ->put(route('koordinator.periode.update', $periodeAktif), [
                'nama_periode' => 'Ganjil',
                'tahun_akademik' => '2026/2027',
                'tanggal_mulai' => '2026-01-10',
                'tanggal_selesai' => '2027-01-31',
            ]);

        $response->assertRedirect(route('koordinator.periode.index'));
        $response->assertSessionHasErrors(['tanggal_mulai']);
        $this->assertSame('2026-09-01', $periodeAktif->fresh()->tanggal_mulai->format('Y-m-d'));
    }

    public function test_error_modal_tambah_semester_tidak_menimpa_form_edit_semester_berjalan(): void
    {
        $koordinator = $this->buatKoordinator();
        $this->buatPeriode('Ganjil', '2026/2027', true); // 2026-09-01 s.d. 2027-01-31

        $response = $this->actingAs($koordinator, 'koordinator')
            ->followingRedirects()
            ->from(route('koordinator.periode.index'))
            ->post(route('koordinator.periode.store'), [
                '_form_mode' => 'create',
                'nama_periode' => 'Genap',
                'tahun_akademik' => '2099/2100',
                'tanggal_mulai' => '2027-01-15',
                'tanggal_selesai' => '2027-06-30',
            ]);

        $response->assertOk();
        $response->assertSee('Rentang tanggal tumpang tindih dengan periode');
        $response->assertDontSee('Gagal menyimpan periode:');
        $response->assertSee('value="2026/2027"', false);
        $response->assertSee('value="2026-09-01"', false);
        $response->assertSee('value="2099/2100"', false);
    }

    public function test_error_validasi_modal_tambah_tidak_menimpa_form_pengaturan_semester_berjalan(): void
    {
        $koordinator = $this->buatKoordinator();
        $this->buatPeriode('Ganjil', '2026/2027', true); // 2026-09-01 s.d. 2027-01-31

        $response = $this->actingAs($koordinator, 'koordinator')
            ->followingRedirects()
            ->from(route('koordinator.periode.index'))
            ->post(route('koordinator.periode.store'), [
                '_form_mode' => 'create',
                'nama_periode' => 'Genap',
                'tahun_akademik' => '2027/2028',
                'tanggal_mulai' => '2027-01-15',
                'tanggal_selesai' => '2027-06-30',
            ]);

        $response->assertOk();
        $response->assertSee('id="modal-tambah-error"', false);
        $response->assertDontSee('Gagal menyimpan periode:');
        $response->assertSeeInOrder([
            'name="_form_mode" value="edit"',
            '<option value="Ganjil" selected>Ganjil</option>',
            'name="tahun_akademik" value="2026/2027"',
            'name="tanggal_mulai" value="2026-09-01"',
            'name="tanggal_selesai" value="2027-01-31"',
            'id="form-tambah-semester"',
            '<option value="Genap" selected>Genap</option>',
            'name="tahun_akademik" value="2027/2028"',
            'name="tanggal_mulai" value="2027-01-15"',
            'name="tanggal_selesai" value="2027-06-30"',
        ], false);
    }

    private function buatKoordinator(): Koordinator
    {
        return Koordinator::create([
            'nama' => 'Koordinator Periode',
            'email' => 'koordinator-periode@test.com',
            'password' => 'password123',
            'nidn' => '900000010',
        ]);
    }

    private function buatPeriode(string $nama, string $tahun, bool $aktif): Periode
    {
        return Periode::create([
            'nama_periode' => $nama,
            'tahun_akademik' => $tahun,
            'tanggal_mulai' => $tahun === '2025/2026' ? '2025-09-01' : '2026-09-01',
            'tanggal_selesai' => $tahun === '2025/2026' ? '2026-01-31' : '2027-01-31',
            'is_aktif' => $aktif,
        ]);
    }
}
