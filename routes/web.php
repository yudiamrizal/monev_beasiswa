<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\PeriodeController;
use App\Http\Controllers\Admin\KegiatanController;
use App\Http\Controllers\Admin\KegiatanMonitoringController;
use App\Http\Controllers\Admin\StatusSemesterController;
use App\Http\Controllers\Admin\EvaluasiController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Mahasiswa\MonitoringController;
/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Authenticated User
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth'])->group(function () {

   Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard');

    /*
|--------------------------------------------------------------------------
| Monitoring
|--------------------------------------------------------------------------
*/

// Daftar Kegiatan Monitoring
Route::get('/monitoring/daftar', [KegiatanMonitoringController::class, 'index'])
    ->name('admin.monitoring.daftar');

// Form Tambah Monitoring
Route::get('/monitoring/create', [KegiatanMonitoringController::class, 'create'])
    ->name('admin.monitoring.create');

// Simpan Monitoring
Route::post('/monitoring', [KegiatanMonitoringController::class, 'store'])
    ->name('admin.monitoring.store');

// Edit Monitoring
Route::get('/monitoring/{monitoring}/edit', [KegiatanMonitoringController::class, 'edit'])
    ->name('admin.monitoring.edit');

// Update Monitoring
Route::put('/monitoring/{monitoring}', [KegiatanMonitoringController::class, 'update'])
    ->name('admin.monitoring.update');
    
    // Hapus Monitoring
Route::delete('/monitoring/{monitoring}', 
    [KegiatanMonitoringController::class, 'destroy'])
    ->name('admin.monitoring.destroy');

// Validasi Monitoring
Route::get('/monitoring/validasi',
    [KegiatanMonitoringController::class, 'validasi']
)->name('admin.monitoring.validasi');

// Peserta Monitoring
Route::get('/monitoring/{monitoring}/peserta',
    [KegiatanMonitoringController::class, 'peserta'])
    ->name('admin.monitoring.peserta');

Route::post('/monitoring/{monitoring}/peserta',
    [KegiatanMonitoringController::class, 'storePeserta'])
    ->name('admin.monitoring.peserta.store');

    // Hapus Peserta Monitoring
Route::delete(
    '/monitoring/{monitoring}/peserta/{peserta}',
    [KegiatanMonitoringController::class, 'destroyPeserta']
)->name('admin.monitoring.peserta.destroy');

Route::get('/monitoring/validasi/{validasi}',
    [KegiatanMonitoringController::class, 'detailValidasi']
)->name('admin.monitoring.validasi.detail');

Route::put('/monitoring/validasi/{validasi}',
    [KegiatanMonitoringController::class, 'updateValidasi']
)->name('admin.monitoring.validasi.update');

Route::get('/evaluasi', [EvaluasiController::class, 'index'])
        ->name('admin.evaluasi.index');

    Route::post('/evaluasi/generate', [EvaluasiController::class, 'generate'])
        ->name('admin.evaluasi.generate');


Route::get('/statussemester',
    [StatusSemesterController::class, 'index']
)->name('admin.statussemester.index');

Route::get('/statussemester/create',
    [StatusSemesterController::class, 'create']
)->name('admin.statussemester.create');

Route::post('/statussemester',
    [StatusSemesterController::class, 'store']
)->name('admin.statussemester.store');
 
/*
|--------------------------------------------------------------------------
| Laporan
|--------------------------------------------------------------------------
*/

// Halaman laporan daftar mahasiswa
Route::get('/laporan/mahasiswa', [LaporanController::class, 'index'])
    ->name('admin.laporan.mahasiswa');

// Cetak PDF laporan mahasiswa
Route::get('/laporan/mahasiswa/cetak', [LaporanController::class, 'cetakPdf'])
    ->name('admin.laporan.mahasiswa.cetak');


    /*
    | Mahasiswa
    */
    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('admin.mahasiswa');
    Route::get('/mahasiswa/create', [MahasiswaController::class, 'create'])->name('admin.mahasiswa.create');
    Route::post('/mahasiswa', [MahasiswaController::class, 'store'])->name('admin.mahasiswa.store');
    Route::post('/mahasiswa/import', [MahasiswaController::class, 'import'])->name('admin.mahasiswa.import');
    Route::get('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'show'])->name('admin.mahasiswa.show');
    Route::get('/mahasiswa/{mahasiswa}/edit', [MahasiswaController::class, 'edit'])->name('admin.mahasiswa.edit');
    Route::put('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'update'])->name('admin.mahasiswa.update');
    Route::delete('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'destroy'])->name('admin.mahasiswa.destroy');

    /*
    | Periode Akademik
    */
    Route::get('/periode', [PeriodeController::class, 'index'])->name('admin.periode');
    Route::get('/periode/create', [PeriodeController::class, 'create'])->name('admin.periode.create');
    Route::post('/periode', [PeriodeController::class, 'store'])->name('admin.periode.store');
    Route::get('/periode/{id}/edit', [PeriodeController::class, 'edit'])->name('admin.periode.edit');
    Route::put('/periode/{id}', [PeriodeController::class, 'update'])->name('admin.periode.update');
    Route::delete('/periode/{id}', [PeriodeController::class, 'destroy'])->name('admin.periode.destroy');

    /*
    | Kegiatan
    */
    Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('admin.kegiatan');
    Route::get('/kegiatan/create', [KegiatanController::class, 'create'])->name('admin.kegiatan.create');
    Route::post('/kegiatan', [KegiatanController::class, 'store'])->name('admin.kegiatan.store');
    Route::get('/kegiatan/{id}/edit', [KegiatanController::class, 'edit'])->name('admin.kegiatan.edit');
    Route::put('/kegiatan/{id}', [KegiatanController::class, 'update'])->name('admin.kegiatan.update');
    Route::delete('/kegiatan/{id}', [KegiatanController::class, 'destroy'])->name('admin.kegiatan.destroy');

});

Route::prefix('mahasiswa')
    ->middleware(['auth','role:mahasiswa'])
    ->group(function () {

    Route::get('/dashboard', [\App\Http\Controllers\Mahasiswa\DashboardController::class, 'index'])
        ->name('mahasiswa.dashboard');

    Route::get('/monitoring', [\App\Http\Controllers\Mahasiswa\MonitoringController::class, 'index'])
        ->name('mahasiswa.monitoring');

        Route::get('/monitoring/{id}/upload', [\App\Http\Controllers\Mahasiswa\MonitoringController::class, 'upload'])
    ->name('mahasiswa.monitoring.upload');

    Route::post('/monitoring/{id}/simpan', [\App\Http\Controllers\Mahasiswa\MonitoringController::class, 'simpan'])
    ->name('mahasiswa.monitoring.simpan');


});




Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard'); // dashboard mahasiswa
    })->name('dashboard');

});

require __DIR__.'/auth.php';

