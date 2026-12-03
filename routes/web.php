<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InternshipController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

// Semua route privat berada di dalam middleware auth
Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Resource lowongan untuk semua role (otorisasi diatur oleh InternshipPolicy)
    Route::resource('internships', InternshipController::class);

    // CRUD Kategori khusus role admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('categories', CategoryController::class);
    });

    // CRUD Perusahaan untuk admin dan perusahaan (mahasiswa ditolak 403)
    Route::middleware('role:admin,perusahaan')->group(function () {
        Route::resource('companies', CompanyController::class);
    });
});
