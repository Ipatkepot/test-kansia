<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartementController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\JobHistoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama (opsional)
Route::get('/', function () {
    return view('home');
});

// --- ROUTE MASTER DATA ---

// Route untuk Departement (CRUD: index, create, store, show, edit, update, destroy)
Route::resource('departements', DepartementController::class);

// Route untuk Jobs (Pekerjaan)
Route::resource('jobs', JobController::class);

// Route untuk Employees (Karyawan)
Route::resource('employees', EmployeeController::class);

Route::resource('jobhistory', JobHistoryController::class);

// --- ROUTE TRANSAKSI / HISTORY (Opsional) ---
// Jika nanti kamu butuh halaman khusus riwayat pekerjaan
// Route::get('/job-history', [JobHistoryController::class, 'index'])->name('job_history.index');
Auth::routes();