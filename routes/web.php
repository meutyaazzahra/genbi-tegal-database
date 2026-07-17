<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Redirect awal
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/login');
});

/*
|--------------------------------------------------------------------------
| Route yang membutuhkan login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // ================= Dashboard =================
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // ================= PDF (WAJIB DI ATAS RESOURCE) =================
    Route::get('/mahasiswa/pdf', [PdfController::class, 'export'])
        ->name('mahasiswa.pdf');

    // ================= Mahasiswa =================
    Route::resource('mahasiswa', MahasiswaController::class);

    // ================= Import =================
    Route::get('/import', [ImportController::class, 'index'])
        ->name('import.index');

    Route::post('/import', [ImportController::class, 'store'])
        ->name('import.store');

    // ================= Export Excel =================
    Route::get('/export', [ExportController::class, 'export'])
        ->name('export');

    // ================= Profile =================
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Route Login Laravel Breeze
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';