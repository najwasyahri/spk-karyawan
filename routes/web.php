<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\HasilController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Karyawan CRUD
Route::resource('karyawan', KaryawanController::class);

// Kriteria CRUD — Laravel resource route dengan model binding 'kriteri'
Route::resource('kriteria', KriteriaController::class)->parameters([
    'kriteria' => 'kriteri'
]);

// Proses & Ranking
Route::get('/proses-saw',  [HasilController::class, 'proses'])->name('hasil.proses');
Route::get('/hasil-ranking', [HasilController::class, 'ranking'])->name('hasil.ranking');
