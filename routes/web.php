<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

// Routes publiques
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Routes protégées
Route::middleware('auth')->group(function () {

    Route::view("superadmin/user/index","superadmin.user.index")
        ->name("superadmin.user.index");

    // Déconnexion
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profil personnel
    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password');

    Route::put('/profile/user/{user}', [AuthController::class, 'updateUser'])
    ->name('profile.user.update');

    Route::delete('/profile/user/{user}', [AuthController::class, 'deleteUser'])
    ->name('profile.user.delete');

    // Routes admin
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    });

    // Dashboard modérateur
    Route::middleware(['role:moderator'])->prefix('moderator')->name('moderator.')->group(function () {
        Route::get('/dashboard', function () {
            return view('moderator.dashboard');
        })->name('dashboard');
    });
});

