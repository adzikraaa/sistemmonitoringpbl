<?php

namespace Tests\Feature;

use App\Models\AnggotaKelompok;
use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\Kelompok;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Milestone;
use App\Models\Notifikasi;
use App\Models\PengumpulanMilestone;
use App\Models\Periode;
use App\Models\Proposal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DosenKelompokTest extends TestCase
{
    use RefreshDatabase;

    public function test_daftar_kelompok_menyelaraskan_status_terlambat_review_dan_judul_proyek(): void
    {
        $this->travelTo('2026-11-28 12:00:00');
        [$dosen, $periode, $kelasA] = $this->buatKonteksDosen();

        Kelas::create([
            'nama_kelas' => 'SIB 3Z',
            'prodi' => 'Sistem Informasi Bisnis',
            'periode_id' => $periode->id,
            'is_aktif' => true,
        ]);

        $kelompokTerlambat = Kelompok::create([
            'nama_kelompok' => 'Kelompok Terlambat',
            'judul_proyek' => null,
            'dosen_id' => $dosen->id,
            'kelas_id' => $kelasA->id,
            'periode_id' => $periode->id,
            'status' => 'aktif',
            'tanggal_dibuat' => now()->subDays(10)->toDateString(),
        ]);
        $kelompokTerlambat->forceFill([
            'created_at' => now()->subDays(10),
            'updated_at' => now()->subDays(10),
        ])->saveQuietly();

        $kelompokReview = Kelompok::create([
            'nama_kelompok' => 'Kelompok Menunggu Review',
            'judul_proyek' => null,
            'dosen_id' => $dosen->id,
            'kelas_id' => $kelasA->id,
            'periode_id' => $periode->id,
            'status' => 'aktif',
            'tanggal_dibuat' => now()->subDays(2)->toDateString(),
        ]);

        $proposal = Proposal::create([
            'kelompok_id' => $kelompokReview->id,
            'judul' => 'Aplikasi Monitoring Inventaris',
            'deskripsi' => 'Deskripsi proposal.',
            'latar_belakang' => 'Latar belakang.',
            'tujuan' => 'Tujuan.',
            'metode' => 'Metode.',
            'status' => 'diajukan',
            'tanggal_pengajuan' => now()->subDay()->toDateString(),
        ]);
        $proposal->forceFill([
            'created_at' => now()->subDay(),
            'updated_at' => now()->subDay(),
        ])->saveQuietly();

        $response = $this->actingAs($dosen, 'dosen')
            ->withSession(['dosen.semester_id' => (string) $periode->id, 'dosen_active_class_id' => $kelasA->id])
            ->get(route('dosen.kelompok'));

        $response->assertOk();
        $response->assertSee('Kelompok Terlambat');
        $response->assertSee('Belum ada judul proyek');
        $response->assertDontSee('Sistem Informasi Monitoring PBL');
        $response->assertSee('Aplikasi Monitoring Inventaris');
        $response->assertDontSee('SIB 3Z');

        // Filter Terlambat menampilkan tepat kartu kelompok yang terlambat
        $this->actingAs($dosen, 'dosen')
            ->withSession(['dosen.semester_id' => (string) $periode->id, 'dosen_active_class_id' => $kelasA->id])
            ->get(route('dosen.kelompok', ['status' => 'Terlambat']))
            ->assertOk()
            ->assertSee('Semua kelompok (1)')
            ->assertSee('>Kelompok Terlambat</h3>', false)
            ->assertDontSee('>Kelompok Menunggu Review</h3>', false);

        // Filter Review menampilkan tepat kartu kelompok yang menunggu review
        $this->actingAs($dosen, 'dosen')
            ->withSession(['dosen.semester_id' => (string) $periode->id, 'dosen_active_class_id' => $kelasA->id])
            ->get(route('dosen.kelompok', ['status' => 'Review']))
            ->assertOk()
            ->assertSee('Semua kelompok (1)')
            ->assertSee('>Kelompok Menunggu Review</h3>', false)
            ->assertDontSee('>Kelompok Terlambat</h3>', false);
    }

    public function test_detail_kelompok_menampilkan_status_sinkron_dan_bukti_pekerjaan_milestone(): void
    {
        $this->travelTo('2026-11-28 12:00:00');
        [$dosen, $periode, $kelasA] = $this->buatKonteksDosen();

        $mahasiswa = Mahasiswa::create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@student.polinema.ac.id',
            'password' => 'secret123',
            'nim' => '244107060001',
            'kelas_id' => $kelasA->id,
            'is_aktif' => true,
        ]);

        $kelompok = Kelompok::create([
            'nama_kelompok' => 'Kelompok 01',
            'judul_proyek' => 'Portal Akademik Terpadu',
            'dosen_id' => $dosen->id,
            'kelas_id' => $kelasA->id,
            'periode_id' => $periode->id,
            'status' => 'aktif',
            'tanggal_dibuat' => now()->subDays(3)->toDateString(),
        ]);

        $mataKuliah = MataKuliah::create([
            'kode' => 'SIB301',
            'nama_matkul' => 'Pemrograman Web Lanjut',
            'prodi' => 'Sistem Informasi Bisnis',
            'sks' => 3,
            'semester' => 5,
            'is_aktif' => true,
        ]);

        $milestone = Milestone::create([
            'periode_id' => $periode->id,
            'kode' => 'M01',
            'judul' => 'Inisiasi & Analisis Kebutuhan',
            'deskripsi' => 'Tahap awal proyek.',
            'urutan' => 1,
            'tanggal_mulai' => '2026-09-01',
            'deadline' => '2026-10-01',
        ]);

        PengumpulanMilestone::create([
            'kelompok_id' => $kelompok->id,
            'milestone_id' => $milestone->id,
            'diunggah_oleh' => $mahasiswa->id,
            'mata_kuliah' => $mataKuliah->slug,
            'file_name' => 'laporan-m1.pdf',
            'file_path' => 'milestone/laporan-m1.pdf',
            'catatan' => 'Laporan awal selesai.',
            'status' => 'diajukan',
        ]);

        $this->actingAs($dosen, 'dosen')
            ->withSession(['dosen_active_class_id' => $kelasA->id])
            ->get(route('dosen.kelompok.show', $kelompok->id))
            ->assertOk()
            ->assertSee('Portal Akademik Terpadu')
            ->assertSee('Laporan Milestone (Bukti Pekerjaan)')
            ->assertSee('Inisiasi & Analisis Kebutuhan')
            ->assertSee('Buka Laporan Aktivitas');
    }

    public function test_kirim_pengingat_menyimpan_notifikasi_tanpa_menampilkan_panel_pengingat(): void
    {
        $this->travelTo('2026-11-28 14:30:00');
        [$dosen, $periode, $kelasA] = $this->buatKonteksDosen();

        $mahasiswa = Mahasiswa::create([
            'nama' => 'Siti Rahma',
            'email' => 'siti@student.polinema.ac.id',
            'password' => 'secret123',
            'nim' => '244107060044',
            'kelas_id' => $kelasA->id,
            'is_aktif' => true,
        ]);

        $kelompok = Kelompok::create([
            'nama_kelompok' => 'Kelompok Uji 244107060044',
            'judul_proyek' => 'Sistem Inventaris Kampus',
            'dosen_id' => $dosen->id,
            'kelas_id' => $kelasA->id,
            'periode_id' => $periode->id,
            'status' => 'aktif',
            'tanggal_dibuat' => now()->subDays(9)->toDateString(),
        ]);
        $kelompok->forceFill([
            'created_at' => now()->subDays(9),
            'updated_at' => now()->subDays(9),
        ])->saveQuietly();

        AnggotaKelompok::create([
            'kelompok_id' => $kelompok->id,
            'mahasiswa_id' => $mahasiswa->id,
            'role_label' => 'Ketua',
            'is_ketua' => true,
        ]);

        $this->actingAs($dosen, 'dosen')
            ->withSession(['dosen.semester_id' => (string) $periode->id, 'dosen_active_class_id' => $kelasA->id])
            ->get(route('dosen.kelompok'))
            ->assertOk()
            ->assertDontSee('CATATAN BIMBINGAN AKTIF')
            ->assertDontSee('Riwayat Pengingat Bimbingan');

        // Kirim pengingat bimbingan
        $pesan = 'Segera unggah logbook mingguan sebelum Jumat.';
        $this->actingAs($dosen, 'dosen')
            ->withSession(['dosen.semester_id' => (string) $periode->id, 'dosen_active_class_id' => $kelasA->id])
            ->post(route('dosen.kelompok.pengingat'), [
                'kelompok_nama' => 'Kelompok Uji 244107060044',
                'pesan' => $pesan,
            ])
            ->assertRedirect(route('dosen.kelompok'))
            ->assertSessionHas('success', 'Pengingat bimbingan berhasil dikirim ke Kelompok Uji 244107060044!');

        // Mahasiswa menerima notifikasi di tabel notifikasi
        $this->assertDatabaseHas('notifikasi', [
            'penerima_type' => $mahasiswa->getMorphClass(),
            'penerima_id' => $mahasiswa->id,
            'judul' => 'Pengingat Bimbingan: Kelompok Uji 244107060044',
        ]);

        // Kartu kelompok menampilkan penanda pengingat.
        $this->actingAs($dosen, 'dosen')
            ->withSession(['dosen.semester_id' => (string) $periode->id, 'dosen_active_class_id' => $kelasA->id])
            ->get(route('dosen.kelompok'))
            ->assertOk()
            ->assertSee('Sudah diingatkan')
            ->assertDontSee('Riwayat Pengingat Bimbingan')
            ->assertDontSee($pesan);
    }

    /**
     * @return array{Dosen, Periode, Kelas}
     */
    private function buatKonteksDosen(): array
    {
        $periode = Periode::create([
            'nama_periode' => 'Ganjil',
            'tahun_akademik' => '2026/2027',
            'tanggal_mulai' => '2026-09-01',
            'tanggal_selesai' => '2027-01-31',
            'is_aktif' => true,
        ]);

        $dosen = Dosen::create([
            'nama' => 'Dr. Pramana Yoga',
            'email' => 'pramana@polinema.ac.id',
            'password' => 'secret123',
            'nidn' => '0011223344',
            'is_aktif' => true,
        ]);

        $kelasA = Kelas::create([
            'nama_kelas' => 'SIB 3A',
            'prodi' => 'Sistem Informasi Bisnis',
            'periode_id' => $periode->id,
            'is_aktif' => true,
        ]);

        return [$dosen, $periode, $kelasA];
    }
}
