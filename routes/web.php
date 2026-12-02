<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuickSortController;
use App\Http\Controllers\StudentCsvController;

// Halaman 1: Uji Tunggal (Home)
Route::get('/', [QuickSortController::class, 'index'])->name('page.single');
Route::post('/quicksort/single', [QuickSortController::class, 'runSingle'])->name('quicksort.single');

// Halaman 2: Benchmark & Grafik
Route::get('/benchmark', [QuickSortController::class, 'benchmarkPage'])->name('page.benchmark');
Route::post('/quicksort/benchmark', [QuickSortController::class, 'runBenchmark'])->name('quicksort.benchmark');

// Halaman 3: Input Data Baru ke CSV
Route::get('/create', [StudentCsvController::class, 'create'])->name('page.create');
Route::post('/students/csv', [StudentCsvController::class, 'store'])->name('students.csv.store');