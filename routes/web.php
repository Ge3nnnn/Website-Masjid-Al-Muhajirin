<?php

use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InfaqController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\LaporanKeuanganController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/profil-masjid', ProfilController::class)->name('profil');
Route::get('/fasilitas', FasilitasController::class)->name('fasilitas');
Route::get('/kegiatan', KegiatanController::class)->name('kegiatan');
Route::get('/infaq-masjid', InfaqController::class)->name('infaq');
Route::get('/laporan-keuangan', LaporanKeuanganController::class)->name('laporan');
