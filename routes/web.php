<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Profile\ProfileController;
use App\Http\Controllers\Profile\ProfilePasswordController;
use App\Http\Controllers\Profile\ProfilePhotoController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing');

Route::controller(LoginController::class)->name('login.')->group(function () {
    Route::get('login', 'show')->name('show')->middleware('guest');
    Route::post('login', 'authenticate')->name('authenticate');
    Route::get('logout', 'logout')->name('logout');
});

Route::controller(RegisterController::class)->name('register.')->group(function () {
    Route::get('register', 'show')->name('show');
    Route::post('register', 'register')->name('register');
    Route::get('register-admin', 'registerAdminView')->name('admin');
    Route::post('register-admin', 'registerAdmin')->name('register_admin');
});

Route::middleware('auth')->prefix('profile')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('index');
    Route::patch('/', [ProfileController::class, 'update'])->name('update');
    Route::get('/photo/delete', [ProfilePhotoController::class, 'destroy'])->name('photo.destroy');
    Route::patch('/password', [ProfilePasswordController::class, 'update'])->name('password.update');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')
    ->group(base_path('routes/web/admin.php'));

Route::middleware(['auth', 'role:member'])->prefix('member')->name('member.')
    ->group(base_path('routes/web/member.php'));

Route::get('/{locale}', LocaleController::class)->whereIn('locale', ['en', 'id'])->name('locale');
