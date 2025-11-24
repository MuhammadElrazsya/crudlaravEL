<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PerbaikanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Root diarahkan ke halaman login saja
Route::get('/', function () {
    return view('welcome'); // atau redirect('/login');
});

// Setelah login → masuk ke dashboard dulu (bawaan Laravel)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect('/perbaikan'); // TAMPILAN DASHBOARD NORMAL
    })->name('dashboard');
});

// Route profile bawaan Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// CRUD Perbaikan — muncul setelah login
Route::middleware('auth')->group(function () {
    Route::resource('/perbaikan', PerbaikanController::class);
});

// Logout
Route::post('/logout', function () {
    auth()->logout();
    return redirect('/login');
})->name('logout');

require __DIR__.'/auth.php';
