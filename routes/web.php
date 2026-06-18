<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\MahasiswaController as ControllersMahasiswaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [HomeController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::get('/admin/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
Route::get('/admin/mahasiswa/create', [MahasiswaController::class, 'create'])->name('mahasiswa.create');
Route::post('/admin/mahasiswa', [MahasiswaController::class, 'store'])->name('mahasiswa.store');
Route::get('/admin/jurusan/create', [JurusanController::class, 'create'])->name('jurusan.create');
Route::post('/admin/jurusan', [JurusanController::class, 'store'])->name('jurusan.store');
Route::get('/admin/mahasiswa/{id}/edit', [MahasiswaController::class, 'edit'])->name('mahasiswa.edit');
Route::put('/admin/mahasiswa/{id}', [MahasiswaController::class, 'update'])->name('mahasiswa.update');
Route::delete('/admin/mahasiswa/{id}', [MahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');
Route::put('/admin/jurusan/{id}', [JurusanController::class, 'update'])->name('jurusan.update');
Route::get('/admin/jurusan/{id}/edit', [JurusanController::class, 'edit'])->name('jurusan.edit');
Route::delete('/admin/jurusan/{id}', [JurusanController::class, 'destroy'])->name('jurusan.destroy');
Route::get('/admin/jurusan', [JurusanController::class, 'index'])->name('jurusan.index');
Route::get('/admin/prodi', [ProdiController::class, 'index'])->name('prodi.index');
Route::get('/admin/prodi/create', [ProdiController::class, 'create'])->name('prodi.create');
Route::post('/admin/prodi', [ProdiController::class, 'store'])->name('prodi.store');
Route::put('/admin/prodi/{id}', [ProdiController::class, 'update'])->name('prodi.update');
Route::get('/admin/prodi/{id}/edit', [ProdiController::class, 'edit'])->name('prodi.edit');
Route::delete('/admin/prodi/{id}', [ProdiController::class, 'destroy'])->name('prodi.destroy');
Route::get('/get-prodi/{jurusan}', [MahasiswaController::class, 'getProdi']); 
Route::get('/admin/mahasiswa/{id}', [MahasiswaController::class, 'show']) ->name('admin.mahasiswa.show'); 
Route::get('/beranda', [HomeController::class, 'publik'])->name('home'); 
Route::get('/mahasiswa/{id}', [HomeController::class, 'show']);  

require __DIR__.'/auth.php';
