<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Middleware\EnsureKelompokMahasiswaAktif;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// ─── Auth routes (hanya untuk yang belum login) ───────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
});

Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ─── Ruang Mahasiswa (wajib login sebagai mahasiswa) ─────────────────────────
Route::prefix('mahasiswa')->name('mahasiswa.')->middleware(['auth:mahasiswa', EnsureKelompokMahasiswaAktif::class])->group(function () {
    Route::get('/pilih-semester', [MahasiswaController::class, 'pilihSemester'])->name('pilih-semester');
    Route::get('/dashboard', [MahasiswaController::class, 'dashboard'])->name('dashboard');
    Route::get('/kelompok', [MahasiswaController::class, 'kelompok'])->name('kelompok');
    Route::get('/proposal', [MahasiswaController::class, 'proposal'])->name('proposal');
    Route::get('/proposal/download/{id?}', [MahasiswaController::class, 'downloadProposal'])->name('proposal.download');
    Route::post('/proposal', [MahasiswaController::class, 'storeProposal'])->name('proposal.store');
    Route::put('/proposal/{id?}', [MahasiswaController::class, 'updateProposal'])->name('proposal.update');
    Route::delete('/proposal/{id?}', [MahasiswaController::class, 'destroyProposal'])->name('proposal.destroy');
    Route::get('/logbook', [MahasiswaController::class, 'logbook'])->name('logbook');
    Route::get('/logbook/download/{id}', [MahasiswaController::class, 'downloadLogbook'])->name('logbook.download');
    Route::post('/logbook', [MahasiswaController::class, 'storeLogbook'])->name('logbook.store');
    Route::put('/logbook/{id}', [MahasiswaController::class, 'updateLogbook'])->name('logbook.update');

    Route::get('/milestone', [MahasiswaController::class, 'milestone'])->name('milestone');
    Route::get('/milestone/{id}', [MahasiswaController::class, 'milestoneDetail'])->name('milestone.detail');
    Route::post('/milestone/{id}/upload', [MahasiswaController::class, 'storeMilestoneUpload'])->name('milestone.upload');
    Route::get('/milestone-berkas/{pengumpulan}', [MahasiswaController::class, 'downloadMilestoneSubmission'])->name('milestone.berkas.download');
    Route::get('/notifikasi', [MahasiswaController::class, 'notifikasi'])->name('notifikasi');
    Route::post('/notifikasi/{notifikasi}/baca', [MahasiswaController::class, 'tandaiNotifikasiDibaca'])->name('notifikasi.baca');
    Route::post('/notifikasi/baca-semua', [MahasiswaController::class, 'tandaiSemuaNotifikasiDibaca'])->name('notifikasi.baca-semua');
});

// ─── Role-specific routes ─────────────────────────────────────────────────────
require __DIR__.'/mahasiswa.php';
require __DIR__.'/dosen.php';
require __DIR__.'/koordinator.php';
