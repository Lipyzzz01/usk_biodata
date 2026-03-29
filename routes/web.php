<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController; // Pastikan ini ada di baris paling atas

// Halaman utama untuk siswa (Bisa diakses siapa saja)
Route::get('/', [StudentController::class, 'index'])->name('siswa.index');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // --- TAMBAHKAN INI ---
    // Route::get('/admin/students/create', [StudentController::class, 'create'])->name('admin.students.create');
    // Route::post('/admin/students', [StudentController::class, 'store'])->name('admin.students.store');
    // ---------------------
});


Route::get('/siswa/cetak/{id}', [StudentController::class, 'downloadPdf'])->name('siswa.cetak');
require __DIR__.'/auth.php';
