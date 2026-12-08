<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BanController;
use App\Models\Ban;
use Illuminate\Support\Facades\Route;

// Halaman depan langsung mengarah ke Login
Route::get('/', function () {
    return redirect()->route('login');
});

// Dashboard dengan data ringkasan stok
Route::get('/dashboard', function () {
    $total_stok = Ban::sum('stok');
    $total_jenis = Ban::count();
    $total_harga = Ban::sum('harga');
    
    return view('dashboard', compact('total_stok', 'total_jenis', 'total_harga'));
})->middleware(['auth', 'verified'])->name('dashboard');

// Grup Rute yang wajib Login
Route::middleware('auth')->group(function () {
    // Rute Profile bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rute CRUD Ban (Dilindungi Login)
    Route::resource('bans', BanController::class);
});

require __DIR__.'/auth.php';