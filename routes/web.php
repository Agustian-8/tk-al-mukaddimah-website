<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Memanggil semua model yang sudah kita buat
use App\Models\Program;
use App\Models\Gallery;
use App\Models\Fasilitas;
use App\Models\Guru;
use App\Models\Testimoni;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        // 'canLogin' => Route::has('login'),  // ← Bisa dihapus atau dikomentari
        // 'canRegister' => Route::has('register'),  // ← Juga bisa dihapus
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
        
        // Mengambil data dari database
        'programs' => Program::all(),
        'galleries' => Gallery::latest()->get(),
        'dataFasilitas' => Fasilitas::all(),
        'dataGuru' => Guru::all(),
        'dataTestimoni' => Testimoni::latest()->get(),
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';