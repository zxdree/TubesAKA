<?php

use App\Http\Controllers\QuickSortComparisonController;
use App\Http\Controllers\ViewAndInputController;
use Illuminate\Support\Facades\Route;

// Output Tampilan & Input Data CSV (1 Controller)
Route::get('/', [ViewAndInputController::class, 'singlePage'])->name('page.single');
Route::get('/benchmark', [ViewAndInputController::class, 'benchmarkPage'])->name('page.benchmark');
Route::get('/create', [ViewAndInputController::class, 'createPage'])->name('page.create');
Route::post('/students/csv', [ViewAndInputController::class, 'store'])->name('students.csv.store');

// Tampilan Versi Sederhana (Tanpa Three.js)
Route::get('/simple', [ViewAndInputController::class, 'simpleSinglePage'])->name('simple.single');
Route::get('/simple/benchmark', [ViewAndInputController::class, 'simpleBenchmarkPage'])->name('simple.benchmark');

// Pembanding Quick Sort (memanggil QuickSortIterativeController & QuickSortRecursiveController)
Route::post('/quicksort/single', [QuickSortComparisonController::class, 'runSingle'])->name('quicksort.single');
Route::post('/quicksort/benchmark', [QuickSortComparisonController::class, 'runBenchmark'])->name('quicksort.benchmark');
