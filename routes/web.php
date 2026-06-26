<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
    ->middleware('auth')
    ->name('mahasiswa.index');

require __DIR__.'/auth.php';
