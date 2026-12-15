<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuRestoranController;
use Illuminate\Support\Facades\Route;

// Frontend Publik (dapat diakses tanpa login)
Route::get('/', [MenuRestoranController::class, 'home'])->name('home');
Route::get('/menu', [MenuRestoranController::class, 'landing'])->name('landing');
Route::get('/profil', [MenuRestoranController::class, 'profile'])->name('profile');

// Autentikasi Login & Logout
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// Backend Pengelolaan Data (wajib login)
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', [MenuRestoranController::class, 'dashboard'])->name('admin.dashboard');

    Route::get('/menus/export-pdf', [MenuRestoranController::class, 'exportPdf'])->name('menus.export.pdf');
    Route::resource('menus', MenuRestoranController::class);

    Route::get('/beranda', [MenuRestoranController::class, 'editHomeContent'])->name('admin.home.edit');
    Route::put('/beranda', [MenuRestoranController::class, 'updateHomeContent'])->name('admin.home.update');

    Route::get('/profil', [MenuRestoranController::class, 'editProfileContent'])->name('admin.profile.edit');
    Route::put('/profil', [MenuRestoranController::class, 'updateProfileContent'])->name('admin.profile.update');
});