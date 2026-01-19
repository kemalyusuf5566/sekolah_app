<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\SikapController;
use App\Http\Controllers\Admin\AbsensiController;
use App\Http\Controllers\Admin\CatatanBKController;
use App\Http\Controllers\Admin\SemesterController;
use App\Http\Controllers\Admin\TahunAjaranController;
use App\Http\Controllers\Admin\RekapAbsensiController;
use App\Http\Controllers\Admin\RekapSikapBKController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('users', UserController::class);
        Route::resource('guru', GuruController::class)
        ->except(['show']);
        Route::resource('kelas', KelasController::class)
            ->parameters([
                'kelas' => 'kelas'
            ]);
        Route::resource('siswa', SiswaController::class);
        Route::resource('sikap', SikapController::class);
        Route::resource('absensi', AbsensiController::class);
        Route::resource('catatan-bk', CatatanBKController::class)
            ->except(['show']);
        Route::resource('semester', SemesterController::class)->except('show');
        Route::resource('tahun-ajaran', TahunAjaranController::class)
            ->except(['show']);
        Route::get('rekap-absensi', [RekapAbsensiController::class, 'index'])
             ->name('rekap.absensi');
        Route::get('rekap/sikap-bk', [RekapSikapBKController::class, 'index'])
             ->name('rekap.sikap-bk');
        Route::get('rekap/absensi/export/excel',[RekapAbsensiController::class, 'exportExcel']
            )->name('rekap.absensi.excel');
        Route::get('rekap-absensi/pdf',[RekapAbsensiController::class, 'pdf']
            )->name('rekap.absensi.pdf');
        Route::get('rekap/sikap-bk/excel',[RekapSikapBKController::class, 'exportExcel']
            )->name('rekap.sikap-bk.excel');
        Route::get('rekap/sikap-bk/pdf', [RekapSikapBKController::class, 'exportPdf'])
            ->name('rekap.sikap-bk.pdf');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
