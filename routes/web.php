<?php

use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Bidang\BidangController;
use App\Http\Controllers\Galeri\GaleriController;
use App\Http\Controllers\Home\HomeController;
use App\Http\Controllers\KasGereja\KasGerejaController;
use App\Http\Controllers\Laporan\LaporanController;
use App\Http\Controllers\Monitoring\MonitoringController;
use App\Http\Controllers\NamaProgram\NamaProgramController;
use App\Http\Controllers\Penganggaran\PenganggaranController;
use App\Http\Controllers\PenganggarandanRealisasi\PenganggarandanRealisasiController;
use App\Http\Controllers\PerencanaanProgram\PerencanaanProgramController;
use App\Http\Controllers\ProfileController;
use App\Models\PerencanaanProgram;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home');


Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


// Route::get('/dashboard', function () {
//     return view('admin.dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('perencanaan-program', PerencanaanProgramController::class);
Route::resource('penganggaran-realisasi', PenganggarandanRealisasiController::class);
Route::resource('galeri', GaleriController::class);
Route::resource('monitoring', MonitoringController::class);
Route::resource('penganggaran', PenganggaranController::class);
Route::resource('nama-program', NamaProgramController::class);
Route::resource('kas-gereja', KasGerejaController::class);
Route::resource('bidang', BidangController::class);

Route::patch('/penganggaran/{id}/update-status', [PenganggaranController::class, 'updateStatus'])
    ->name('penganggaran.update-status');

Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.exportPdf');
});

Route::post('/perencanaan-program/{id}/status', [PerencanaanProgramController::class, 'updateStatus'])
->name('perencanaan-program.update-status');


// Route::patch('/perencanaan-program/{id}/status', [PerencanaanProgramController::class, 'updateStatus']);
require __DIR__ . '/auth.php';

